<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = (string) env('DB_HOST', '127.0.0.1');
    $port = (string) env('DB_PORT', '3306');
    $name = (string) env('DB_NAME', 'kuliner');
    $dsn = 'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $name . ';charset=utf8mb4';

    try {
        $pdo = new PDO($dsn, (string) env('DB_USER', ''), (string) env('DB_PASS', ''), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        // Samakan zona waktu sesi database dengan Asia/Jakarta agar CURRENT_TIMESTAMP konsisten dengan PHP.
        $pdo->exec("SET time_zone = '+07:00'");
    } catch (PDOException $e) {
        error_log('Koneksi database gagal: ' . $e->getMessage());
        if (PHP_SAPI === 'cli') {
            fwrite(STDERR, "Koneksi database gagal. Periksa konfigurasi DB_* di .env\n");
            exit(1);
        }
        http_response_code(500);
        header('Content-Type: text/html; charset=UTF-8');
        render('public/message', [
            'title' => 'Layanan sedang bermasalah | Kuliner',
            'metaDescription' => 'Layanan sedang bermasalah.',
            'robots' => 'noindex, nofollow',
            'kode' => '500',
            'judul' => 'Layanan sedang bermasalah',
            'pesan' => 'Kami belum bisa menampilkan halaman ini. Silakan coba beberapa saat lagi.',
            'tombolTeks' => 'Coba Lagi',
            'tombolUrl' => '/',
        ], 'auth');
        exit;
    }

    return $pdo;
}

function db_semua(string $sql, array $params = []): array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function db_satu(string $sql, array $params = []): ?array
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row === false ? null : $row;
}

function db_nilai(string $sql, array $params = []): mixed
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

function db_jalankan(string $sql, array $params = []): int
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->rowCount();
}

// ---------- Pengaturan usaha ----------

function pengaturan_default(): array
{
    return [
        'nama_usaha' => (string) (env('APP_NAME', 'Kuliner') ?: 'Kuliner'),
        'tagline' => 'Masakan rumahan, dimasak saat dipesan.',
        'email_usaha' => 'halo@kuliner.test',
        'telepon' => '0812-0000-0000',
        'alamat' => 'Jl. Melati No. 12, Bandung',
        'maps_embed' => (string) env('GOOGLE_MAPS_EMBED_URL', ''),
        'instagram' => (string) env('SOCIAL_INSTAGRAM_URL', ''),
        'facebook' => (string) env('SOCIAL_FACEBOOK_URL', ''),
        'tiktok' => (string) env('SOCIAL_TIKTOK_URL', ''),
        'hero_foto' => '',
        'ikon_web' => '',
    ];
}

function pengaturan_semua(bool $muatUlang = false): array
{
    static $data = null;
    if ($data === null || $muatUlang) {
        $data = pengaturan_default();
        foreach (db_semua('SELECT kunci, nilai FROM pengaturan') as $baris) {
            if (array_key_exists($baris['kunci'], $data)) {
                $data[$baris['kunci']] = (string) $baris['nilai'];
            }
        }
    }
    return $data;
}

function pengaturan(string $kunci): string
{
    $data = pengaturan_semua();
    return $data[$kunci] ?? '';
}

// ---------- Data bersama ----------

function produk_punya_kolom_kategori(): bool
{
    static $ada = null;
    if ($ada === null) {
        $ada = db_nilai("SHOW COLUMNS FROM produk LIKE 'kategori'") !== false;
    }
    return $ada;
}

function produk_kategori_dari_teks(string $nama, string $deskripsi): string
{
    $teks = mb_strtolower($nama . ' ' . $deskripsi);
    return preg_match('/\b(teh|kopi|jus|susu|es|wedang|boba|matcha|soda|limun|smoothie|minuman)\b/u', $teks) === 1
        ? 'minuman'
        : 'makanan';
}

function produk_semua(): array
{
    if (produk_punya_kolom_kategori()) {
        return db_semua('SELECT id, nama, deskripsi, kategori, harga, foto, ukuran_foto_asli_kb, ukuran_foto_kompres_kb FROM produk ORDER BY id ASC');
    }

    // Basis data lama tanpa kolom kategori: tentukan dari nama dan deskripsi.
    $produk = db_semua('SELECT id, nama, deskripsi, harga, foto, ukuran_foto_asli_kb, ukuran_foto_kompres_kb FROM produk ORDER BY id ASC');
    foreach ($produk as &$p) {
        $p['kategori'] = produk_kategori_dari_teks((string) $p['nama'], (string) $p['deskripsi']);
    }
    unset($p);
    return $produk;
}

function produk_cari(int $id): ?array
{
    return db_satu('SELECT * FROM produk WHERE id = ?', [$id]);
}

// ---------- Kode promo ----------

function kode_promo_tabel_ada(): bool
{
    static $ada = null;
    if ($ada === null) {
        $ada = db_nilai("SHOW TABLES LIKE 'kode_promo'") !== false;
    }
    return $ada;
}

function pesanan_punya_kolom_promo(): bool
{
    static $ada = null;
    if ($ada === null) {
        $ada = db_nilai("SHOW COLUMNS FROM pesanan LIKE 'kode_promo'") !== false;
    }
    return $ada;
}

function kode_promo_semua(): array
{
    if (!kode_promo_tabel_ada()) {
        return [];
    }
    return db_semua('SELECT * FROM kode_promo ORDER BY kode ASC');
}

function kode_promo_aktif(string $kode): ?array
{
    if ($kode === '' || !kode_promo_tabel_ada()) {
        return null;
    }
    $promo = db_satu('SELECT * FROM kode_promo WHERE kode = ? LIMIT 1', [$kode]);
    if ($promo === null || (int) $promo['aktif'] !== 1) {
        return null;
    }
    return $promo;
}

function admin_ambil(): ?array
{
    $sesi = admin_user();
    if ($sesi === null) {
        return null;
    }
    if (isset($sesi['id'])) {
        $admin = db_satu('SELECT id, email, password_hash FROM admin WHERE id = ?', [(int) $sesi['id']]);
        if ($admin !== null) {
            return $admin;
        }
    }
    $email = (string) ($sesi['email'] ?? '');
    if ($email === '') {
        return null;
    }
    return db_satu('SELECT id, email, password_hash FROM admin WHERE email = ?', [$email]);
}

function admin_notif_count(): int
{
    return (int) db_nilai('SELECT COUNT(*) FROM pesanan WHERE sudah_dilihat = 0');
}

function pesanan_cari(int $id): ?array
{
    return db_satu('SELECT * FROM pesanan WHERE id = ?', [$id]);
}

function pesanan_item(int $pesananId): array
{
    return db_semua(
        'SELECT id, produk_id, nama_produk, harga_satuan, qty, subtotal FROM pesanan_item WHERE pesanan_id = ? ORDER BY id ASC',
        [$pesananId]
    );
}
