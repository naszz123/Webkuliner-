<?php
declare(strict_types=1);

/**
 * Mengirim berkas dari folder uploads/ lewat PHP, termasuk dukungan Range sederhana untuk video.
 */
function media_kirim_berkas(string $path, string $mime, bool $dukungRange, string $cacheControl): void
{
    if (!is_file($path) || !is_readable($path)) {
        http_response_code(404);
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Berkas tidak ditemukan.';
        exit;
    }

    $ukuran = (int) filesize($path);
    $mulai = 0;
    $akhir = $ukuran - 1;
    $status = 200;

    if ($dukungRange && isset($_SERVER['HTTP_RANGE']) && is_string($_SERVER['HTTP_RANGE']) && $_SERVER['HTTP_RANGE'] !== '') {
        if (preg_match('/^bytes=(\d*)-(\d*)$/', trim($_SERVER['HTTP_RANGE']), $cocok) === 1) {
            $dari = $cocok[1];
            $sampai = $cocok[2];
            if ($dari === '' && $sampai !== '') {
                $panjangDiminta = (int) $sampai;
                $mulai = max(0, $ukuran - $panjangDiminta);
                $akhir = $ukuran - 1;
                if ($panjangDiminta < 1) {
                    http_response_code(416);
                    header('Content-Range: bytes */' . $ukuran);
                    exit;
                }
            } elseif ($dari !== '') {
                $mulai = (int) $dari;
                $akhir = $sampai === '' ? $ukuran - 1 : min((int) $sampai, $ukuran - 1);
            }
            if ($dari !== '' || $sampai !== '') {
                if ($mulai > $akhir || $mulai >= $ukuran) {
                    http_response_code(416);
                    header('Content-Range: bytes */' . $ukuran);
                    exit;
                }
                $status = 206;
            }
        }
    }

    $panjang = $akhir - $mulai + 1;
    http_response_code($status);
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . $panjang);
    header('Accept-Ranges: ' . ($dukungRange ? 'bytes' : 'none'));
    header('X-Content-Type-Options: nosniff');
    header('Content-Disposition: inline; filename="' . basename($path) . '"');
    header('Cache-Control: ' . $cacheControl);
    if ($status === 206) {
        header('Content-Range: bytes ' . $mulai . '-' . $akhir . '/' . $ukuran);
    }

    $berkas = fopen($path, 'rb');
    if ($berkas === false) {
        exit;
    }
    fseek($berkas, $mulai);
    $sisa = $panjang;
    while ($sisa > 0 && !feof($berkas)) {
        $bagian = fread($berkas, min(65536, $sisa));
        if ($bagian === false) {
            break;
        }
        echo $bagian;
        $sisa -= strlen($bagian);
        @flush();
    }
    fclose($berkas);
    exit;
}

function media_produk(string $file): void
{
    if (preg_match('/^[a-f0-9]{32}\.jpg$/', $file) !== 1) {
        http_response_code(404);
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Berkas tidak ditemukan.';
        exit;
    }
    media_kirim_berkas(UPLOAD_PATH . '/produk/' . $file, 'image/jpeg', false, 'public, max-age=86400');
}

function media_pengaturan(string $file): void
{
    if (preg_match('/^[a-f0-9]{32}\.(jpg|png)$/', $file, $cocok) !== 1) {
        http_response_code(404);
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Berkas tidak ditemukan.';
        exit;
    }
    media_kirim_berkas(
        UPLOAD_PATH . '/pengaturan/' . $file,
        $cocok[1] === 'png' ? 'image/png' : 'image/jpeg',
        false,
        'public, max-age=86400'
    );
}

function media_ulasan(string $file): void
{
    require_admin();
    if (preg_match('/^[a-f0-9]{32}\.(jpg|mp4)$/', $file, $cocok) !== 1) {
        http_response_code(404);
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Berkas tidak ditemukan.';
        exit;
    }
    // Lepaskan kunci sesi agar permintaan lain tidak tertahan saat video dialirkan.
    session_write_close();
    $video = $cocok[1] === 'mp4';
    media_kirim_berkas(
        UPLOAD_PATH . '/ulasan/' . $file,
        $video ? 'video/mp4' : 'image/jpeg',
        $video,
        'private, max-age=3600'
    );
}
