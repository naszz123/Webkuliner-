<?php
declare(strict_types=1);

function page_home(): void
{
    $nama = pengaturan('nama_usaha');
    $heroUrl = pengaturan_hero_url();
    $ringkasanUlasan = db_satu('SELECT AVG(bintang) AS rata, COUNT(*) AS total FROM ulasan');
    $totalUlasan = (int) ($ringkasanUlasan['total'] ?? 0);
    $ulasan = db_semua('SELECT nama_pengulas, bintang, isi, created_at FROM ulasan ORDER BY created_at DESC, id DESC LIMIT 6');
    render('public/home', [
        'title' => $nama . ' | Menu Rumah Makan dengan Harga dan Foto',
        'metaDescription' => 'Lihat menu, foto, dan harga ' . $nama . '. Pesan ambil ke tempat atau antar ke rumah, lalu baca ulasan pembeli.',
        'robots' => 'index, follow',
        'active' => 'beranda',
        'ogImage' => $heroUrl,
        'heroUrl' => $heroUrl,
        'namaUsaha' => $nama,
        'produk' => produk_semua(),
        'ulasan' => $ulasan,
        'totalUlasan' => $totalUlasan,
        'rataUlasan' => $totalUlasan > 0 ? (float) $ringkasanUlasan['rata'] : 0.0,
    ]);
}

function render_order_form(array $old, array $errors, int $status = 200): void
{
    $nama = pengaturan('nama_usaha');
    http_response_code($status);
    render('public/order', [
        'title' => 'Pesan Menu ' . $nama . ' | Ambil ke Tempat atau Antar ke Rumah',
        'metaDescription' => 'Pilih menu ' . $nama . ', tentukan jumlah, lalu pesan untuk diambil ke tempat atau diantar ke rumah. Pembayaran dilakukan di kasir.',
        'robots' => $status === 200 ? 'index, follow' : 'noindex, nofollow',
        'active' => 'pesan',
        'produk' => produk_semua(),
        'old' => $old,
        'errors' => $errors,
        'errorFields' => [
            'nama_pembeli' => 'nama_pembeli',
            'no_hp' => 'no_hp',
            'alamat' => 'alamat',
            'kode_promo' => 'kode_promo',
        ],
    ]);
}

function page_order(): void
{
    render_order_form([
        'qty' => [],
        'nama_pembeli' => '',
        'no_hp' => '',
        'kode_promo' => '',
        'metode_pesan' => 'ambil_ke_tempat',
        'alamat' => '',
    ], []);
}

function promo_lookup(): void
{
    header('Content-Type: application/json; charset=UTF-8');
    $kode = mb_strtoupper(trim((string) ($_GET['kode'] ?? '')));
    if ($kode === '') {
        echo json_encode(['ok' => false, 'persen' => 0, 'message' => '']);
        return;
    }
    $promo = kode_promo_aktif($kode);
    if ($promo === null) {
        echo json_encode(['ok' => false, 'persen' => 0, 'message' => 'Kode promo tidak ditemukan atau sudah tidak aktif.']);
        return;
    }
    $persen = (int) $promo['persen'];
    echo json_encode(['ok' => true, 'persen' => $persen, 'message' => 'Kode promo berlaku, diskon ' . $persen . '%.']);
}

function order_submit(): void
{
    verify_csrf();

    $produk = produk_semua();
    $errors = [];

    if (input_string('situs_web') !== '') {
        $errors['umum'] = 'Pesanan tidak dapat diproses.';
    }

    $qtyInput = $_POST['qty'] ?? [];
    $qtyInput = is_array($qtyInput) ? $qtyInput : [];
    $qty = [];
    $items = [];
    $total = 0;

    foreach ($produk as $p) {
        $id = (int) $p['id'];
        $raw = $qtyInput[(string) $id] ?? $qtyInput[$id] ?? '0';
        $teks = is_scalar($raw) ? trim((string) $raw) : '';
        $jumlah = 0;

        if ($teks !== '' && preg_match('/^-?\d+$/', $teks) !== 1) {
            $errors['items'] = 'Jumlah pesan per item minimal 1 dan maksimal 50.';
            $jumlah = 0;
        } elseif ($teks !== '') {
            $jumlah = (int) $teks;
        }

        if ($jumlah < 0 || $jumlah > 50) {
            $errors['items'] = 'Jumlah pesan per item minimal 1 dan maksimal 50.';
            $jumlah = max(0, min(50, $jumlah));
        }
        $qty[$id] = $jumlah;

        if ($jumlah > 0) {
            $harga = (int) $p['harga'];
            $subtotal = $harga * $jumlah;
            $items[] = [
                'produk_id' => $id,
                'nama_produk' => (string) $p['nama'],
                'harga_satuan' => $harga,
                'qty' => $jumlah,
                'subtotal' => $subtotal,
            ];
            $total += $subtotal;
        }
    }

    if ($items === [] && !isset($errors['items'])) {
        $errors['items'] = 'Pilih minimal satu menu untuk dipesan.';
    }

    $nama = input_string('nama_pembeli');
    if ($nama === '') {
        $errors['nama_pembeli'] = 'Nama wajib diisi.';
    } elseif (mb_strlen($nama) > 100) {
        $errors['nama_pembeli'] = 'Nama maksimal 100 karakter.';
    }

    $noHp = input_string('no_hp');
    if ($noHp === '') {
        $errors['no_hp'] = 'Nomor HP wajib diisi.';
    } elseif (!preg_match('/^[0-9]{9,15}$/', $noHp)) {
        $errors['no_hp'] = 'Nomor HP harus 9 sampai 15 digit angka.';
    }

    $metode = input_string('metode_pesan');
    if (!in_array($metode, ['ambil_ke_tempat', 'antar_ke_rumah'], true)) {
        $errors['metode_pesan'] = 'Pilih metode pesan terlebih dahulu.';
        $metode = 'ambil_ke_tempat';
    }

    $alamat = $metode === 'antar_ke_rumah' ? input_string('alamat') : '';
    if ($metode === 'antar_ke_rumah') {
        if ($alamat === '') {
            $errors['alamat'] = 'Alamat wajib diisi untuk antar ke rumah.';
        } elseif (mb_strlen($alamat) > 500) {
            $errors['alamat'] = 'Alamat maksimal 500 karakter.';
        }
    }

    $kodePromo = mb_strtoupper(trim(input_string('kode_promo')));
    $persenDiskon = 0;
    $diskon = 0;
    if ($kodePromo !== '') {
        if (preg_match('/^[A-Z0-9_-]{3,30}$/', $kodePromo) !== 1) {
            $errors['kode_promo'] = 'Format kode promo tidak valid.';
        } else {
            $promo = kode_promo_aktif($kodePromo);
            if ($promo === null) {
                $errors['kode_promo'] = 'Kode promo tidak ditemukan atau sudah tidak aktif.';
            } else {
                $persenDiskon = (int) $promo['persen'];
                $diskon = (int) round($total * $persenDiskon / 100);
            }
        }
    }
    $totalBayar = max(0, $total - $diskon);

    $old = [
        'qty' => $qty,
        'nama_pembeli' => $nama,
        'no_hp' => $noHp,
        'kode_promo' => $kodePromo,
        'metode_pesan' => $metode,
        'alamat' => $alamat,
    ];

    if ($errors !== []) {
        render_order_form($old, $errors, 422);
        return;
    }

    $pdo = db();
    $kode = '';
    $waktu = date('Y-m-d H:i:s');
    try {
        $pdo->beginTransaction();
        for ($coba = 0; $coba < 8; $coba++) {
            $kandidat = 'PSN-' . date('Ymd') . '-' . kode_acak(4);
            try {
                if (pesanan_punya_kolom_promo()) {
                    db_jalankan(
                        "INSERT INTO pesanan (kode_pesanan, nama_pembeli, no_hp, metode_pesan, alamat, catatan, kode_promo, diskon, total, status, sudah_dilihat, created_at)
                         VALUES (?, ?, ?, ?, ?, NULL, ?, ?, ?, 'baru', 0, ?)",
                        [$kandidat, $nama, $noHp, $metode, $alamat !== '' ? $alamat : null, $kodePromo !== '' ? $kodePromo : null, $diskon, $totalBayar, $waktu]
                    );
                } else {
                    db_jalankan(
                        "INSERT INTO pesanan (kode_pesanan, nama_pembeli, no_hp, metode_pesan, alamat, catatan, total, status, sudah_dilihat, created_at)
                         VALUES (?, ?, ?, ?, ?, NULL, ?, 'baru', 0, ?)",
                        [$kandidat, $nama, $noHp, $metode, $alamat !== '' ? $alamat : null, $totalBayar, $waktu]
                    );
                }
                $kode = $kandidat;
                break;
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    continue;
                }
                throw $e;
            }
        }
        if ($kode === '') {
            throw new RuntimeException('Kode pesanan unik tidak bisa dibuat.');
        }
        $pesananId = (int) $pdo->lastInsertId();
        foreach ($items as $item) {
            db_jalankan(
                'INSERT INTO pesanan_item (pesanan_id, produk_id, nama_produk, harga_satuan, qty, subtotal) VALUES (?, ?, ?, ?, ?, ?)',
                [$pesananId, $item['produk_id'], $item['nama_produk'], $item['harga_satuan'], $item['qty'], $item['subtotal']]
            );
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Gagal menyimpan pesanan: ' . $e->getMessage());
        $errors['umum'] = 'Pesanan belum berhasil disimpan. Silakan coba lagi.';
        render_order_form($old, $errors, 500);
        return;
    }

    $_SESSION['pesanan_terakhir'] = [
        'kode_pesanan' => $kode,
        'nama_pembeli' => $nama,
        'no_hp' => $noHp,
        'metode_pesan' => $metode,
        'alamat' => $alamat !== '' ? $alamat : null,
        'items' => $items,
        'subtotal' => $total,
        'kode_promo' => $kodePromo !== '' ? $kodePromo : null,
        'persen_diskon' => $persenDiskon,
        'diskon' => $diskon,
        'total' => $totalBayar,
        'created_at' => $waktu,
    ];

    redirect('/pesan/berhasil');
}

function page_order_success(): void
{
    $pesanan = $_SESSION['pesanan_terakhir'] ?? null;
    if (!is_array($pesanan)) {
        redirect('/pesan');
    }

    render('public/order-success', [
        'title' => 'Pesanan Diterima | ' . pengaturan('nama_usaha'),
        'metaDescription' => 'Pesanan Anda sudah diterima. Silakan bayar di kasir saat pengambilan atau pengantaran.',
        'robots' => 'noindex, nofollow',
        'active' => 'pesan',
        'pesanan' => $pesanan,
    ]);
}

function render_review_form(array $old, array $errors, int $status = 200): void
{
    $nama = pengaturan('nama_usaha');
    http_response_code($status);
    render('public/review', [
        'title' => 'Tulis Ulasan ' . $nama . ' | Ceritakan Pengalaman Anda',
        'metaDescription' => 'Bagikan pengalaman makan di ' . $nama . ': tulis ulasan jujur dan lampirkan foto atau video singkat maksimal 20 detik.',
        'robots' => $status === 200 ? 'index, follow' : 'noindex, nofollow',
        'active' => 'ulasan',
        'old' => $old,
        'errors' => $errors,
        'errorFields' => [
            'nama_pengulas' => 'nama_pengulas',
            'bintang' => 'bintang',
            'isi' => 'isi',
            'media' => 'foto',
        ],
    ]);
}

function page_review(): void
{
    render_review_form(['nama_pengulas' => '', 'bintang' => '', 'isi' => ''], []);
}

function review_submit(): void
{
    verify_csrf();

    $inginJson = str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json');
    $jawabJson = static function (array $data, int $status): never {
        http_response_code($status);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    };

    $errors = [];
    $nama = input_string('nama_pengulas');
    $isi = input_string('isi');
    $bintangTeks = input_string('bintang');
    $bintang = ctype_digit($bintangTeks) ? (int) $bintangTeks : 0;

    if (input_string('situs_web') !== '') {
        $errors['umum'] = 'Ulasan tidak dapat diproses.';
    }

    if ($nama === '') {
        $errors['nama_pengulas'] = 'Nama wajib diisi.';
    } elseif (mb_strlen($nama) > 100) {
        $errors['nama_pengulas'] = 'Nama maksimal 100 karakter.';
    }

    if ($bintang < 1 || $bintang > 5) {
        $errors['bintang'] = 'Pilih bintang dulu ya';
    }

    $panjang = mb_strlen($isi);
    if ($panjang < 10) {
        $errors['isi'] = 'Ulasan minimal 10 karakter.';
    } elseif ($panjang > 1000) {
        $errors['isi'] = 'Ulasan maksimal 1000 karakter.';
    }

    // Pembatas laju: maksimal 5 ulasan per 15 menit dari IP yang sama.
    $ip = substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
    $sekarang = time();
    $batasLaju = date('Y-m-d H:i:s', $sekarang - 15 * 60);
    $jumlahKirim = (int) db_nilai('SELECT COUNT(*) FROM ulasan_percobaan WHERE ip = ? AND created_at >= ?', [$ip, $batasLaju]);
    if ($jumlahKirim >= 5) {
        $errors['umum'] = 'Terlalu banyak ulasan yang dikirim dari perangkat ini. Coba lagi beberapa saat lagi.';
    }

    $fotos = daftar_file_unggahan('foto');
    $videos = daftar_file_unggahan('video');
    $maksFotoMb = max(1, env_int('UPLOAD_FOTO_MAX_MB', 5));
    $maksVideoMb = max(1, env_int('UPLOAD_VIDEO_MAX_MB', 50));
    $maksDetik = max(1, env_int('VIDEO_MAX_DETIK', 20));
    $videoDurasi = null;

    if (!isset($errors['umum'])) {
        if ($fotos !== [] && $videos !== []) {
            $errors['media'] = 'Pilih salah satu: maksimal 3 foto atau 1 video, tidak keduanya.';
        } elseif (count($fotos) > 3) {
            $namaLebih = array_map(static fn (array $f): string => basename((string) ($f['name'] ?? 'foto')), array_slice($fotos, 3));
            $errors['media'] = 'Foto lampiran maksimal 3 berkas. Berkas berlebih: ' . implode(', ', $namaLebih) . '.';
        } elseif (count($videos) > 1) {
            $namaLebih = array_map(static fn (array $f): string => basename((string) ($f['name'] ?? 'video')), array_slice($videos, 1));
            $errors['media'] = 'Video lampiran maksimal 1 berkas. Berkas berlebih: ' . implode(', ', $namaLebih) . '.';
        } else {
            foreach ($fotos as $foto) {
                $pesan = upload_periksa_media(
                    $foto,
                    ['image/jpeg', 'image/png', 'image/webp'],
                    ['jpg', 'jpeg', 'png', 'webp'],
                    $maksFotoMb,
                    'Format foto harus JPG, PNG, atau WEBP.',
                    'Ukuran foto maksimal ' . $maksFotoMb . ' MB.'
                );
                if ($pesan !== null) {
                    $errors['media'] = basename((string) ($foto['name'] ?? 'foto')) . ': ' . $pesan;
                    break;
                }
            }
            foreach ($videos as $video) {
                if (isset($errors['media'])) {
                    break;
                }
                $namaVideo = basename((string) ($video['name'] ?? 'video'));
                $pesan = upload_periksa_media(
                    $video,
                    ['video/mp4', 'video/quicktime'],
                    ['mp4', 'mov'],
                    $maksVideoMb,
                    'Format video harus MP4 atau MOV.',
                    'Ukuran video maksimal ' . $maksVideoMb . ' MB.'
                );
                if ($pesan !== null) {
                    $errors['media'] = $namaVideo . ': ' . $pesan;
                    break;
                }
                try {
                    // Null bila hosting tidak menyediakan ffprobe: durasi hanya
                    // diperiksa di browser, berkas tetap diterima apa adanya.
                    $videoDurasi = video_durasi_atau_null((string) $video['tmp_name']);
                } catch (UploadException $e) {
                    $errors['media'] = $namaVideo . ': ' . $e->getMessage();
                    break;
                }
                if ($videoDurasi !== null && $videoDurasi > $maksDetik) {
                    $errors['media'] = $namaVideo . ': Durasi video maksimal ' . $maksDetik . ' detik.';
                    break;
                }
            }
        }
    }

    $old = ['nama_pengulas' => $nama, 'bintang' => $bintangTeks, 'isi' => $isi];
    if ($errors !== []) {
        if ($inginJson) {
            $jawabJson(['ok' => false, 'errors' => $errors, 'message' => (string) reset($errors)], 422);
        }
        render_review_form($old, $errors, 422);
        return;
    }

    $tersimpan = [];
    $mediaRows = [];
    $namaBerkasProses = '';
    try {
        foreach ($fotos as $foto) {
            $namaBerkasProses = basename((string) ($foto['name'] ?? 'foto'));
            $hasil = upload_kompres_foto((string) $foto['tmp_name'], 'ulasan');
            $tersimpan[] = $hasil['file'];
            $mediaRows[] = [
                'jenis' => 'foto',
                'path' => $hasil['path'],
                'asli_kb' => $hasil['asli_kb'],
                'kompres_kb' => $hasil['kompres_kb'],
                'durasi' => null,
            ];
        }
        if ($videos !== []) {
            $namaBerkasProses = basename((string) ($videos[0]['name'] ?? 'video'));
            $hasil = upload_kompres_video((string) $videos[0]['tmp_name'], 'ulasan', (float) $videoDurasi);
            $tersimpan[] = $hasil['file'];
            $mediaRows[] = [
                'jenis' => 'video',
                'path' => $hasil['path'],
                'asli_kb' => $hasil['asli_kb'],
                'kompres_kb' => $hasil['kompres_kb'],
                'durasi' => $hasil['durasi_detik'],
            ];
        }
    } catch (UploadException $e) {
        foreach ($tersimpan as $file) {
            @unlink($file);
        }
        $pesanMedia = $e->getMessage();
        $errors['media'] = $namaBerkasProses !== '' ? $namaBerkasProses . ': ' . $pesanMedia : $pesanMedia;
        if ($inginJson) {
            $jawabJson(['ok' => false, 'errors' => $errors, 'message' => $errors['media']], 422);
        }
        render_review_form($old, $errors, 422);
        return;
    }

    $pdo = db();
    $waktu = date('Y-m-d H:i:s', $sekarang);
    try {
        $pdo->beginTransaction();
        db_jalankan('INSERT INTO ulasan (nama_pengulas, bintang, isi, created_at) VALUES (?, ?, ?, ?)', [$nama, $bintang, $isi, $waktu]);
        $ulasanId = (int) $pdo->lastInsertId();
        foreach ($mediaRows as $media) {
            db_jalankan(
                'INSERT INTO ulasan_media (ulasan_id, jenis, path, ukuran_asli_kb, ukuran_kompres_kb, durasi_detik) VALUES (?, ?, ?, ?, ?, ?)',
                [$ulasanId, $media['jenis'], $media['path'], $media['asli_kb'], $media['kompres_kb'], $media['durasi']]
            );
        }
        db_jalankan('INSERT INTO ulasan_percobaan (ip, created_at) VALUES (?, ?)', [$ip, $waktu]);
        db_jalankan('DELETE FROM ulasan_percobaan WHERE created_at < ?', [date('Y-m-d H:i:s', $sekarang - 86400)]);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        foreach ($tersimpan as $file) {
            @unlink($file);
        }
        error_log('Gagal menyimpan ulasan: ' . $e->getMessage());
        $errors['umum'] = 'Ulasan belum berhasil disimpan. Silakan coba lagi.';
        if ($inginJson) {
            $jawabJson(['ok' => false, 'errors' => $errors, 'message' => $errors['umum']], 500);
        }
        render_review_form($old, $errors, 500);
        return;
    }

    flash('success', 'Terima kasih. Ulasan Anda sudah tersimpan.');
    if ($inginJson) {
        $jawabJson(['ok' => true, 'redirect' => url('/ulasan')], 200);
    }
    redirect('/ulasan');
}

function page_not_found(): void
{
    http_response_code(404);
    render('public/message', [
        'title' => 'Halaman tidak ditemukan | ' . pengaturan('nama_usaha'),
        'metaDescription' => 'Halaman yang Anda cari tidak ditemukan.',
        'robots' => 'noindex, nofollow',
        'active' => '',
        'kode' => '404',
        'judul' => 'Halaman tidak ditemukan',
        'pesan' => 'Tautan yang Anda buka mungkin sudah berubah. Silakan kembali ke beranda untuk melihat menu kami.',
        'tombolTeks' => 'Kembali ke Beranda',
        'tombolUrl' => '/',
    ]);
}
