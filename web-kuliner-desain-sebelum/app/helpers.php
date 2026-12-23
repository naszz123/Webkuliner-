<?php
declare(strict_types=1);

function config(?string $key = null): mixed
{
    static $config = null;
    if ($config === null) {
        $config = require BASE_PATH . '/config/app.php';
    }
    if ($key === null) {
        return $config;
    }
    return $config[$key] ?? null;
}

/**
 * Membaca pasangan KEY=VALUE dari berkas .env tanpa menimpa variabel lingkungan asli.
 */
function env_load(string $path): void
{
    static $loaded = false;
    if ($loaded) {
        return;
    }
    $loaded = true;
    if (!is_file($path) || !is_readable($path)) {
        return;
    }
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }
        if (str_starts_with($line, 'export ')) {
            $line = trim(substr($line, 7));
        }
        $pos = strpos($line, '=');
        if ($pos === false) {
            continue;
        }
        $key = trim(substr($line, 0, $pos));
        $value = trim(substr($line, $pos + 1));
        if ($key === '' || getenv($key) !== false || array_key_exists($key, $_ENV)) {
            continue;
        }
        if (strlen($value) >= 2) {
            $first = $value[0];
            $last = $value[strlen($value) - 1];
            if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
                $value = substr($value, 1, -1);
            }
        }
        $_ENV[$key] = $value;
    }
}

function env(string $key, ?string $default = null): ?string
{
    if (array_key_exists($key, $_ENV)) {
        return (string) $_ENV[$key];
    }
    $value = getenv($key);
    if ($value === false) {
        return $default;
    }
    return (string) $value;
}

function env_int(string $key, int $default): int
{
    $value = env($key);
    if ($value === null || !preg_match('/^\d+$/', trim($value))) {
        return $default;
    }
    return (int) $value;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function base_url_path(): string
{
    static $base = null;
    if ($base === null) {
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php'));
        $base = ($dir === '/' || $dir === '.' || $dir === '\\') ? '' : rtrim($dir, '/');
    }
    return $base;
}

function url(string $path = ''): string
{
    if ($path === '') {
        $home = base_url_path();
        return $home === '' ? '/' : $home . '/';
    }
    if ($path[0] !== '/') {
        $path = '/' . $path;
    }
    return base_url_path() . $path;
}

function asset(string $path): string
{
    return url('/' . ltrim($path, '/'));
}

function request_path(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (!is_string($uri) || $uri === '') {
        $uri = '/';
    }
    $base = base_url_path();
    if ($base !== '' && str_starts_with($uri, $base)) {
        $uri = substr($uri, strlen($base));
    }
    return $uri === '' ? '/' : $uri;
}

function redirect(string $path, int $status = 303): never
{
    header('Location: ' . url($path), true, $status);
    exit;
}

function rupiah(int|float $amount): string
{
    return 'Rp' . number_format((float) $amount, 0, ',', '.');
}

function tanggal(string $datetime, bool $withTime = true): string
{
    $ts = strtotime($datetime);
    if ($ts === false) {
        return $datetime;
    }
    $bulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $text = date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    if ($withTime) {
        $text .= ', ' . date('H.i', $ts);
    }
    return $text;
}

function tanggal_panjang_hari_ini(): string
{
    $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $ts = time();
    return $hari[(int) date('w', $ts)] . ', ' . date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
}

function label_metode_pesan(string $metode): string
{
    return $metode === 'antar_ke_rumah' ? 'Antar ke rumah' : 'Ambil ke tempat';
}

function label_metode_bayar(string $metode): string
{
    return match ($metode) {
        'tunai' => 'Tunai',
        'debit' => 'Debit',
        'qris' => 'QRIS',
        default => $metode,
    };
}

function label_status_pesanan(string $status): string
{
    return match ($status) {
        'baru' => 'Baru',
        'diproses' => 'Diproses',
        'selesai' => 'Selesai',
        default => $status,
    };
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $sent = $_POST['_token'] ?? '';
    $stored = $_SESSION['csrf_token'] ?? '';
    if (!is_string($sent) || $stored === '' || !hash_equals($stored, $sent)) {
        http_response_code(419);
        render('public/message', [
            'title' => 'Sesi formulir kedaluwarsa | Kuliner',
            'metaDescription' => 'Sesi formulir sudah kedaluwarsa.',
            'robots' => 'noindex, nofollow',
            'active' => '',
            'kode' => '419',
            'judul' => 'Sesi formulir kedaluwarsa',
            'pesan' => 'Muat ulang halaman lalu kirim ulang formulir Anda.',
            'tombolTeks' => 'Kembali',
            'tombolUrl' => '/',
        ]);
        exit;
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function take_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

function render(string $view, array $data = [], string $layout = 'public'): void
{
    $content = (static function () use ($view, $data): string {
        extract($data, EXTR_SKIP);
        ob_start();
        require VIEW_PATH . '/' . $view . '.php';
        return (string) ob_get_clean();
    })();

    extract($data, EXTR_SKIP);
    require VIEW_PATH . '/layouts/' . $layout . '.php';
}

function admin_user(): ?array
{
    return isset($_SESSION['admin']) && is_array($_SESSION['admin']) ? $_SESSION['admin'] : null;
}

function is_admin(): bool
{
    return admin_user() !== null;
}

function require_admin(): void
{
    if (!is_admin()) {
        redirect('/admin/login');
    }
}

function admin_email(): string
{
    $admin = admin_user();
    return $admin['email'] ?? '';
}

function input_string(string $key, ?array $source = null): string
{
    $source = $source ?? $_POST;
    $value = $source[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

function kode_acak(int $length = 4): string
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $result = '';
    for ($i = 0; $i < $length; $i++) {
        $result .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $result;
}

function media_produk_url(string $path): string
{
    return url('/media/' . ltrim($path, '/'));
}

function media_ulasan_url(string $path): string
{
    return url('/admin/media/' . ltrim($path, '/'));
}

function media_pengaturan_url(string $path): string
{
    return url('/media/' . ltrim($path, '/'));
}

function pengaturan_hero_url(): string
{
    $foto = pengaturan('hero_foto');
    return $foto !== '' ? media_pengaturan_url($foto) : asset('assets/img/hero.jpg');
}

function pengaturan_ikon_url(): string
{
    $ikon = pengaturan('ikon_web');
    return $ikon !== '' ? media_pengaturan_url($ikon) : asset('assets/img/favicon.svg');
}

function pengaturan_ikon_tipe(): string
{
    return pengaturan('ikon_web') !== '' ? 'image/png' : 'image/svg+xml';
}
