<?php
class Account extends Model
{
    public function login(string $email, string $role, string $password): array
    {
        $row = $this->run('SELECT * FROM users WHERE email=? AND role=?', [$email, $role])->fetch();
        if (!$row || !password_verify($password, $row['password_hash'])) {
            throw new DomainException('Check your email, password and user category.');
        }
        if ($row['status'] !== 'Active') {
            throw new DomainException('Account '.$row['status'].'. Contact an active admin for approval.');
        }
        return $row;
    }

    public function active(int $id): ?array
    {
        return $this->run("SELECT id,fullname,email,phone,role,details,employee_id,photo
            FROM users WHERE id=? AND status='Active'", [$id])->fetch() ?: null;
    }

    public function register(string $role, array $fields, string $password, ?string $photo): void
    {
        $employee = $fields['employee'] ?? $fields['employee-id'] ?? null;
        $extra = array_diff_key($fields, array_flip(['fullname','email','phone','password','employee','employee-id']));
        $this->db->beginTransaction();
        try {
            $this->run('INSERT INTO users (role,fullname,email,phone,password_hash,status,employee_id,details,photo)
                VALUES (?,?,?,?,?,?,?,?,?)', [
                $role, $fields['fullname'], $fields['email'], $fields['phone'],
                password_hash($password, PASSWORD_DEFAULT), $role === 'customer' ? 'Active' : 'Pending',
                $employee, json_encode($extra, JSON_THROW_ON_ERROR), $photo
            ]);
            if ($role === 'customer') {
                $this->run("INSERT INTO addresses (customer_id,label,phone,address) VALUES (?,'Home',?,?)",
                    [$this->db->lastInsertId(), $fields['phone'], $fields['address']]);
            }
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function changePassword(int $id, string $old, string $new): void
    {
        $hash = $this->run('SELECT password_hash FROM users WHERE id=?', [$id])->fetchColumn();
        if (!password_verify($old, $hash)) {
            throw new DomainException('Current password is incorrect.');
        }
        $this->run('UPDATE users SET password_hash=? WHERE id=?', [password_hash($new, PASSWORD_DEFAULT), $id]);
    }
}
