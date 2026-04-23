<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Models\User;

class AuthController extends BaseController
{
    public function loginForm(): void
    {
        view('auth/login');
    }

    public function login(): void
    {
        validate_csrf();

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $_SESSION['_old'] = ['username' => $username];

        if ($username === '' || $password === '') {
            flash('error', 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน');
            redirect('/login');
        }

        $userModel = new User($this->db);
        $user = $userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            flash('error', 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง');
            redirect('/login');
        }

        Auth::login($user);
        unset($_SESSION['_old']);

        flash('success', 'เข้าสู่ระบบสำเร็จ');
        redirect('/dashboard');
    }

    public function logout(): void
    {
        validate_csrf();
        Auth::logout();
        flash('success', 'ออกจากระบบแล้ว');
        redirect('/login');
    }
}
