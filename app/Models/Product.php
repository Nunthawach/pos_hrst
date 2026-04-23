<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class Product
{
    public function __construct(private readonly Database $db)
    {
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM products ORDER BY id DESC');
    }

    public function create(array $data): bool
    {
        return $this->db->execute(
            'INSERT INTO products(name, sku, price, stock, created_at) VALUES(:name,:sku,:price,:stock,:created_at)',
            [
                'name' => $data['name'],
                'sku' => $data['sku'],
                'price' => $data['price'],
                'stock' => $data['stock'],
                'created_at' => date('Y-m-d H:i:s'),
            ]
        );
    }

    public function updateStock(int $id, int $qty): bool
    {
        return $this->db->execute('UPDATE products SET stock = stock - :qty WHERE id = :id AND stock >= :qty', [
            'id' => $id,
            'qty' => $qty,
        ]);
    }

    public function find(int $id): ?array
    {
        return $this->db->first('SELECT * FROM products WHERE id = :id', ['id' => $id]);
    }
}
