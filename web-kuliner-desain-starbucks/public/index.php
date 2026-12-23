<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';

// Saat dijalankan dengan server bawaan PHP, berkas statis di public/ dilayani langsung.
if (PHP_SAPI === 'cli-server') {
    $staticPath = __DIR__ . (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    if (is_file($staticPath)) {
        return false;
    }
}

header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$routes = require BASE_PATH . '/config/routes.php';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = request_path();
if ($path !== '/' && str_ends_with($path, '/')) {
    $path = rtrim($path, '/');
}

$handler = null;
$params = [];
foreach ($routes as [$routeMethod, $pattern, $name]) {
    if ($routeMethod !== $method) {
        continue;
    }
    if (str_starts_with($pattern, '#')) {
        if (preg_match($pattern, $path, $matches) === 1) {
            $handler = $name;
            $params = array_slice($matches, 1);
            break;
        }
    } elseif ($pattern === $path) {
        $handler = $name;
        break;
    }
}

if ($handler !== null && function_exists($handler)) {
    $handler(...$params);
    return;
}

page_not_found();
