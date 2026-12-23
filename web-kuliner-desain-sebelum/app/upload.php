<?php
declare(strict_types=1);

/**
 * Kegagalan pemrosesan unggahan dengan pesan yang aman ditampilkan ke pengguna.
 */
final class UploadException extends RuntimeException
{
}

/**
 * Mengubah struktur $_FILES (satu file atau multiple) menjadi daftar file yang mudah diperiksa.
 */
function daftar_file_unggahan(string $field): array
{
    if (!isset($_FILES[$field]) || !is_array($_FILES[$field])) {
        return [];
    }
    $file = $_FILES[$field];
    $daftar = [];

    if (isset($file['name']) && is_array($file['name'])) {
        foreach ($file['name'] as $i => $name) {
            if (($file['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            $daftar[] = [
                'name' => (string) $name,
                'type' => (string) ($file['type'][$i] ?? ''),
                'tmp_name' => (string) ($file['tmp_name'][$i] ?? ''),
                'error' => (int) ($file['error'][$i] ?? UPLOAD_ERR_NO_FILE),
                'size' => (int) ($file['size'][$i] ?? 0),
            ];
        }
        return $daftar;
    }

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $daftar[] = [
            'name' => (string) ($file['name'] ?? ''),
            'type' => (string) ($file['type'] ?? ''),
            'tmp_name' => (string) ($file['tmp_name'] ?? ''),
            'error' => (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE),
            'size' => (int) ($file['size'] ?? 0),
        ];
    }
    return $daftar;
}

function mime_asli(string $tmpPath): string
{
    if ($tmpPath === '' || !is_file($tmpPath)) {
        return '';
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    return (string) $finfo->file($tmpPath);
}

function ekstensi_file(string $nama): string
{
    return strtolower(pathinfo($nama, PATHINFO_EXTENSION));
}

/**
 * Memeriksa satu berkas unggahan: kode error, ekstensi, MIME asli, dan ukuran maksimal.
 * Mengembalikan pesan kesalahan, atau null bila lolos.
 */
function upload_periksa_media(array $file, array $mimeValid, array $extValid, int $maksMb, string $pesanFormat, string $pesanUkuran): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        return 'Berkas gagal diproses, coba unggah ulang.';
    }
    $tmp = (string) ($file['tmp_name'] ?? '');
    if ($tmp === '' || !is_uploaded_file($tmp) || !is_file($tmp)) {
        return 'Berkas gagal diproses, coba unggah ulang.';
    }
    $ext = ekstensi_file((string) ($file['name'] ?? ''));
    $mime = mime_asli($tmp);
    if (!in_array($ext, $extValid, true) || !in_array($mime, $mimeValid, true)) {
        return $pesanFormat;
    }
    if ((int) filesize($tmp) > $maksMb * 1024 * 1024) {
        return $pesanUkuran;
    }
    return null;
}

function upload_kb(int $bytes): int
{
    return max(1, (int) ceil($bytes / 1024));
}

function upload_folder(string $sub): string
{
    $sub = trim($sub, '/');
    if (preg_match('/^[a-z]+$/', $sub) !== 1) {
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }
    $dir = UPLOAD_PATH . '/' . $sub;
    if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
        error_log('Folder unggahan tidak bisa dibuat: ' . $dir);
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }
    if (!is_writable($dir)) {
        error_log('Folder unggahan tidak bisa ditulis: ' . $dir);
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }
    return $dir;
}

function upload_hapus(string $path): void
{
    if ($path === '' || str_contains($path, '..') || str_starts_with($path, '/')) {
        return;
    }
    $full = UPLOAD_PATH . '/' . $path;
    if (is_file($full)) {
        @unlink($full);
    }
}

/**
 * Kompres foto ke JPEG kualitas 75 dengan lebar maksimal sesuai parameter (tidak diperbesar).
 *
 * @return array{path: string, file: string, asli_kb: int, kompres_kb: int}
 */
function upload_kompres_foto(string $tmp, string $sub, int $maksLebar = 1280): array
{
    if ($tmp === '' || !is_file($tmp)) {
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }
    $maksLebar = max(1, $maksLebar);

    // Foto resolusi besar butuh memori lebih saat dibuka dengan GD.
    @ini_set('memory_limit', '512M');

    $ukuranAsli = (int) filesize($tmp);
    $info = @getimagesize($tmp);
    if (!is_array($info) || (int) $info[0] < 1 || (int) $info[1] < 1) {
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }

    $sumber = @imagecreatefromstring((string) file_get_contents($tmp));
    if ($sumber === false) {
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }
    if (!imageistruecolor($sumber)) {
        imagepalettetotruecolor($sumber);
    }

    $lebar = imagesx($sumber);
    $tinggi = imagesy($sumber);
    $lebarBaru = min($lebar, $maksLebar);
    $tinggiBaru = max(1, (int) round($tinggi * $lebarBaru / $lebar));

    $tujuan = imagecreatetruecolor($lebarBaru, $tinggiBaru);
    if ($tujuan === false) {
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }
    // Latar putih untuk PNG/WEBP transparan karena keluaran berupa JPEG.
    $putih = imagecolorallocate($tujuan, 255, 255, 255);
    imagefilledrectangle($tujuan, 0, 0, $lebarBaru - 1, $tinggiBaru - 1, $putih);
    imagecopyresampled($tujuan, $sumber, 0, 0, 0, 0, $lebarBaru, $tinggiBaru, $lebar, $tinggi);

    $dir = upload_folder($sub);
    $nama = bin2hex(random_bytes(16)) . '.jpg';
    $file = $dir . '/' . $nama;
    $tersimpan = @imagejpeg($tujuan, $file, 75);

    if (!$tersimpan || !is_file($file) || filesize($file) === 0) {
        if (is_file($file)) {
            @unlink($file);
        }
        error_log('Kompresi foto gagal: ' . (string) ($info['mime'] ?? 'tidak diketahui'));
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }

    clearstatcache(true, $file);
    $hasil = [
        'path' => $sub . '/' . $nama,
        'file' => $file,
        'asli_kb' => upload_kb($ukuranAsli),
        'kompres_kb' => upload_kb((int) filesize($file)),
    ];
    @unlink($tmp);
    return $hasil;
}

/**
 * Kompres ikon website menjadi PNG persegi (potong tengah) dengan alpha dipertahankan.
 *
 * @return array{path: string, file: string, asli_kb: int, kompres_kb: int}
 */
function upload_kompres_ikon(string $tmp, string $sub, int $ukuran = 128): array
{
    if ($tmp === '' || !is_file($tmp)) {
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }
    $ukuran = max(16, $ukuran);
    @ini_set('memory_limit', '512M');

    $ukuranAsli = (int) filesize($tmp);
    $info = @getimagesize($tmp);
    if (!is_array($info) || (int) $info[0] < 1 || (int) $info[1] < 1) {
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }

    $sumber = @imagecreatefromstring((string) file_get_contents($tmp));
    if ($sumber === false) {
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }
    if (!imageistruecolor($sumber)) {
        imagepalettetotruecolor($sumber);
    }

    $lebar = imagesx($sumber);
    $tinggi = imagesy($sumber);
    $sisi = min($lebar, $tinggi);
    $sumberX = (int) floor(($lebar - $sisi) / 2);
    $sumberY = (int) floor(($tinggi - $sisi) / 2);

    $tujuan = imagecreatetruecolor($ukuran, $ukuran);
    if ($tujuan === false) {
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }
    imagealphablending($tujuan, false);
    imagesavealpha($tujuan, true);
    $transparan = imagecolorallocatealpha($tujuan, 0, 0, 0, 127);
    imagefilledrectangle($tujuan, 0, 0, $ukuran - 1, $ukuran - 1, $transparan);
    imagecopyresampled($tujuan, $sumber, 0, 0, $sumberX, $sumberY, $ukuran, $ukuran, $sisi, $sisi);

    $dir = upload_folder($sub);
    $nama = bin2hex(random_bytes(16)) . '.png';
    $file = $dir . '/' . $nama;
    $tersimpan = @imagepng($tujuan, $file, 9);

    if (!$tersimpan || !is_file($file) || filesize($file) === 0) {
        if (is_file($file)) {
            @unlink($file);
        }
        error_log('Kompresi ikon gagal: ' . (string) ($info['mime'] ?? 'tidak diketahui'));
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }

    clearstatcache(true, $file);
    $hasil = [
        'path' => $sub . '/' . $nama,
        'file' => $file,
        'asli_kb' => upload_kb($ukuranAsli),
        'kompres_kb' => upload_kb((int) filesize($file)),
    ];
    @unlink($tmp);
    return $hasil;
}

function video_ffprobe_path(): string
{
    return (string) (env('FFPROBE_PATH', '/usr/bin/ffprobe') ?: '/usr/bin/ffprobe');
}

function video_ffmpeg_path(): string
{
    return (string) (env('FFMPEG_PATH', '/usr/bin/ffmpeg') ?: '/usr/bin/ffmpeg');
}

/**
 * Apakah biner video benar-benar bisa dijalankan di hosting ini.
 * Hosting bersama sering tidak menyediakan ffmpeg/ffprobe atau mematikan exec(),
 * jadi keberadaannya harus diperiksa dulu, bukan diasumsikan.
 */
function video_biner_tersedia(string $path): bool
{
    if ($path === '' || !function_exists('exec')) {
        return false;
    }
    if (str_contains($path, '/')) {
        return is_file($path) && is_executable($path);
    }
    $jalurPath = (string) (getenv('PATH') ?: ($_SERVER['PATH'] ?? ''));
    foreach (explode(PATH_SEPARATOR, $jalurPath) as $dir) {
        if ($dir !== '' && is_executable(rtrim($dir, '/') . '/' . $path)) {
            return true;
        }
    }
    return false;
}

function ffmpeg_tersedia(): bool
{
    return video_biner_tersedia(video_ffmpeg_path());
}

function ffprobe_tersedia(): bool
{
    return video_biner_tersedia(video_ffprobe_path());
}

/**
 * Durasi video dalam detik menurut ffprobe. Melempar UploadException bila ffprobe tidak ada atau berkas tidak terbaca.
 */
function video_durasi(string $file): float
{
    $ffprobe = video_ffprobe_path();
    if (!is_file($file) || !is_executable($ffprobe)) {
        error_log('ffprobe tidak tersedia atau berkas tidak ditemukan: ' . $ffprobe);
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }
    $perintah = escapeshellarg($ffprobe)
        . ' -v error -show_entries format=duration -of default=noprint_wrappers=1:nokey=1 '
        . escapeshellarg($file) . ' 2>&1';
    $keluaran = [];
    $kode = 0;
    exec($perintah, $keluaran, $kode);
    $teks = trim(implode("\n", $keluaran));
    if ($kode !== 0 || !is_numeric($teks) || (float) $teks <= 0) {
        error_log('ffprobe gagal membaca durasi video: ' . $teks);
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }
    return (float) $teks;
}

/**
 * Durasi video bila ffprobe tersedia, atau null bila hosting tidak mendukungnya.
 * Bila ffprobe ada tetapi berkasnya rusak, tetap melempar UploadException.
 */
function video_durasi_atau_null(string $file): ?float
{
    if (!ffprobe_tersedia()) {
        return null;
    }
    return video_durasi($file);
}

/**
 * Simpan video apa adanya tanpa kompresi, untuk hosting tanpa ffmpeg.
 * Ekstensi ditentukan dari MIME asli berkas.
 *
 * @return array{path: string, file: string, asli_kb: int, kompres_kb: int, durasi_detik: ?int}
 */
function upload_simpan_video_asli(string $tmp, string $sub, float $durasiDetik): array
{
    $mime = mime_asli($tmp);
    $ekstensi = match ($mime) {
        'video/mp4' => 'mp4',
        'video/quicktime' => 'mov',
        default => null,
    };
    if ($ekstensi === null) {
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }

    $ukuranAsli = (int) filesize($tmp);
    $dir = upload_folder($sub);
    $nama = bin2hex(random_bytes(16)) . '.' . $ekstensi;
    $file = $dir . '/' . $nama;
    if (!@copy($tmp, $file) || !is_file($file) || filesize($file) === 0) {
        if (is_file($file)) {
            @unlink($file);
        }
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }

    clearstatcache(true, $file);
    $hasil = [
        'path' => $sub . '/' . $nama,
        'file' => $file,
        'asli_kb' => upload_kb($ukuranAsli),
        'kompres_kb' => upload_kb((int) filesize($file)),
        'durasi_detik' => $durasiDetik > 0 ? (int) ceil($durasiDetik) : null,
    ];
    @unlink($tmp);
    return $hasil;
}

/**
 * Kompres video ke MP4 H.264 dengan kotak resolusi maksimal 1280x720 dan audio AAC 128 kbps.
 * Bila hosting tidak menyediakan ffmpeg yang bisa dijalankan, video disimpan
 * apa adanya tanpa kompresi. Kegagalan transkode juga kembali ke berkas asli.
 *
 * @return array{path: string, file: string, asli_kb: int, kompres_kb: int, durasi_detik: ?int}
 */
function upload_kompres_video(string $tmp, string $sub, float $durasiDetik): array
{
    if ($tmp === '' || !is_file($tmp)) {
        throw new UploadException('Berkas gagal diproses, coba unggah ulang.');
    }

    if (!ffmpeg_tersedia()) {
        return upload_simpan_video_asli($tmp, $sub, $durasiDetik);
    }
    $ffmpeg = video_ffmpeg_path();

    $ukuranAsli = (int) filesize($tmp);
    $dir = upload_folder($sub);
    $nama = bin2hex(random_bytes(16)) . '.mp4';
    $file = $dir . '/' . $nama;

    $filter = "scale='min(1280,iw)':'min(720,ih)':force_original_aspect_ratio=decrease:force_divisible_by=2";
    $perintah = escapeshellarg($ffmpeg)
        . ' -nostdin -hide_banner -loglevel error -y -i ' . escapeshellarg($tmp)
        . ' -vf ' . escapeshellarg($filter)
        . ' -c:v libx264 -preset veryfast -crf 28 -pix_fmt yuv420p'
        . ' -c:a aac -b:a 128k -movflags +faststart '
        . escapeshellarg($file) . ' 2>&1';
    $keluaran = [];
    $kode = 0;
    exec($perintah, $keluaran, $kode);

    if ($kode !== 0 || !is_file($file) || filesize($file) === 0) {
        if (is_file($file)) {
            @unlink($file);
        }
        error_log('Kompresi video gagal, berkas asli disimpan: ' . trim(implode("\n", $keluaran)));
        return upload_simpan_video_asli($tmp, $sub, $durasiDetik);
    }

    $durasiHasil = video_durasi_atau_null($file) ?? $durasiDetik;

    clearstatcache(true, $file);
    $hasil = [
        'path' => $sub . '/' . $nama,
        'file' => $file,
        'asli_kb' => upload_kb($ukuranAsli),
        'kompres_kb' => upload_kb((int) filesize($file)),
        'durasi_detik' => $durasiHasil > 0 ? (int) min(20, max(1, (int) ceil($durasiHasil))) : null,
    ];
    @unlink($tmp);
    return $hasil;
}
