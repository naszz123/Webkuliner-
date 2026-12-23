<?php
declare(strict_types=1);

// Jangan tampilkan detail error PHP ke pengunjung; catat ke log server.
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

date_default_timezone_set('Asia/Jakarta');

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('VIEW_PATH', BASE_PATH . '/views');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('UPLOAD_PATH', BASE_PATH . '/uploads');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('kuliner_sesi');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require APP_PATH . '/helpers.php';
env_load(BASE_PATH . '/.env');
require APP_PATH . '/db.php';
require APP_PATH . '/upload.php';
require APP_PATH . '/icons.php';
require APP_PATH . '/pages/public.php';
require APP_PATH . '/pages/media.php';
require APP_PATH . '/pages/admin.php';
