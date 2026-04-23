<?php

declare(strict_types=1);

require __DIR__ . '/../app/helpers.php';

session_name(config('app.session_name'));
session_start();

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = __DIR__ . '/../app/' . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

date_default_timezone_set(config('app.timezone'));

$db = new App\Core\Database(config('database'));
require __DIR__ . '/../database/init.php';
initializeDatabase($db);

$router = new App\Core\Router();
require __DIR__ . '/../routes/web.php';
$router->dispatch(request_method(), $_SERVER['REQUEST_URI'] ?? '/');
