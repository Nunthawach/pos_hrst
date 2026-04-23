<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDOException;

class Sale
{
    public function __construct(private readonly Database $db)
    {
    }

    public function all(): array
    {
        return $this->db->query(
            'SELECT s.*, u.name AS cashier_name, p.name AS product_name
             FROM sales s
             JOIN users u ON u.id = s.user_id
             JOIN products p ON p.id = s.product_id
             ORDER BY s.id DESC'
        );
    }

    public function create(array $data): bool
    {
        $pdo = $this->db->pdo();

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('UPDATE products SET stock = stock - :qty WHERE id = :product_id AND stock >= :qty');
            $stmt->execute([
                'product_id' => $data['product_id'],
                'qty' => $data['qty'],
            ]);

            if ($stmt->rowCount() === 0) {
                $pdo->rollBack();
                return false;
            }

            $total = $data['price'] * $data['qty'];
            $stmt = $pdo->prepare(
                'INSERT INTO sales(user_id, product_id, qty, unit_price, total_price, created_at)
                 VALUES(:user_id, :product_id, :qty, :unit_price, :total_price, :created_at)'
            );

            $stmt->execute([
                'user_id' => $data['user_id'],
                'product_id' => $data['product_id'],
                'qty' => $data['qty'],
                'unit_price' => $data['price'],
                'total_price' => $total,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            $pdo->commit();
            return true;
        } catch (PDOException) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            return false;
        }
    }

    public function todaySummary(): array
    {
        $result = $this->db->first(
            'SELECT COUNT(*) AS total_orders, COALESCE(SUM(total_price),0) AS total_sales
             FROM sales WHERE date(created_at) = date("now", "localtime")'
        );

        return $result ?: ['total_orders' => 0, 'total_sales' => 0];
    }
}
