<?php
declare(strict_types=1);

/**
 * Perintah seed akun admin Kuliner.
 *
 * Pemakaian:
 *   php database/seed_admin.php <email> <password>
 *
 * Menambah akun admin baru, atau memperbarui password bila email sudah terdaftar.
 * Password di-hash dengan bcrypt sebelum disimpan.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Perintah ini hanya bisa dijalankan dari CLI.\n");
}

require dirname(__DIR__) . '/app/bootstrap.php';

$args = array_slice($argv, 1);
if (count($args) !== 2) {
    fwrite(STDERR, "Pemakaian: php database/seed_admin.php <email> <password>\n");
    exit(1);
}

$email = strtolower(trim($args[0]));
$password = $args[1];

if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 150) {
    fwrite(STDERR, "Email admin tidak valid.\n");
    exit(1);
}
if (strlen($password) < 8) {
    fwrite(STDERR, "Password minimal 8 karakter.\n");
    exit(1);
}
if (strlen($password) > 72) {
    fwrite(STDERR, "Password maksimal 72 karakter (batas bcrypt).\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_BCRYPT);
if ($hash === false) {
    fwrite(STDERR, "Gagal membuat hash password.\n");
    exit(1);
}

$pdo = db();
$pdo->beginTransaction();
try {
    $ada = db_satu('SELECT id FROM admin WHERE email = ? FOR UPDATE', [$email]);
    if ($ada !== null) {
        db_jalankan('UPDATE admin SET password_hash = ? WHERE id = ?', [$hash, (int) $ada['id']]);
        $pdo->commit();
        echo "Password admin {$email} sudah diperbarui.\n";
    } else {
        db_jalankan('INSERT INTO admin (email, password_hash) VALUES (?, ?)', [$email, $hash]);
        $pdo->commit();
        echo "Akun admin {$email} berhasil dibuat.\n";
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, "Seed admin gagal: " . $e->getMessage() . "\n");
    exit(1);
}
