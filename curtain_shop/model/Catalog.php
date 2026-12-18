<?php
// Only public attributes are selected. Staff, customers and supplier records stay private.
class Catalog extends Model
{
    private const PRODUCTS = 'SELECT p.id,p.name,p.color,p.price,p.stock,p.category_id,
            c.name AS category,c.description AS category_description
        FROM products p JOIN categories c ON c.id=p.category_id';

    public function categories(): array
    {
        return $this->run('SELECT c.id,c.name,c.description,COUNT(p.id) AS items
            FROM categories c LEFT JOIN products p ON p.category_id=c.id
            GROUP BY c.id,c.name,c.description ORDER BY c.id')->fetchAll();
    }

    public function arrivals(): array
    {
        return $this->run(self::PRODUCTS.' ORDER BY p.id DESC LIMIT 3')->fetchAll();
    }

    public function find(int $id): ?array
    {
        return $this->run(self::PRODUCTS.' WHERE p.id=?',[$id])->fetch() ?: null;
    }

    public function products(int $category, string $search, string $sort): array
    {
        $order = match ($sort) {
            'low' => 'p.price ASC, p.id',
            'high' => 'p.price DESC, p.id',
            'recent' => 'p.id DESC',
            default => 'p.name'
        };
        $sql = self::PRODUCTS.' WHERE 1=1';
        $params = [];
        if ($category) {
            $sql .= ' AND p.category_id=?';
            $params[] = $category;
        }
        if ($search !== '') {
            $sql .= " AND LOCATE(?, CONCAT_WS(' ',p.name,p.color,c.name))>0";
            $params[] = $search;
        }
        return $this->run($sql.' ORDER BY '.$order,$params)->fetchAll();
    }
}
