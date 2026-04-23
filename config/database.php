<?php

return [
    'driver' => $_ENV['DB_DRIVER'] ?? 'sqlite',
    'sqlite_path' => __DIR__ . '/../storage/database.sqlite',
    'host' => $_ENV['DB_HOST'] ?? '127.0.0.1',
    'port' => (int) ($_ENV['DB_PORT'] ?? 3306),
    'database' => $_ENV['DB_DATABASE'] ?? 'pos_hrst',
    'username' => $_ENV['DB_USERNAME'] ?? 'root',
    'password' => $_ENV['DB_PASSWORD'] ?? '',
    'charset' => 'utf8mb4',
];
