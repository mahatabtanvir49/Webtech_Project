<?php
// All reads and writes share the same role check and row ownership rules.
class Shop extends Model
{
    private array $actor;
    private const OWNERS = [
        'clients'=>'seller_id','sales'=>'seller_id','addresses'=>'customer_id','orders'=>'customer_id'
    ];

    public function __construct(PDO $db, array $actor)
    {
        parent::__construct($db);
        $this->actor = $actor;
    }

    private function allow(string $module): void
    {
        if (!in_array($module, WORKSPACES[$this->actor['role']], true)) {
            throw new DomainException('This section is unavailable for your role.');
        }
    }

    public function search(string $module, string $term = '', int $id = 0, string $status = ''): array
    {
        $this->allow($module);
        $sql = [
            'users'=>'SELECT t.id,t.fullname,t.email,t.phone,t.role,t.status FROM users t',
            'categories'=>'SELECT t.*, (SELECT COUNT(*) FROM products WHERE category_id=t.id) items FROM categories t',
            'suppliers'=>'SELECT t.*, (SELECT COUNT(*) FROM products WHERE supplier_id=t.id) items FROM suppliers t',
            'products'=>'SELECT t.*, c.name category, s.name supplier FROM products t
                JOIN categories c ON c.id=t.category_id JOIN suppliers s ON s.id=t.supplier_id',
            'clients'=>'SELECT t.* FROM clients t',
            'addresses'=>'SELECT t.* FROM addresses t',
            'sales'=>'SELECT t.*, c.name client, p.name product, c.phone, t.quantity*t.unit_price total FROM sales t
                JOIN clients c ON c.id=t.client_id JOIN products p ON p.id=t.product_id',
            'orders'=>'SELECT t.*, p.name product, t.quantity*t.unit_price total FROM orders t
                JOIN products p ON p.id=t.product_id',
            'queue'=>'SELECT t.*, p.name product, u.fullname customer, t.quantity*t.unit_price total FROM orders t
                JOIN products p ON p.id=t.product_id JOIN users u ON u.id=t.customer_id'
        ][$module];
        $params = [];
        if (isset(self::OWNERS[$module])) {
            $sql .= ' WHERE t.'.self::OWNERS[$module].'=?';
            $params[] = $this->actor['id'];
        }
        if ($module === 'users' && $status !== '') {
            $sql .= ' WHERE t.status=?';
            $params[] = $status;
        }
        if ($id > 0) {
            $sql .= $params ? ' AND t.id=?' : ' WHERE t.id=?';
            $params[] = $id;
        }
        if ($term !== '') {
            $columns = implode(',', array_keys(COLUMNS[$module]));
            $sql = "SELECT * FROM ($sql) q WHERE LOCATE(?,CONCAT_WS(' ',id,$columns))>0";
            $params[] = $term;
        }
        return $this->run($sql.' ORDER BY id DESC', $params)->fetchAll();
    }

    public function find(string $module, int $id, bool $lock = false): array
    {
        $this->allow($module);
        $table = $module === 'queue' ? 'orders' : $module;
        $cols = $module === 'users' ? 'id,fullname,email,role,status,phone,employee_id,details,photo' : '*';
        $sql = "SELECT $cols FROM $table WHERE id=?";
        $params = [$id];
        if (isset(self::OWNERS[$module])) {
            $sql .= ' AND '.self::OWNERS[$module].'=?';
            $params[] = $this->actor['id'];
        }
        $row = $this->run($sql.($lock ? ' FOR UPDATE' : ''), $params)->fetch();
        if (!$row) {
            throw new DomainException('This record is unavailable. Refresh the list.');
        }
        return $row;
    }

    public function choices(string $source): array
    {
        if ($source === 'products') {
            return $this->run("SELECT id, CONCAT(name,' · Tk ',price,' · ',stock,' available') FROM products ORDER BY name")
                ->fetchAll(PDO::FETCH_KEY_PAIR);
        }
        if ($source === 'categories' && $this->actor['role'] === 'manager') {
            return $this->run('SELECT id,name FROM categories ORDER BY name')->fetchAll(PDO::FETCH_KEY_PAIR);
        }
        $this->allow($source);
        $options = [];
        foreach ($this->search($source) as $row) {
            $options[$row['id']] = match ($source) {
                'addresses' => $row['label'].' · '.$row['address'],
                'clients' => $row['name'].' · '.$row['phone'],
                default => $row['name']
            };
        }
        return $options;
    }

    public function stats(): array
    {
        $id = $this->actor['id'];
        [$sql,$params] = match ($this->actor['role']) {
            'admin'=>["SELECT COUNT(*) AS `Users`, COALESCE(SUM(status='Pending'),0) AS `Awaiting approval`,
                (SELECT COUNT(*) FROM categories) AS `Categories` FROM users",[]],
            'manager'=>["SELECT COUNT(*) AS `Products`, COALESCE(SUM(stock),0) AS `Panels in stock`,
                COALESCE(SUM(stock<=5),0) AS `Low stock (≤5)` FROM products",[]],
            'seller'=>["SELECT COUNT(*) AS `My sales`, COALESCE(SUM(quantity*unit_price),0) AS `Revenue (Tk)`,
                (SELECT COUNT(*) FROM orders WHERE status='Pending') AS `Pending online` FROM sales WHERE seller_id=?",[$id]],
            'customer'=>["SELECT COUNT(*) AS `Orders`, COALESCE(SUM(status='Pending'),0) AS `Pending`,
                COALESCE(SUM(IF(status<>'Cancelled',quantity*unit_price,0)),0) AS `Order value (Tk)` FROM orders WHERE customer_id=?",[$id]]
        };
        return $this->run($sql,$params)->fetch();
    }

    // Mutate one record and any associated inventory in one InnoDB transaction.
    public function save(string $module, int $id, array $input, bool $delete = false,
        ?string $image = null, bool $removePhoto = false): void
    {
        $this->allow($module);
        if ($module === 'queue' || ($delete && !$id)) {
            throw new DomainException('Invalid operation.');
        }
        $this->db->beginTransaction();
        try {
            $old = $id ? $this->find($module, $id, true) : null;
            if ($module === 'users' && $id === (int)$this->actor['id']) {
                if ($delete || $input['status'] !== 'Active') {
                    throw new DomainException('You cannot disable or delete your own admin account.');
                }
            }
            if ($module === 'orders' && $old && $old['status'] !== 'Pending') {
                throw new DomainException('Only pending orders can be changed or removed.');
            }
            if ($old && in_array($module, ['sales','orders'], true)) {
                $this->restore($old);
            }
            if ($delete) {
                $this->run("DELETE FROM $module WHERE id=?", [$id]);
            } else {
                // Only fields from the server's form definition may become column names.
                $data = array_intersect_key($input, fieldsFor($module, $id > 0));
                if (!$id && isset(self::OWNERS[$module])) {
                    $data[self::OWNERS[$module]] = $this->actor['id'];
                }
                if ($module === 'users' && !$id) {
                    $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
                    $data['details'] = '{}';
                    unset($data['password']);
                }
                if ($module === 'orders') {
                    $address = $this->find('addresses', (int)$data['address_id'], true);
                    $data['delivery'] = $address['address'];
                    $data['phone'] = $address['phone'];
                }
                if ($module === 'sales') {
                    $this->find('clients', (int)$data['client_id'], true);
                }
                if (in_array($module, ['sales','orders'], true)) {
                    $data['unit_price'] = $this->reserve($data, $old);
                }
                $pairs = implode('=?, ', array_keys($data)).'=?';
                $values = array_values($data);
                if ($id) {
                    $values[] = $id;
                    $this->run("UPDATE $module SET $pairs WHERE id=?", $values);
                } else {
                    $this->run("INSERT INTO $module SET $pairs", $values);
                    $id = (int)$this->db->lastInsertId();
                }
            }
            if (Cover::supports($module)) {
                if ($delete || $removePhoto) {
                    Cover::remove($module,$id);
                } elseif ($image !== null) {
                    Cover::replace($module,$id,$image);
                }
            }
            $this->db->commit();
            if ($delete && $module === 'users' && !empty($old['photo'])) {
                $file = __DIR__.'/../uploads/'.basename($old['photo']);
                if (is_file($file)) {
                    unlink($file);
                }
            }
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    private function restore(array $old): void
    {
        $this->run('UPDATE products SET stock=stock+? WHERE id=?', [$old['quantity'],$old['product_id']]);
    }

    private function reserve(array $data, ?array $old): string
    {
        $product = $this->run('SELECT price,stock FROM products WHERE id=? FOR UPDATE', [$data['product_id']])->fetch();
        if (!$product || $product['stock'] < $data['quantity']) {
            throw new DomainException('Insufficient stock. Choose fewer panels or another curtain.');
        }
        $this->run('UPDATE products SET stock=stock-? WHERE id=?', [$data['quantity'],$data['product_id']]);
        return $old && $old['product_id'] == $data['product_id'] ? $old['unit_price'] : $product['price'];
    }

    public function advance(int $id, string $next): void
    {
        $this->db->beginTransaction();
        try {
            $row = $this->find('queue', $id, true);
            $allowed = ['Pending'=>['Confirmed','Cancelled'], 'Confirmed'=>['Delivered','Cancelled']];
            if (!in_array($next, $allowed[$row['status']] ?? [], true)) {
                throw new DomainException('Order status has changed. Refresh the list.');
            }
            if ($next === 'Cancelled') {
                $this->restore($row);
            }
            $this->run('UPDATE orders SET status=? WHERE id=?', [$next,$id]);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
