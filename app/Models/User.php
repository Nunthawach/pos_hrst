<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

class User
{
    public function __construct(private readonly Database $db)
    {
    }

    public function findByUsername(string $username): ?array
    {
        return $this->db->first('SELECT * FROM users WHERE username = :username', ['username' => $username]);
    }

    public function all(): array
    {
        return $this->db->query('SELECT id, name, username, role, created_at FROM users ORDER BY id DESC');
    }

    public function create(array $data): bool
    {
        return $this->db->execute(
            'INSERT INTO users(name, username, password, role, created_at) VALUES(:name, :username, :password, :role, :created_at)',
            [
                'name' => $data['name'],
                'username' => $data['username'],
                'password' => password_hash($data['password'], PASSWORD_DEFAULT),
                'role' => $data['role'],
                'created_at' => date('Y-m-d H:i:s'),
            ]
        );
    }
}
