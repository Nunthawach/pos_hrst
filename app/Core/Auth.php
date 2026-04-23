<?php

declare(strict_types=1);

namespace App\Core;

class Auth
{
    public static function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function login(array $user): void
    {
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'username' => $user['username'],
            'role' => $user['role'],
        ];
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
    }

    public static function requireAuth(): void
    {
        if (!self::check()) {
            flash('error', 'กรุณาเข้าสู่ระบบก่อนใช้งาน');
            redirect('/login');
        }
    }

    public static function requireRole(string $role): void
    {
        self::requireAuth();

        if (self::user()['role'] !== $role) {
            flash('error', 'คุณไม่มีสิทธิ์เข้าถึงหน้านี้');
            redirect('/dashboard');
        }
    }
}
