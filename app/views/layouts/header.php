<?php

use App\Core\Auth;

$user = Auth::user();
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
?>
<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(config('app.name')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(180deg, #f4f7ff, #f8f9fa); min-height: 100vh; }
        .glass { backdrop-filter: blur(8px); background: rgba(255,255,255,.75); border: 1px solid rgba(255,255,255,.35); }
        .card-modern { border: 0; border-radius: 1rem; box-shadow: 0 10px 30px rgba(30, 41, 59, .08); }
        .nav-link.active { font-weight: 700; color: #0d6efd !important; }
    </style>
</head>
<body>
<?php if ($user): ?>
<nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/dashboard"><i class="bi bi-shop-window me-2"></i>Modern POS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link <?= $path === '/dashboard' ? 'active' : '' ?>" href="/dashboard">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link <?= $path === '/sales' ? 'active' : '' ?>" href="/sales">ขายสินค้า</a></li>
                <li class="nav-item"><a class="nav-link <?= $path === '/products' ? 'active' : '' ?>" href="/products">สินค้า</a></li>
                <?php if ($user['role'] === 'admin'): ?>
                    <li class="nav-item"><a class="nav-link <?= $path === '/users' ? 'active' : '' ?>" href="/users">ผู้ใช้งาน</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <span class="badge text-bg-primary text-uppercase"><?= e($user['role']) ?></span>
                <span class="text-muted small">สวัสดี, <?= e($user['name']) ?></span>
                <form method="post" action="/logout" class="m-0">
                    <?= csrf_field() ?>
                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right me-1"></i>ออกจากระบบ</button>
                </form>
            </div>
        </div>
    </div>
</nav>
<?php endif; ?>
<div class="container py-4">
<?php if ($success = flash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert"><?= e($success) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if ($error = flash('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert"><?= e($error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
