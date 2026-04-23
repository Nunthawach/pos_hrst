<?php

declare(strict_types=1);

use App\Core\Database;

function initializeDatabase(Database $db): void
{
    $pdo = $db->pdo();

    $pdo->exec('CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name VARCHAR(120) NOT NULL,
        username VARCHAR(80) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role VARCHAR(10) NOT NULL DEFAULT "user",
        created_at DATETIME NOT NULL
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name VARCHAR(140) NOT NULL,
        sku VARCHAR(50) NOT NULL UNIQUE,
        price DECIMAL(10,2) NOT NULL,
        stock INTEGER NOT NULL DEFAULT 0,
        created_at DATETIME NOT NULL
    )');

    $pdo->exec('CREATE TABLE IF NOT EXISTS sales (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        product_id INTEGER NOT NULL,
        qty INTEGER NOT NULL,
        unit_price DECIMAL(10,2) NOT NULL,
        total_price DECIMAL(10,2) NOT NULL,
        created_at DATETIME NOT NULL,
        FOREIGN KEY(user_id) REFERENCES users(id),
        FOREIGN KEY(product_id) REFERENCES products(id)
    )');

    $admin = $db->first('SELECT id FROM users WHERE username = :username', ['username' => 'admin']);
    if (!$admin) {
        $db->execute(
            'INSERT INTO users(name, username, password, role, created_at) VALUES(:name,:username,:password,:role,:created_at)',
            [
                'name' => 'เจ้าของร้าน',
                'username' => 'admin',
                'password' => password_hash('admin1234', PASSWORD_DEFAULT),
                'role' => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
            ]
        );
    }

    $existingProducts = $db->first('SELECT COUNT(*) AS total FROM products');
    if ((int) ($existingProducts['total'] ?? 0) === 0) {
        $seedProducts = [
            ['Americano', 'COF-001', 65, 30],
            ['Latte', 'COF-002', 75, 25],
            ['Croissant', 'BAK-001', 55, 20],
        ];

        $stmt = $pdo->prepare('INSERT INTO products(name, sku, price, stock, created_at) VALUES(:name,:sku,:price,:stock,:created_at)');
        foreach ($seedProducts as $item) {
            $stmt->execute([
                'name' => $item[0],
                'sku' => $item[1],
                'price' => $item[2],
                'stock' => $item[3],
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
