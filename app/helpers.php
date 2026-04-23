<?php

declare(strict_types=1);

function config(string $path): mixed
{
    static $items = [];

    [$file, $key] = array_pad(explode('.', $path, 2), 2, null);

    if (!isset($items[$file])) {
        $items[$file] = require __DIR__ . '/../config/' . $file . '.php';
    }

    if ($key === null) {
        return $items[$file];
    }

    return $items[$file][$key] ?? null;
}

function view(string $template, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require __DIR__ . '/views/' . $template . '.php';
}

function redirect(string $path): never
{
    header('Location: ' . config('app.base_url') . $path);
    exit;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function request_method(): string
{
    return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);

    return $value;
}

function csrf_token(): string
{
    if (!isset($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . csrf_token() . '">';
}

function validate_csrf(): void
{
    $token = $_POST['_csrf'] ?? '';
    if (!hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        http_response_code(419);
        echo 'CSRF token mismatch';
        exit;
    }
}

function can(string $role): bool
{
    return ($_SESSION['user']['role'] ?? null) === $role;
}
