# Kuliner

Kuliner adalah website promosi rumah makan dan kafe untuk menampilkan menu dengan foto dan harga, menerima pemesanan ambil ke tempat atau antar ke rumah, mengumpulkan ulasan pembeli dengan foto atau video singkat, serta mencatat transaksi di kasir melalui panel admin.

## Tangkapan Layar

![Beranda Kuliner di desktop](docs/tangkapan-layar/beranda.jpg)

![Beranda Kuliner di ponsel](docs/tangkapan-layar/beranda-390.jpg)

![Dashboard admin Kuliner](docs/tangkapan-layar/dashboard-admin.jpg)

## Fitur Utama

- Beranda menampilkan foto hero, daftar menu berisi foto, nama, deskripsi, dan harga rupiah, serta tautan menuju form pemesanan.
- Form pemesanan publik dengan jumlah 1 sampai 50 per menu, nomor HP 9 sampai 15 digit, pilihan ambil ke tempat atau antar ke rumah, dan alamat wajib untuk pengantaran.
- Halaman pesanan diterima menampilkan kode pesanan `PSN-YYYYMMDD-XXXX`, rincian item, total, dan informasi pembayaran di kasir.
- Form ulasan publik dengan nama, isi 10 sampai 1000 karakter, serta lampiran maksimal 3 foto atau 1 video MP4/MOV berdurasi maksimal 20 detik.
- Kompresi otomatis foto ke JPEG kualitas 75 dengan lebar maksimal 1280 piksel, dan video ke MP4 H.264/AAC dengan resolusi maksimal 1280x720.
- Login admin dengan email dan password bcrypt, pembatasan 5 percobaan gagal per 15 menit, serta token CSRF di semua form POST.
- Dashboard admin berisi jumlah pesanan baru, jumlah ulasan, total transaksi hari ini, grafik transaksi 7 hari terakhir, dan daftar notifikasi pesanan.
- Kelola produk: tambah, ubah, ganti foto, dan hapus produk melalui halaman admin.
- Daftar pesanan dan detail pesanan dengan perubahan status baru, diproses, dan selesai. Membuka detail pesanan menandai pesanan sudah dilihat.
- Daftar ulasan admin menampilkan foto dan pemutar video lampiran pembeli.
- Catat transaksi dari pesanan website atau transaksi langsung di kasir dengan metode tunai, debit, atau QRIS.
- Pengaturan usaha untuk mengubah identitas dan kontak, tautan Google Maps dan media sosial, email dan password admin, foto hero, serta ikon website.
- Footer halaman publik menampilkan tombol Buka di Maps, tautan Instagram, Facebook, dan TikTok, serta tombol WhatsApp untuk menghubungi customer service yang dibaca dari `.env` selama belum diubah melalui halaman pengaturan.

## Teknologi

- PHP 8.1 atau lebih baru, tanpa framework.
- MySQL 8 atau MariaDB melalui PDO dengan prepared statement.
- CSS dan JavaScript native, ikon SVG inline, font Bricolage Grotesque dan Inter yang disimpan di `public/assets/fonts/`.
- GD untuk kompresi foto. Kompresi video dan pemeriksaan durasi di server memakai FFmpeg/ffprobe hanya bila keduanya tersedia dan bisa dijalankan di hosting; bila tidak tersedia, video disimpan apa adanya tanpa kompresi.

## Cara Menjalankan Lokal

1. Siapkan PHP 8.1 atau lebih baru dengan ekstensi `pdo_mysql`, `fileinfo`, `mbstring`, dan `gd` (dukungan JPEG, PNG, WEBP), serta MySQL atau MariaDB. `ffmpeg` dan `ffprobe` bersifat opsional: bila tersedia, video ulasan dikompres dan durasinya diperiksa di server; bila tidak, video disimpan apa adanya.
2. Buat database lalu impor skema:

   ```bash
   mysql -u root -p -e "CREATE DATABASE kuliner CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p kuliner < database/schema.sql
   ```

3. Salin `.env.example` menjadi `.env`, lalu sesuaikan `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `APP_URL`, `GOOGLE_MAPS_EMBED_URL`, `SOCIAL_INSTAGRAM_URL`, `SOCIAL_FACEBOOK_URL`, `FFMPEG_PATH`, dan `FFPROBE_PATH`.
4. Buat akun admin lewat perintah seed:

   ```bash
   php database/seed_admin.php admin@contoh.test "password-anda"
   ```

5. Pastikan folder `uploads/` dapat ditulis oleh pengguna web server, lalu jalankan server bawaan PHP:

   ```bash
   php -S 127.0.0.1:8080 -t public public/index.php
   ```

   Buka `http://127.0.0.1:8080` untuk halaman publik dan `http://127.0.0.1:8080/admin/login` untuk masuk ke panel admin.

## Variabel Lingkungan

Semua variabel dibaca dari `.env`. Berkas `.env` tidak ikut ke repositori karena tercantum di `.gitignore`; gunakan `.env.example` sebagai acuan.

| Variabel | Keterangan | Contoh di `.env.example` |
| --- | --- | --- |
| `APP_NAME` | Nama usaha bawaan sebelum diubah di Pengaturan. | `Kuliner` |
| `APP_ENV` | Penanda lingkungan aplikasi untuk operator. | `production` |
| `APP_URL` | Alamat publik situs untuk konfigurasi hosting. | `https://contoh-domain.test` |
| `DB_HOST` | Host server database. | `127.0.0.1` |
| `DB_PORT` | Port server database. | `3306` |
| `DB_NAME` | Nama database. | `kuliner` |
| `DB_USER` | Pengguna database. | `isi_user_db` |
| `DB_PASS` | Password database. | `isi_password_db` |
| `GOOGLE_MAPS_EMBED_URL` | URL Google Maps untuk tombol Buka di Maps di footer. Kosongkan untuk menyembunyikan tombol. | `https://www.google.com/maps?q=Bandung%20Jawa%20Barat&output=embed` |
| `SOCIAL_INSTAGRAM_URL` | Tautan Instagram untuk footer. Kosongkan agar ikon tidak tampil. | `https://www.instagram.com/` |
| `SOCIAL_FACEBOOK_URL` | Tautan Facebook untuk footer. Kosongkan agar ikon tidak tampil. | `https://www.facebook.com/` |
| `SOCIAL_TIKTOK_URL` | Tautan TikTok untuk footer. Kosongkan agar ikon tidak tampil. | `https://www.tiktok.com/` |
| `FFMPEG_PATH` | Lokasi biner FFmpeg untuk kompresi video. Bila berkasnya tidak ada atau tidak bisa dijalankan, video disimpan tanpa kompresi. | `/usr/bin/ffmpeg` |
| `FFPROBE_PATH` | Lokasi biner ffprobe untuk membaca durasi video. Bila tidak tersedia, durasi video tidak diperiksa di server. | `/usr/bin/ffprobe` |
| `UPLOAD_FOTO_MAX_MB` | Batas ukuran foto sebelum dikompres, dalam MB. Berlaku untuk foto produk, foto ulasan, dan foto hero. | `5` |
| `UPLOAD_VIDEO_MAX_MB` | Batas ukuran video sebelum dikompres, dalam MB. | `50` |
| `VIDEO_MAX_DETIK` | Durasi maksimal video ulasan, dalam detik. | `20` |

## Deploy

1. Siapkan hosting atau VPS dengan PHP 8.1 atau lebih baru, MySQL atau MariaDB, dan ekstensi `pdo_mysql`, `fileinfo`, `mbstring`, `gd`. `ffmpeg` dan `ffprobe` bersifat opsional untuk kompresi video.
2. Unggah seluruh proyek ke server dan arahkan document root domain atau subdomain ke folder `public/`. Pada Apache, aktifkan `mod_rewrite` agar `public/.htaccess` dapat mengarahkan semua request ke `public/index.php`. Pada Nginx, atur root ke folder `public` dan teruskan request yang bukan berkas statis ke `index.php`.
3. Buat database, impor `database/schema.sql`, salin `.env.example` menjadi `.env`, lalu isi kredensial database, `APP_URL`, tautan Google Maps dan media sosial, serta path FFmpeg/ffprobe.
4. Buat akun admin di server dengan `php database/seed_admin.php <email> <password>`.
5. Pastikan folder `uploads/` dan subfoldernya dapat ditulis oleh pengguna web server. Folder ini berada di luar `public/`, sehingga berkas unggahan hanya dilayani melalui skrip PHP.
6. Aktifkan HTTPS agar cookie sesi admin dikirim dengan atribut `Secure` dan `HttpOnly`.
