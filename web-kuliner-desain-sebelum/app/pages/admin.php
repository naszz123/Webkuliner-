<?php
declare(strict_types=1);

function admin_pesanan_terbaru(int $batas = 0): array
{
    $sql = 'SELECT * FROM pesanan ORDER BY created_at DESC, id DESC';
    if ($batas > 0) {
        $sql .= ' LIMIT ' . $batas;
    }
    return db_semua($sql);
}

function admin_filter_pesanan_tersedia(): array
{
    return db_semua(
        'SELECT p.* FROM pesanan p LEFT JOIN transaksi t ON t.pesanan_id = p.id
         WHERE t.id IS NULL ORDER BY p.created_at DESC, p.id DESC'
    );
}

// ---------- Login ----------

function admin_login_form(): void
{
    if (is_admin()) {
        redirect('/admin');
    }
    render('admin/login', [
        'title' => 'Login Admin | Kuliner',
        'robots' => 'noindex, nofollow',
        'errors' => [],
        'old' => ['email' => ''],
        'ikonUrl' => pengaturan_ikon_url(),
        'ikonTipe' => pengaturan_ikon_tipe(),
    ], 'auth');
}

function admin_login_submit(): void
{
    if (is_admin()) {
        redirect('/admin');
    }
    verify_csrf();

    $email = input_string('email');
    $emailNormal = strtolower($email);
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $ip = substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
    $sekarang = time();

    // Bersihkan catatan lama agar tabel tidak menumpuk.
    db_jalankan('DELETE FROM login_percobaan WHERE created_at < ?', [date('Y-m-d H:i:s', $sekarang - 86400)]);

    // Batas 5 percobaan gagal per 15 menit untuk email atau IP yang sama.
    $batas = date('Y-m-d H:i:s', $sekarang - 15 * 60);
    $jumlahGagal = (int) db_nilai(
        'SELECT COUNT(*) FROM login_percobaan WHERE (email = ? OR ip = ?) AND created_at >= ?',
        [$emailNormal, $ip, $batas]
    );
    if ($jumlahGagal >= 5) {
        http_response_code(429);
        render('admin/login', [
            'title' => 'Login Admin | Kuliner',
            'robots' => 'noindex, nofollow',
            'errors' => ['umum' => 'Terlalu banyak percobaan login. Coba lagi dalam 15 menit.'],
            'old' => ['email' => $email],
            'ikonUrl' => pengaturan_ikon_url(),
            'ikonTipe' => pengaturan_ikon_tipe(),
        ], 'auth');
        return;
    }

    $admin = $emailNormal === '' ? null : db_satu('SELECT id, email, password_hash FROM admin WHERE email = ? LIMIT 1', [$emailNormal]);
    // Hash bcrypt pengganti agar waktu verifikasi tetap mirip saat email tidak terdaftar.
    $hash = $admin['password_hash'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
    $passwordCocok = $password !== '' && password_verify($password, (string) $hash);

    if ($email === '' || $password === '' || $admin === null || !$passwordCocok) {
        db_jalankan(
            'INSERT INTO login_percobaan (email, ip, created_at) VALUES (?, ?, ?)',
            [$emailNormal, $ip, date('Y-m-d H:i:s', $sekarang)]
        );
        http_response_code(422);
        render('admin/login', [
            'title' => 'Login Admin | Kuliner',
            'robots' => 'noindex, nofollow',
            'errors' => ['umum' => 'Email atau password salah'],
            'old' => ['email' => $email],
            'ikonUrl' => pengaturan_ikon_url(),
            'ikonTipe' => pengaturan_ikon_tipe(),
        ], 'auth');
        return;
    }

    db_jalankan('DELETE FROM login_percobaan WHERE email = ? OR ip = ?', [$emailNormal, $ip]);
    session_regenerate_id(true);
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    $_SESSION['admin'] = ['id' => (int) $admin['id'], 'email' => (string) $admin['email']];
    unset($_SESSION['pesanan_terakhir']);
    redirect('/admin');
}

function admin_logout(): void
{
    verify_csrf();
    unset($_SESSION['admin']);
    session_regenerate_id(true);
    flash('success', 'Anda sudah keluar dari akun admin.');
    redirect('/admin/login');
}

// ---------- Dashboard ----------

function admin_dashboard(): void
{
    require_admin();

    $notifikasi = db_semua('SELECT * FROM pesanan WHERE sudah_dilihat = 0 ORDER BY created_at DESC, id DESC');
    $pesananTerbaru = admin_pesanan_terbaru(4);
    $jumlahUlasan = (int) db_nilai('SELECT COUNT(*) FROM ulasan');

    $hariIni = date('Y-m-d');
    $awalHariIni = $hariIni . ' 00:00:00';
    $awalBesok = date('Y-m-d 00:00:00', strtotime('+1 day', strtotime($hariIni)));
    $totalHariIni = (int) db_nilai(
        'SELECT COALESCE(SUM(total), 0) FROM transaksi WHERE created_at >= ? AND created_at < ?',
        [$awalHariIni, $awalBesok]
    );

    $awalMinggu = strtotime('today');
    $perHari = [];
    for ($i = 6; $i >= 0; $i--) {
        $perHari[date('Y-m-d', strtotime("-{$i} days", $awalMinggu))] = 0;
    }
    $awalGrafik = date('Y-m-d 00:00:00', strtotime('-6 days', $awalMinggu));
    $rekap = db_semua(
        'SELECT DATE(created_at) AS tanggal, SUM(total) AS total FROM transaksi WHERE created_at >= ? GROUP BY DATE(created_at)',
        [$awalGrafik]
    );
    foreach ($rekap as $baris) {
        $tanggalTransaksi = (string) $baris['tanggal'];
        if (array_key_exists($tanggalTransaksi, $perHari)) {
            $perHari[$tanggalTransaksi] += (int) $baris['total'];
        }
    }

    $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
    $namaHariPanjang = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $grafik = [];
    foreach ($perHari as $tanggal => $total) {
        $ts = strtotime($tanggal);
        $grafik[] = [
            'hari' => $namaHari[(int) date('w', $ts)],
            'tanggal_pendek' => date('j', $ts) . ' ' . $namaBulan[(int) date('n', $ts)],
            'tanggal_angka' => date('j', $ts),
            'label' => $namaHariPanjang[(int) date('w', $ts)] . ', ' . tanggal($tanggal, false),
            'total' => $total,
            'hari_ini' => $tanggal === $hariIni,
        ];
    }

    $nilaiTertinggi = 0;
    foreach ($grafik as $g) {
        $nilaiTertinggi = max($nilaiTertinggi, $g['total']);
    }
    $langkah = 50000;
    foreach ([25000, 50000, 100000, 200000, 250000, 500000, 1000000, 2000000, 5000000] as $kandidat) {
        if ($nilaiTertinggi <= $kandidat * 4) {
            $langkah = $kandidat;
            break;
        }
    }
    $puncak = max($langkah, (int) (ceil($nilaiTertinggi / $langkah) * $langkah));
    $garisGrafik = [];
    for ($nilai = 0; $nilai <= $puncak; $nilai += $langkah) {
        if ($nilai >= 1000000) {
            $teksGaris = rtrim(rtrim(number_format($nilai / 1000000, 1, ',', '.'), '0'), ',') . ' jt';
        } elseif ($nilai >= 1000) {
            $teksGaris = number_format($nilai / 1000, 0, ',', '.') . ' rb';
        } else {
            $teksGaris = (string) $nilai;
        }
        $garisGrafik[] = ['label' => $teksGaris, 'posisi' => 100 - ($nilai / $puncak) * 100];
    }

    $jumlahTitik = count($grafik);
    foreach ($grafik as $i => $g) {
        $x = $jumlahTitik > 1 ? 5 + ($i / ($jumlahTitik - 1)) * 90 : 50;
        $y = 100 - ($g['total'] / $puncak) * 100;
        $kelasTip = $y < 34 ? ' chart__tip--bawah' : '';
        if ($x <= 20) {
            $kelasTip .= ' chart__tip--kiri';
        } elseif ($x >= 80) {
            $kelasTip .= ' chart__tip--kanan';
        }
        $grafik[$i]['x'] = $x;
        $grafik[$i]['y'] = $y;
        $grafik[$i]['kelas_tip'] = $kelasTip;
    }

    render('admin/dashboard', [
        'title' => 'Dashboard Admin | Kuliner',
        'robots' => 'noindex, nofollow',
        'activeAdmin' => 'dashboard',
        'newOrdersCount' => count($notifikasi),
        'notifikasi' => $notifikasi,
        'pesananTerbaru' => $pesananTerbaru,
        'jumlahUlasan' => $jumlahUlasan,
        'totalHariIni' => $totalHariIni,
        'tanggalHariIni' => tanggal_panjang_hari_ini(),
        'grafik' => $grafik,
        'garisGrafik' => $garisGrafik,
        'totalGrafik' => array_sum($perHari),
    ], 'admin');
}

// ---------- Produk ----------

function admin_render_product_form(string $mode, ?array $produk, array $old, array $errors, int $status = 200): void
{
    http_response_code($status);
    render('admin/product-form', [
        'title' => ($mode === 'edit' ? 'Edit Produk' : 'Tambah Produk') . ' | Admin Kuliner',
        'robots' => 'noindex, nofollow',
        'activeAdmin' => 'produk',
        'newOrdersCount' => admin_notif_count(),
        'mode' => $mode,
        'produk' => $produk,
        'old' => $old,
        'errors' => $errors,
        'errorFields' => [
            'nama' => 'nama',
            'deskripsi' => 'deskripsi',
            'kategori' => 'kategori',
            'harga' => 'harga',
            'foto' => 'foto',
        ],
    ], 'admin');
}

function admin_products(): void
{
    require_admin();
    render('admin/products', [
        'title' => 'Daftar Produk | Admin Kuliner',
        'robots' => 'noindex, nofollow',
        'activeAdmin' => 'produk',
        'newOrdersCount' => admin_notif_count(),
        'produk' => produk_semua(),
    ], 'admin');
}

function admin_product_create(): void
{
    require_admin();
    admin_render_product_form('tambah', null, ['nama' => '', 'deskripsi' => '', 'kategori' => 'makanan', 'harga' => ''], []);
}

function validasi_form_produk(bool $fotoWajib, ?array $foto): array
{
    $errors = [];
    $nama = input_string('nama');
    $deskripsi = input_string('deskripsi');
    $hargaRaw = input_string('harga');
    $kategoriRaw = input_string('kategori');
    $kategori = 'makanan';
    if ($kategoriRaw !== '') {
        if ($kategoriRaw === 'makanan' || $kategoriRaw === 'minuman') {
            $kategori = $kategoriRaw;
        } else {
            $errors['kategori'] = 'Pilih kategori Makanan atau Minuman.';
        }
    }

    if ($nama === '') {
        $errors['nama'] = 'Nama produk wajib diisi.';
    } elseif (mb_strlen($nama) > 120) {
        $errors['nama'] = 'Nama produk maksimal 120 karakter.';
    }

    if ($deskripsi === '') {
        $errors['deskripsi'] = 'Deskripsi produk wajib diisi.';
    } elseif (mb_strlen($deskripsi) > 1000) {
        $errors['deskripsi'] = 'Deskripsi produk maksimal 1000 karakter.';
    }

    $harga = 0;
    if ($hargaRaw === '' || !ctype_digit($hargaRaw)) {
        $errors['harga'] = 'Harga wajib diisi dalam angka rupiah.';
    } else {
        $harga = (int) $hargaRaw;
        if ($harga < 1000) {
            $errors['harga'] = 'Harga minimal Rp1.000.';
        } elseif ($harga > 4000000000) {
            $errors['harga'] = 'Harga maksimal Rp4.000.000.000.';
        }
    }

    $maksFotoMb = max(1, env_int('UPLOAD_FOTO_MAX_MB', 5));
    $adaFoto = $foto !== null && (($foto['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE);
    if (!$adaFoto && $fotoWajib) {
        $errors['foto'] = 'Foto produk wajib diunggah.';
    } elseif ($adaFoto) {
        $pesan = upload_periksa_media(
            $foto,
            ['image/jpeg', 'image/png', 'image/webp'],
            ['jpg', 'jpeg', 'png', 'webp'],
            $maksFotoMb,
            'Format foto harus JPG, PNG, atau WEBP.',
            'Ukuran foto maksimal ' . $maksFotoMb . ' MB.'
        );
        if ($pesan !== null) {
            $errors['foto'] = $pesan;
        }
    }

    return [
        ['nama' => $nama, 'deskripsi' => $deskripsi, 'kategori' => $kategori, 'harga' => $harga],
        $errors,
    ];
}

function admin_product_store(): void
{
    require_admin();
    verify_csrf();

    $foto = $_FILES['foto'] ?? null;
    $foto = is_array($foto) ? $foto : null;
    [$data, $errors] = validasi_form_produk(true, $foto);
    $old = ['nama' => input_string('nama'), 'deskripsi' => input_string('deskripsi'), 'kategori' => input_string('kategori') ?: 'makanan', 'harga' => input_string('harga')];

    if ($errors !== []) {
        admin_render_product_form('tambah', null, $old, $errors, 422);
        return;
    }

    try {
        $hasil = upload_kompres_foto((string) $foto['tmp_name'], 'produk');
    } catch (UploadException $e) {
        $errors['foto'] = $e->getMessage();
        admin_render_product_form('tambah', null, $old, $errors, 422);
        return;
    }

    try {
        if (produk_punya_kolom_kategori()) {
            db_jalankan(
                'INSERT INTO produk (nama, deskripsi, kategori, harga, foto, ukuran_foto_asli_kb, ukuran_foto_kompres_kb, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [$data['nama'], $data['deskripsi'], $data['kategori'], $data['harga'], $hasil['path'], $hasil['asli_kb'], $hasil['kompres_kb'], date('Y-m-d H:i:s'), date('Y-m-d H:i:s')]
            );
        } else {
            db_jalankan(
                'INSERT INTO produk (nama, deskripsi, harga, foto, ukuran_foto_asli_kb, ukuran_foto_kompres_kb, created_at, updated_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
                [$data['nama'], $data['deskripsi'], $data['harga'], $hasil['path'], $hasil['asli_kb'], $hasil['kompres_kb'], date('Y-m-d H:i:s'), date('Y-m-d H:i:s')]
            );
        }
    } catch (Throwable $e) {
        upload_hapus($hasil['path']);
        error_log('Gagal menyimpan produk: ' . $e->getMessage());
        $errors['umum'] = 'Produk belum berhasil disimpan. Silakan coba lagi.';
        admin_render_product_form('tambah', null, $old, $errors, 500);
        return;
    }

    flash('success', 'Produk berhasil ditambahkan.');
    redirect('/admin/produk');
}

function admin_product_edit(string $id): void
{
    require_admin();
    $produk = produk_cari((int) $id);
    if ($produk === null) {
        page_not_found();
        return;
    }
    admin_render_product_form('edit', $produk, [
        'nama' => (string) $produk['nama'],
        'deskripsi' => (string) $produk['deskripsi'],
        'kategori' => (string) ($produk['kategori'] ?? produk_kategori_dari_teks((string) $produk['nama'], (string) $produk['deskripsi'])),
        'harga' => (string) $produk['harga'],
    ], []);
}

function admin_product_update(string $id): void
{
    require_admin();
    verify_csrf();
    $produk = produk_cari((int) $id);
    if ($produk === null) {
        page_not_found();
        return;
    }

    $foto = $_FILES['foto'] ?? null;
    $foto = is_array($foto) ? $foto : null;
    [$data, $errors] = validasi_form_produk(false, $foto);
    $old = ['nama' => input_string('nama'), 'deskripsi' => input_string('deskripsi'), 'kategori' => input_string('kategori') ?: 'makanan', 'harga' => input_string('harga')];

    if ($errors !== []) {
        admin_render_product_form('edit', $produk, $old, $errors, 422);
        return;
    }

    $adaFotoBaru = $foto !== null && (($foto['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE);
    $hasil = null;
    if ($adaFotoBaru) {
        try {
            $hasil = upload_kompres_foto((string) $foto['tmp_name'], 'produk');
        } catch (UploadException $e) {
            $errors['foto'] = $e->getMessage();
            admin_render_product_form('edit', $produk, $old, $errors, 422);
            return;
        }
    }

    try {
        $adaKategori = produk_punya_kolom_kategori();
        if ($hasil !== null && $adaKategori) {
            db_jalankan(
                'UPDATE produk SET nama = ?, deskripsi = ?, kategori = ?, harga = ?, foto = ?, ukuran_foto_asli_kb = ?, ukuran_foto_kompres_kb = ? WHERE id = ?',
                [$data['nama'], $data['deskripsi'], $data['kategori'], $data['harga'], $hasil['path'], $hasil['asli_kb'], $hasil['kompres_kb'], (int) $produk['id']]
            );
        } elseif ($hasil !== null) {
            db_jalankan(
                'UPDATE produk SET nama = ?, deskripsi = ?, harga = ?, foto = ?, ukuran_foto_asli_kb = ?, ukuran_foto_kompres_kb = ? WHERE id = ?',
                [$data['nama'], $data['deskripsi'], $data['harga'], $hasil['path'], $hasil['asli_kb'], $hasil['kompres_kb'], (int) $produk['id']]
            );
        } elseif ($adaKategori) {
            db_jalankan(
                'UPDATE produk SET nama = ?, deskripsi = ?, kategori = ?, harga = ? WHERE id = ?',
                [$data['nama'], $data['deskripsi'], $data['kategori'], $data['harga'], (int) $produk['id']]
            );
        } else {
            db_jalankan(
                'UPDATE produk SET nama = ?, deskripsi = ?, harga = ? WHERE id = ?',
                [$data['nama'], $data['deskripsi'], $data['harga'], (int) $produk['id']]
            );
        }
    } catch (Throwable $e) {
        if ($hasil !== null) {
            upload_hapus($hasil['path']);
        }
        error_log('Gagal memperbarui produk: ' . $e->getMessage());
        $errors['umum'] = 'Perubahan produk belum berhasil disimpan. Silakan coba lagi.';
        admin_render_product_form('edit', $produk, $old, $errors, 500);
        return;
    }

    if ($hasil !== null && (string) $produk['foto'] !== $hasil['path']) {
        upload_hapus((string) $produk['foto']);
    }
    flash('success', 'Perubahan produk berhasil disimpan.');
    redirect('/admin/produk');
}

function admin_product_delete(string $id): void
{
    require_admin();
    verify_csrf();
    $produk = produk_cari((int) $id);
    if ($produk === null) {
        page_not_found();
        return;
    }
    try {
        db_jalankan('DELETE FROM produk WHERE id = ?', [(int) $produk['id']]);
    } catch (Throwable $e) {
        error_log('Gagal menghapus produk: ' . $e->getMessage());
        flash('error', 'Produk belum berhasil dihapus. Silakan coba lagi.');
        redirect('/admin/produk');
    }
    upload_hapus((string) $produk['foto']);
    flash('success', 'Produk berhasil dihapus.');
    redirect('/admin/produk');
}

// ---------- Pesanan ----------

function admin_orders(): void
{
    require_admin();
    render('admin/orders', [
        'title' => 'Notifikasi Pesanan | Admin Kuliner',
        'robots' => 'noindex, nofollow',
        'activeAdmin' => 'pesanan',
        'newOrdersCount' => admin_notif_count(),
        'pesanan' => admin_pesanan_terbaru(),
    ], 'admin');
}

function admin_order_detail(string $id): void
{
    require_admin();
    $pesanan = pesanan_cari((int) $id);
    if ($pesanan === null) {
        page_not_found();
        return;
    }
    if ((int) $pesanan['sudah_dilihat'] === 0) {
        db_jalankan('UPDATE pesanan SET sudah_dilihat = 1 WHERE id = ? AND sudah_dilihat = 0', [(int) $pesanan['id']]);
        $pesanan['sudah_dilihat'] = 1;
    }
    $pesanan['items'] = pesanan_item((int) $pesanan['id']);

    render('admin/order-detail', [
        'title' => 'Detail Pesanan ' . $pesanan['kode_pesanan'] . ' | Admin Kuliner',
        'robots' => 'noindex, nofollow',
        'activeAdmin' => 'pesanan',
        'newOrdersCount' => admin_notif_count(),
        'pesanan' => $pesanan,
    ], 'admin');
}

function admin_order_status(string $id): void
{
    require_admin();
    verify_csrf();
    $pesanan = pesanan_cari((int) $id);
    if ($pesanan === null) {
        page_not_found();
        return;
    }

    $asal = (string) $pesanan['status'];
    $tujuan = input_string('status');
    $boleh = ($tujuan === 'diproses' && $asal === 'baru')
        || ($tujuan === 'selesai' && in_array($asal, ['baru', 'diproses'], true));

    if (!$boleh) {
        flash('info', 'Status pesanan tidak dapat diubah ke arah sebelumnya.');
    } else {
        $berubah = db_jalankan('UPDATE pesanan SET status = ? WHERE id = ? AND status = ?', [$tujuan, (int) $pesanan['id'], $asal]);
        if ($berubah > 0) {
            flash('success', 'Status pesanan diperbarui menjadi ' . label_status_pesanan($tujuan) . '.');
        } else {
            flash('info', 'Status pesanan sudah berubah. Muat ulang halaman untuk melihat status terbaru.');
        }
    }
    redirect('/admin/pesanan/' . (int) $pesanan['id']);
}

// ---------- Ulasan ----------

function admin_reviews(): void
{
    require_admin();
    $ulasan = db_semua('SELECT * FROM ulasan ORDER BY created_at DESC, id DESC');
    if ($ulasan !== []) {
        $ids = array_map(static fn(array $u): int => (int) $u['id'], $ulasan);
        $tanda = implode(',', array_fill(0, count($ids), '?'));
        $media = db_semua(
            'SELECT ulasan_id, jenis, path, ukuran_asli_kb, ukuran_kompres_kb, durasi_detik FROM ulasan_media WHERE ulasan_id IN (' . $tanda . ') ORDER BY id ASC',
            $ids
        );
        $perUlasan = [];
        foreach ($media as $m) {
            $perUlasan[(int) $m['ulasan_id']][] = $m;
        }
        foreach ($ulasan as $i => $u) {
            $ulasan[$i]['media'] = $perUlasan[(int) $u['id']] ?? [];
        }
    }
    render('admin/reviews', [
        'title' => 'Daftar Ulasan | Admin Kuliner',
        'robots' => 'noindex, nofollow',
        'activeAdmin' => 'ulasan',
        'newOrdersCount' => admin_notif_count(),
        'ulasan' => $ulasan,
    ], 'admin');
}

// ---------- Transaksi ----------

function admin_transactions(): void
{
    require_admin();
    $transaksi = db_semua(
        'SELECT t.*, p.kode_pesanan FROM transaksi t LEFT JOIN pesanan p ON p.id = t.pesanan_id
         ORDER BY t.created_at DESC, t.id DESC'
    );
    render('admin/transactions', [
        'title' => 'Daftar Transaksi | Admin Kuliner',
        'robots' => 'noindex, nofollow',
        'activeAdmin' => 'transaksi',
        'newOrdersCount' => admin_notif_count(),
        'transaksi' => $transaksi,
    ], 'admin');
}

function admin_render_transaction_form(array $old, array $errors, int $status = 200): void
{
    http_response_code($status);
    render('admin/transaction-form', [
        'title' => 'Catat Transaksi | Admin Kuliner',
        'robots' => 'noindex, nofollow',
        'activeAdmin' => 'transaksi',
        'newOrdersCount' => admin_notif_count(),
        'pesananTersedia' => admin_filter_pesanan_tersedia(),
        'old' => $old,
        'errors' => $errors,
        'errorFields' => [
            'pesanan_id' => 'pesanan_id',
            'total' => 'total',
        ],
    ], 'admin');
}

function admin_transaction_create(): void
{
    require_admin();
    admin_render_transaction_form(
        ['mode' => 'pesanan', 'pesanan_id' => '', 'total' => '', 'metode_bayar' => 'tunai'],
        []
    );
}

function admin_transaction_store(): void
{
    require_admin();
    verify_csrf();

    $mode = input_string('mode');
    $metode = input_string('metode_bayar');
    $errors = [];
    $old = [
        'mode' => in_array($mode, ['pesanan', 'langsung'], true) ? $mode : 'pesanan',
        'pesanan_id' => input_string('pesanan_id'),
        'total' => input_string('total'),
        'metode_bayar' => $metode,
    ];

    if (!in_array($metode, ['tunai', 'debit', 'qris'], true)) {
        $errors['metode_bayar'] = 'Pilih metode bayar: tunai, debit, atau QRIS.';
    }

    $pesanan = null;
    $total = 0;
    if (!in_array($mode, ['pesanan', 'langsung'], true)) {
        $errors['mode'] = 'Pilih sumber transaksi.';
    } elseif ($mode === 'pesanan') {
        $pesanan = ctype_digit($old['pesanan_id']) ? pesanan_cari((int) $old['pesanan_id']) : null;
        if ($pesanan === null) {
            $errors['pesanan_id'] = 'Pilih pesanan website yang akan dicatat.';
        } elseif (db_satu('SELECT id FROM transaksi WHERE pesanan_id = ?', [(int) $pesanan['id']]) !== null) {
            $errors['pesanan_id'] = 'Pesanan ini sudah dicatat transaksinya.';
        } else {
            $total = (int) $pesanan['total'];
        }
    } else {
        if ($old['total'] === '' || !ctype_digit($old['total'])) {
            $errors['total'] = 'Total transaksi wajib diisi dalam angka rupiah.';
        } elseif ((int) $old['total'] < 1000) {
            $errors['total'] = 'Total transaksi minimal Rp1.000.';
        } elseif ((int) $old['total'] > 4000000000) {
            $errors['total'] = 'Total transaksi maksimal Rp4.000.000.000.';
        } else {
            $total = (int) $old['total'];
        }
    }

    if ($errors !== []) {
        admin_render_transaction_form($old, $errors, 422);
        return;
    }

    $pdo = db();
    try {
        $pdo->beginTransaction();
        $kode = '';
        for ($coba = 0; $coba < 8; $coba++) {
            $kandidat = 'TRX-' . date('Ymd') . '-' . kode_acak(4);
            try {
                db_jalankan(
                    'INSERT INTO transaksi (kode_transaksi, pesanan_id, total, metode_bayar, catatan, created_at) VALUES (?, ?, ?, ?, NULL, ?)',
                    [$kandidat, $pesanan !== null ? (int) $pesanan['id'] : null, $total, $metode, date('Y-m-d H:i:s')]
                );
                $kode = $kandidat;
                break;
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                if ($pesanan !== null && db_satu('SELECT id FROM transaksi WHERE pesanan_id = ? FOR UPDATE', [(int) $pesanan['id']]) !== null) {
                    throw new RuntimeException('duplikat_pesanan');
                }
                // Kode transaksi bentrok, coba kode acak lain.
            }
        }
        if ($kode === '') {
            throw new RuntimeException('Kode transaksi unik tidak bisa dibuat.');
        }
        if ($pesanan !== null) {
            db_jalankan("UPDATE pesanan SET status = 'selesai' WHERE id = ?", [(int) $pesanan['id']]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($e->getMessage() === 'duplikat_pesanan') {
            $errors['pesanan_id'] = 'Pesanan ini sudah dicatat transaksinya.';
            admin_render_transaction_form($old, $errors, 422);
            return;
        }
        error_log('Gagal menyimpan transaksi: ' . $e->getMessage());
        $errors['umum'] = 'Transaksi belum berhasil disimpan. Silakan coba lagi.';
        admin_render_transaction_form($old, $errors, 500);
        return;
    }

    flash('success', 'Transaksi berhasil disimpan.');
    redirect('/admin/transaksi');
}

// ---------- Kode Promo ----------

function admin_render_promos(array $old, array $errors, int $status = 200): void
{
    http_response_code($status);
    render('admin/promos', [
        'title' => 'Kode Promo | Admin Kuliner',
        'robots' => 'noindex, nofollow',
        'activeAdmin' => 'kodepromo',
        'newOrdersCount' => admin_notif_count(),
        'promos' => kode_promo_semua(),
        'tabelAda' => kode_promo_tabel_ada(),
        'old' => $old,
        'errors' => $errors,
        'errorFields' => [
            'kode' => 'kode',
            'persen' => 'persen',
        ],
    ], 'admin');
}

function admin_promos(): void
{
    require_admin();
    admin_render_promos(['kode' => '', 'persen' => '', 'aktif' => '1'], []);
}

function admin_promo_store(): void
{
    require_admin();
    verify_csrf();

    if (!kode_promo_tabel_ada()) {
        flash('error', 'Tabel kode promo belum ada. Jalankan pembaruan skema database terlebih dahulu.');
        redirect('/admin/kode-promo');
    }

    $kode = mb_strtoupper(trim(input_string('kode')));
    $persenRaw = input_string('persen');
    $aktif = isset($_POST['aktif']) ? '1' : '0';
    $old = ['kode' => $kode, 'persen' => $persenRaw, 'aktif' => $aktif];
    $errors = [];

    if ($kode === '') {
        $errors['kode'] = 'Kode promo wajib diisi.';
    } elseif (preg_match('/^[A-Z0-9_-]{3,30}$/', $kode) !== 1) {
        $errors['kode'] = 'Kode promo 3 sampai 30 karakter: huruf, angka, tanda hubung, atau garis bawah.';
    } elseif ((int) db_nilai('SELECT COUNT(*) FROM kode_promo WHERE kode = ?', [$kode]) > 0) {
        $errors['kode'] = 'Kode promo sudah digunakan.';
    }

    $persen = 0;
    if ($persenRaw === '' || !ctype_digit($persenRaw)) {
        $errors['persen'] = 'Diskon wajib diisi berupa angka persen.';
    } else {
        $persen = (int) $persenRaw;
        if ($persen < 1 || $persen > 100) {
            $errors['persen'] = 'Diskon harus antara 1 sampai 100 persen.';
        }
    }

    if ($errors !== []) {
        admin_render_promos($old, $errors, 422);
        return;
    }

    try {
        db_jalankan(
            'INSERT INTO kode_promo (kode, persen, aktif, created_at, updated_at) VALUES (?, ?, ?, ?, ?)',
            [$kode, $persen, (int) $aktif, date('Y-m-d H:i:s'), date('Y-m-d H:i:s')]
        );
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            $errors['kode'] = 'Kode promo sudah digunakan.';
            admin_render_promos($old, $errors, 422);
            return;
        }
        error_log('Gagal menyimpan kode promo: ' . $e->getMessage());
        flash('error', 'Kode promo belum berhasil disimpan. Silakan coba lagi.');
        redirect('/admin/kode-promo');
    }

    flash('success', 'Kode promo ' . $kode . ' berhasil dibuat.');
    redirect('/admin/kode-promo');
}

function admin_promo_status(string $id): void
{
    require_admin();
    verify_csrf();

    $aktifRaw = input_string('aktif');
    if (!kode_promo_tabel_ada() || ($aktifRaw !== '0' && $aktifRaw !== '1')) {
        flash('error', 'Perubahan status kode promo tidak valid.');
        redirect('/admin/kode-promo');
    }

    db_jalankan('UPDATE kode_promo SET aktif = ? WHERE id = ?', [(int) $aktifRaw, (int) $id]);
    flash('success', $aktifRaw === '1' ? 'Kode promo diaktifkan.' : 'Kode promo dinonaktifkan.');
    redirect('/admin/kode-promo');
}

// ---------- Pengaturan ----------

function validasi_pengaturan(array $post, array $admin, array $files = []): array
{
    $old = [
        'nama_usaha' => trim((string) ($post['nama_usaha'] ?? '')),
        'tagline' => trim((string) ($post['tagline'] ?? '')),
        'email_usaha' => trim((string) ($post['email_usaha'] ?? '')),
        'telepon' => trim((string) ($post['telepon'] ?? '')),
        'alamat' => trim((string) ($post['alamat'] ?? '')),
        'maps_embed' => trim((string) ($post['maps_embed'] ?? '')),
        'instagram' => trim((string) ($post['instagram'] ?? '')),
        'facebook' => trim((string) ($post['facebook'] ?? '')),
        'tiktok' => trim((string) ($post['tiktok'] ?? '')),
        'email_login' => trim((string) ($post['email_login'] ?? '')),
    ];
    $errors = [];

    if ($old['nama_usaha'] === '') {
        $errors['nama_usaha'] = 'Nama usaha wajib diisi.';
    } elseif (mb_strlen($old['nama_usaha']) > 60) {
        $errors['nama_usaha'] = 'Nama usaha maksimal 60 karakter.';
    }

    if ($old['tagline'] === '') {
        $errors['tagline'] = 'Tagline wajib diisi.';
    } elseif (mb_strlen($old['tagline']) > 120) {
        $errors['tagline'] = 'Tagline maksimal 120 karakter.';
    }

    if ($old['email_usaha'] === '') {
        $errors['email_usaha'] = 'Email usaha wajib diisi.';
    } elseif (filter_var($old['email_usaha'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email_usaha'] = 'Format email usaha belum benar.';
    } elseif (mb_strlen($old['email_usaha']) > 150) {
        $errors['email_usaha'] = 'Email usaha maksimal 150 karakter.';
    }

    $digitTelepon = preg_replace('/\D+/', '', $old['telepon']);
    if ($old['telepon'] === '') {
        $errors['telepon'] = 'Nomor telepon wajib diisi.';
    } elseif (preg_match('/^[0-9+\s().-]+$/', $old['telepon']) !== 1) {
        $errors['telepon'] = 'Nomor telepon hanya boleh berisi angka, spasi, tanda hubung, titik, kurung, atau tanda plus.';
    } elseif (strlen((string) $digitTelepon) < 9 || strlen((string) $digitTelepon) > 15) {
        $errors['telepon'] = 'Nomor telepon harus 9 sampai 15 digit angka.';
    }

    if ($old['alamat'] === '') {
        $errors['alamat'] = 'Alamat usaha wajib diisi.';
    } elseif (mb_strlen($old['alamat']) > 200) {
        $errors['alamat'] = 'Alamat usaha maksimal 200 karakter.';
    }

    $urlValid = static function (string $url): array {
        $bagian = parse_url($url);
        if (!is_array($bagian)) {
            return ['', ''];
        }
        return [strtolower((string) ($bagian['scheme'] ?? '')), strtolower((string) ($bagian['host'] ?? ''))];
    };

    if ($old['maps_embed'] === '') {
        $errors['maps_embed'] = 'Tautan Google Maps wajib diisi.';
    } else {
        [$skema, $host] = $urlValid($old['maps_embed']);
        $path = (string) parse_url($old['maps_embed'], PHP_URL_PATH);
        if ($skema !== 'https' || preg_match('/^(?:www\.|maps\.)?google\.(?:com|co\.id)(?:\.[a-z]{2})?$/', $host) !== 1 || !str_starts_with($path, '/maps')) {
            $errors['maps_embed'] = 'Gunakan tautan Google Maps berawalan https:// dari google.com/maps atau google.co.id/maps.';
        } elseif (mb_strlen($old['maps_embed']) > 500) {
            $errors['maps_embed'] = 'Tautan Google Maps maksimal 500 karakter.';
        }
    }

    if ($old['instagram'] !== '') {
        [$skema, $host] = $urlValid($old['instagram']);
        if ($skema !== 'https' || preg_match('/(^|\.)instagram\.com$/', $host) !== 1) {
            $errors['instagram'] = 'Tautan Instagram harus berupa URL https:// lengkap dari instagram.com.';
        } elseif (mb_strlen($old['instagram']) > 255) {
            $errors['instagram'] = 'Tautan Instagram maksimal 255 karakter.';
        }
    }

    if ($old['facebook'] !== '') {
        [$skema, $host] = $urlValid($old['facebook']);
        if ($skema !== 'https' || preg_match('/(^|\.)(facebook\.com|fb\.com)$/', $host) !== 1) {
            $errors['facebook'] = 'Tautan Facebook harus berupa URL https:// lengkap dari facebook.com.';
        } elseif (mb_strlen($old['facebook']) > 255) {
            $errors['facebook'] = 'Tautan Facebook maksimal 255 karakter.';
        }
    }

    if ($old['tiktok'] !== '') {
        [$skema, $host] = $urlValid($old['tiktok']);
        if ($skema !== 'https' || preg_match('/(^|\.)tiktok\.com$/', $host) !== 1) {
            $errors['tiktok'] = 'Tautan TikTok harus berupa URL https:// lengkap dari tiktok.com.';
        } elseif (mb_strlen($old['tiktok']) > 255) {
            $errors['tiktok'] = 'Tautan TikTok maksimal 255 karakter.';
        }
    }

    if ($old['email_login'] === '') {
        $errors['email_login'] = 'Email login admin wajib diisi.';
    } elseif (filter_var($old['email_login'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email_login'] = 'Format email login admin belum benar.';
    } elseif (mb_strlen($old['email_login']) > 150) {
        $errors['email_login'] = 'Email login admin maksimal 150 karakter.';
    } else {
        $bentrok = db_satu('SELECT id FROM admin WHERE email = ? AND id <> ? LIMIT 1', [$old['email_login'], (int) $admin['id']]);
        if ($bentrok !== null) {
            $errors['email_login'] = 'Email login ini sudah dipakai akun admin lain.';
        }
    }

    $passwordSaatIni = is_string($post['password_saat_ini'] ?? null) ? $post['password_saat_ini'] : '';
    $passwordBaru = is_string($post['password_baru'] ?? null) ? $post['password_baru'] : '';
    $konfirmasi = is_string($post['password_konfirmasi'] ?? null) ? $post['password_konfirmasi'] : '';
    $emailBerubah = $old['email_login'] !== '' && strcasecmp($old['email_login'], (string) $admin['email']) !== 0;
    $inginGantiPassword = $passwordBaru !== '' || $konfirmasi !== '';

    if ($emailBerubah || $inginGantiPassword) {
        if ($passwordSaatIni === '') {
            $errors['password_saat_ini'] = 'Isi password saat ini untuk mengubah data login.';
        } elseif (!password_verify($passwordSaatIni, (string) $admin['password_hash'])) {
            $errors['password_saat_ini'] = 'Password saat ini salah.';
        }
    }

    if ($passwordBaru === '' && $konfirmasi !== '') {
        $errors['password_baru'] = 'Isi password baru terlebih dahulu.';
    } elseif ($passwordBaru !== '') {
        if (mb_strlen($passwordBaru) < 8) {
            $errors['password_baru'] = 'Password baru minimal 8 karakter.';
        } elseif (strlen($passwordBaru) > 72) {
            $errors['password_baru'] = 'Password baru maksimal 72 karakter.';
        } elseif ($passwordBaru !== $konfirmasi) {
            $errors['password_konfirmasi'] = 'Konfirmasi password baru belum sama.';
        }
    }

    $maksFotoMb = max(1, env_int('UPLOAD_FOTO_MAX_MB', 5));
    $berkasHero = $files['hero_foto'] ?? null;
    if (is_array($berkasHero) && ($berkasHero['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $pesan = upload_periksa_media(
            $berkasHero,
            ['image/jpeg', 'image/png', 'image/webp'],
            ['jpg', 'jpeg', 'png', 'webp'],
            $maksFotoMb,
            'Foto hero harus berupa JPG, PNG, atau WEBP.',
            'Ukuran foto hero maksimal ' . $maksFotoMb . ' MB.'
        );
        if ($pesan !== null) {
            $errors['hero_foto'] = $pesan;
        }
    }

    $berkasIkon = $files['ikon_web'] ?? null;
    if (is_array($berkasIkon) && ($berkasIkon['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $pesan = upload_periksa_media(
            $berkasIkon,
            ['image/jpeg', 'image/png', 'image/webp'],
            ['jpg', 'jpeg', 'png', 'webp'],
            2,
            'Ikon website harus berupa PNG, JPG, atau WEBP.',
            'Ukuran ikon website maksimal 2 MB.'
        );
        if ($pesan !== null) {
            $errors['ikon_web'] = $pesan;
        }
    }

    return [$old, $errors];
}

function admin_render_settings(array $old, array $errors, int $status = 200): void
{
    $heroFoto = pengaturan('hero_foto');
    $ikonFoto = pengaturan('ikon_web');
    http_response_code($status);
    render('admin/settings', [
        'title' => 'Pengaturan | Admin Kuliner',
        'robots' => 'noindex, nofollow',
        'activeAdmin' => 'pengaturan',
        'newOrdersCount' => admin_notif_count(),
        'old' => $old,
        'errors' => $errors,
        'errorFields' => [
            'nama_usaha' => 'nama_usaha',
            'tagline' => 'tagline',
            'email_usaha' => 'email_usaha',
            'telepon' => 'telepon',
            'alamat' => 'alamat',
            'maps_embed' => 'maps_embed',
            'instagram' => 'instagram',
            'facebook' => 'facebook',
            'tiktok' => 'tiktok',
            'email_login' => 'email_login',
            'password_saat_ini' => 'password_saat_ini',
            'password_baru' => 'password_baru',
            'password_konfirmasi' => 'password_konfirmasi',
            'hero_foto' => 'hero_foto',
            'ikon_web' => 'ikon_web',
        ],
        'heroUrl' => $heroFoto !== '' ? media_pengaturan_url($heroFoto) : asset('assets/img/hero.jpg'),
        'heroCustom' => $heroFoto !== '',
        'ikonUrl' => $ikonFoto !== '' ? media_pengaturan_url($ikonFoto) : asset('assets/img/favicon.svg'),
        'ikonCustom' => $ikonFoto !== '',
    ], 'admin');
}

function admin_settings(): void
{
    require_admin();
    $admin = admin_ambil();
    if ($admin === null) {
        unset($_SESSION['admin']);
        redirect('/admin/login');
    }
    $pengaturan = pengaturan_semua(true);
    admin_render_settings([
        'nama_usaha' => $pengaturan['nama_usaha'],
        'tagline' => $pengaturan['tagline'],
        'email_usaha' => $pengaturan['email_usaha'],
        'telepon' => $pengaturan['telepon'],
        'alamat' => $pengaturan['alamat'],
        'maps_embed' => $pengaturan['maps_embed'],
        'instagram' => $pengaturan['instagram'],
        'facebook' => $pengaturan['facebook'],
        'tiktok' => $pengaturan['tiktok'],
        'email_login' => (string) $admin['email'],
    ], []);
}

function admin_settings_update(): void
{
    require_admin();
    verify_csrf();
    $admin = admin_ambil();
    if ($admin === null) {
        unset($_SESSION['admin']);
        redirect('/admin/login');
    }

    [$old, $errors] = validasi_pengaturan($_POST, $admin, $_FILES);

    if ($errors !== []) {
        admin_render_settings($old, $errors, 422);
        return;
    }

    $berkasHero = $_FILES['hero_foto'] ?? null;
    $berkasHero = is_array($berkasHero) && ($berkasHero['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE ? $berkasHero : null;
    $berkasIkon = $_FILES['ikon_web'] ?? null;
    $berkasIkon = is_array($berkasIkon) && ($berkasIkon['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE ? $berkasIkon : null;

    $heroBaru = null;
    $ikonBaru = null;
    if ($berkasHero !== null) {
        try {
            $heroBaru = upload_kompres_foto((string) $berkasHero['tmp_name'], 'pengaturan', 1920);
        } catch (UploadException $e) {
            $errors['hero_foto'] = $e->getMessage();
            admin_render_settings($old, $errors, 422);
            return;
        }
    }
    if ($berkasIkon !== null) {
        try {
            $ikonBaru = upload_kompres_ikon((string) $berkasIkon['tmp_name'], 'pengaturan');
        } catch (UploadException $e) {
            if ($heroBaru !== null) {
                upload_hapus($heroBaru['path']);
            }
            $errors['ikon_web'] = $e->getMessage();
            admin_render_settings($old, $errors, 422);
            return;
        }
    }

    $heroLama = pengaturan('hero_foto');
    $ikonLama = pengaturan('ikon_web');
    $heroAkhir = $heroBaru !== null ? $heroBaru['path'] : (isset($_POST['hero_hapus']) ? '' : $heroLama);
    $ikonAkhir = $ikonBaru !== null ? $ikonBaru['path'] : (isset($_POST['ikon_hapus']) ? '' : $ikonLama);

    $passwordBaru = is_string($_POST['password_baru'] ?? null) ? $_POST['password_baru'] : '';
    $simpan = [
        'nama_usaha' => $old['nama_usaha'],
        'tagline' => $old['tagline'],
        'email_usaha' => $old['email_usaha'],
        'telepon' => $old['telepon'],
        'alamat' => $old['alamat'],
        'maps_embed' => $old['maps_embed'],
        'instagram' => $old['instagram'],
        'facebook' => $old['facebook'],
        'tiktok' => $old['tiktok'],
        'hero_foto' => $heroAkhir,
        'ikon_web' => $ikonAkhir,
    ];

    $pdo = db();
    try {
        $pdo->beginTransaction();
        foreach ($simpan as $kunci => $nilai) {
            db_jalankan(
                'INSERT INTO pengaturan (kunci, nilai) VALUES (?, ?) ON DUPLICATE KEY UPDATE nilai = ?',
                [$kunci, $nilai, $nilai]
            );
        }
        db_jalankan('UPDATE admin SET email = ? WHERE id = ?', [$old['email_login'], (int) $admin['id']]);
        if ($passwordBaru !== '') {
            $hash = password_hash($passwordBaru, PASSWORD_BCRYPT);
            db_jalankan('UPDATE admin SET password_hash = ? WHERE id = ?', [$hash, (int) $admin['id']]);
        }
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        if ($heroBaru !== null) {
            upload_hapus($heroBaru['path']);
        }
        if ($ikonBaru !== null) {
            upload_hapus($ikonBaru['path']);
        }
        error_log('Gagal menyimpan pengaturan: ' . $e->getMessage());
        $errors['umum'] = 'Pengaturan belum berhasil disimpan. Silakan coba lagi.';
        admin_render_settings($old, $errors, 500);
        return;
    }

    if ($heroLama !== '' && $heroLama !== $heroAkhir) {
        upload_hapus($heroLama);
    }
    if ($ikonLama !== '' && $ikonLama !== $ikonAkhir) {
        upload_hapus($ikonLama);
    }

    $_SESSION['admin'] = ['id' => (int) $admin['id'], 'email' => $old['email_login']];
    pengaturan_semua(true);
    flash('success', 'Pengaturan berhasil disimpan.');
    redirect('/admin/pengaturan');
}
