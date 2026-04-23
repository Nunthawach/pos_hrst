<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;

class UserController extends BaseController
{
    public function index(): void
    {
        $userModel = new User($this->db);
        view('users/index', ['users' => $userModel->all()]);
    }

    public function store(): void
    {
        validate_csrf();

        $name = trim($_POST['name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $role = trim($_POST['role'] ?? 'user');

        if ($name === '' || $username === '' || strlen($password) < 4 || !in_array($role, ['admin', 'user'], true)) {
            flash('error', 'ข้อมูลพนักงานไม่ถูกต้อง');
            redirect('/users');
        }

        $userModel = new User($this->db);
        if ($userModel->findByUsername($username)) {
            flash('error', 'ชื่อผู้ใช้นี้ถูกใช้แล้ว');
            redirect('/users');
        }

        $userModel->create([
            'name' => $name,
            'username' => $username,
            'password' => $password,
            'role' => $role,
        ]);

        flash('success', 'เพิ่มผู้ใช้งานสำเร็จ');
        redirect('/users');
    }
}
