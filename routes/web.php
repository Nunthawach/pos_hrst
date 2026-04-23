<?php

declare(strict_types=1);

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\ProductController;
use App\Controllers\SaleController;
use App\Controllers\UserController;
use App\Core\Auth;
use App\Core\Router;

/** @var Router $router */
$router->get('/', static function (): void {
    if (Auth::check()) {
        redirect('/dashboard');
    }

    redirect('/login');
});

$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout'], [static fn () => Auth::requireAuth()]);

$router->get('/dashboard', [DashboardController::class, 'index'], [static fn () => Auth::requireAuth()]);

$router->get('/products', [ProductController::class, 'index'], [static fn () => Auth::requireAuth()]);
$router->post('/products', [ProductController::class, 'store'], [static fn () => Auth::requireRole('admin')]);

$router->get('/sales', [SaleController::class, 'index'], [static fn () => Auth::requireAuth()]);
$router->post('/sales', [SaleController::class, 'store'], [static fn () => Auth::requireAuth()]);

$router->get('/users', [UserController::class, 'index'], [static fn () => Auth::requireRole('admin')]);
$router->post('/users', [UserController::class, 'store'], [static fn () => Auth::requireRole('admin')]);
