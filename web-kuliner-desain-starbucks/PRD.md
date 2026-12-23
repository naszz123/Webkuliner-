1. Ringkasan & Tujuan Aplikasi

Nama Aplikasi: Kuliner
Penjelasan Singkat: Website promosi rumah makan dan cafe yang menampilkan menu lengkap dengan foto dan harga, menerima pemesanan ambil ke tempat atau antar ke rumah, serta menampilkan ulasan jujur dari pembeli yang bisa dilengkapi foto atau video singkat.
Masalah yang Diselesaikan:
Pembeli belum bisa melihat menu, foto, dan harga sebelum datang ke rumah makan.
Pesanan dari luar kasir belum tercatat rapi dan mudah terlewat oleh pengelola.
Pembeli kesulitan menemukan lokasi dan akun media sosial rumah makan.
Ulasan pembeli belum terkumpul dan dikelola dengan rapi.
Pencatatan transaksi harian masih manual.
Pengguna Aplikasi:
Pembeli: melihat menu, membuat pesanan ambil ke tempat atau antar ke rumah, dan menulis ulasan. Pembeli tidak perlu login.
Admin: login dengan email dan password untuk melihat dashboard, menerima notifikasi pesanan, mengelola foto dan data produk, melihat ulasan, dan mencatat transaksi di kasir.
Target Keberhasilan:
Setiap pesanan yang masuk dari website tampil di notifikasi admin (asumsi).
Setiap video ulasan berdurasi maksimal 20 detik (dari ide user).
Setiap foto dan video yang diunggah otomatis dikompres sebelum disimpan (dari ide user).
Lebar foto produk setelah kompresi tidak lebih dari 1280 piksel (asumsi).
2. Batasan Pembuatan Sistem (Versi Awal MVP)

Yang Dikerjakan:
Menampilkan foto dan deskripsi produk beserta harganya.
Sistem pembayaran di kasir (pembayaran dilakukan di kasir, bukan di website).
Metode pemesanan: diambil ke tempat atau diantar ke rumah.
Review jujur dari konsumen atau pembeli.
Review bisa mencantumkan foto atau video.
Video review berdurasi maksimal 20 detik.
Setiap foto atau video yang diupload terkompres otomatis.
Landing page diisi foto hero cafe atau rumah makan.
Footer mencantumkan Google Maps dan tautan media sosial.
Admin bisa melihat dashboard (login email dan password).
Admin bisa melihat notifikasi pemesanan dari website.
Admin bisa menambah, menghapus, dan mengedit foto produk (beserta nama, deskripsi, dan harga produk yang ditampilkan bersama fotonya).
Admin bisa melihat review dari pembeli.
Admin bisa mencatat transaksi.
Login admin dengan email dan password: fitur ini ada karena dipilih user untuk mengakses dashboard. Tidak ada registrasi, peran admin ditetapkan lewat perintah seed.
Yang Tidak Dikerjakan di Versi Awal:
Pembayaran online (transfer, virtual account, QRIS online) di website.
Keranjang belanja dan login untuk pembeli.
Semua fitur di luar daftar Yang Dikerjakan.
Asumsi & Pertanyaan Terbuka:
Asumsi:
Foto produk maksimal 5 MB per file sebelum dikompres. Setelah dikompres, lebar foto maksimal 1280 piksel.
Video review maksimal 50 MB per file sebelum dikompres dan durasi maksimal 20 detik. Setiap review boleh berisi maksimal 3 foto atau 1 video, tidak keduanya.
Metode pembayaran di kasir yang dicatat admin: tunai, debit, dan QRIS (dibayar langsung di kasir).
Pesanan antar ke rumah wajib mengisi alamat. Pesanan ambil ke tempat tidak perlu alamat.
Status pesanan hanya tiga: baru, diproses, dan selesai. Mencatat transaksi dari pesanan otomatis mengubah status pesanan menjadi selesai.
Admin juga bisa mencatat transaksi langsung di kasir tanpa berasal dari pesanan website.
Harga minimal produk Rp1.000 dan jumlah pesan per item minimal 1, maksimal 50.
Pertanyaan Terbuka:
Apakah ulasan pembeli langsung tampil di website untuk pengunjung umum, atau hanya dilihat admin? IDE hanya menyebut admin melihat review, sehingga versi ini hanya menampilkan ke admin. Jika ingin tampil ke publik, mohon konfirmasi.
Alamat Google Maps (tautan embed) dan tautan akun media sosial mana saja yang ingin ditampilkan di footer (asumsi: Instagram dan Facebook)?
Hosting yang dipakai harus mendukung FFmpeg agar video bisa dikompres otomatis. Apakah hosting yang tersedia sudah mendukung FFmpeg? Jika tidak, kompresi video belum bisa berjalan dengan cara gratis.
Foto hero: file foto cafe atau rumah makan yang akan dipakai sudah tersedia? Jika belum, akan dipakai placeholder sampai foto asli diganti.
3. Daftar Halaman & Struktur Menu

A. Area Publik (Tanpa Login)
/ (Beranda): Foto hero cafe atau rumah makan, daftar produk berisi foto, nama, deskripsi, dan harga, serta footer dengan Google Maps dan tautan media sosial.
/pesan (Form Pemesanan): Pembeli memilih produk dan jumlah, memilih metode ambil ke tempat atau antar ke rumah, lalu mengisi nama, nomor HP, dan alamat bila diantar.
/pesan/berhasil (Pesanan Diterima): Menampilkan kode pesanan dan informasi bahwa pembayaran dilakukan di kasir.
/ulasan (Form Ulasan): Pembeli menulis nama, isi ulasan, dan melampirkan foto atau video (opsional), lalu mengirim ulasan.
B. Area Admin (Login Email dan Password)
/admin/login (Login Admin): Form email dan password.
/admin (Dashboard): Ringkasan jumlah pesanan baru, ulasan masuk, dan total transaksi hari ini, serta daftar notifikasi pesanan baru.
/admin/produk (Daftar Produk): Daftar foto, nama, dan harga produk dengan tombol tambah, edit, dan hapus.
/admin/produk/tambah (Tambah Produk): Form nama, deskripsi, harga, dan foto produk.
/admin/produk/{id}/edit (Edit Produk): Form yang sama dengan data produk yang sudah ada, termasuk penggantian foto.
/admin/pesanan (Notifikasi Pesanan): Daftar pesanan dari website, urut dari yang terbaru, dengan status dan detail item.
/admin/pesanan/{id} (Detail Pesanan): Rincian pesanan dan tombol ubah status ke diproses atau selesai.
/admin/ulasan (Daftar Ulasan): Daftar ulasan pembeli beserta foto atau video yang dilampirkan.
/admin/transaksi (Daftar Transaksi): Riwayat transaksi yang sudah dicatat di kasir.
/admin/transaksi/tambah (Catat Transaksi): Form pencatatan transaksi, dengan pilihan pesanan website atau transaksi langsung di kasir.
4. Pedoman UI/UX & Design System

Gaya Desain: Belum dipilih. Gaya visual mengikuti referensi desain sendiri di folder design/.
Warna Brand: Mengikuti template desain yang dipilih.
Kebutuhan Tampilan Khas Produk:
Halaman Beranda: foto hero dan daftar menu harus langsung terlihat, dengan harga tertera jelas di bawah nama produk.
Perangkat utama pembeli adalah HP, sehingga form pemesanan dan ulasan harus nyaman dipakai di layar kecil.
Nomor HP dan alamat pembeli tidak ditampilkan di halaman publik mana pun.
Dashboard admin menonjolkan jumlah pesanan baru dan daftar notifikasi di bagian paling atas.
Gambar & Aset:
Foto hero: placeholder berlabel jelas "Ganti dengan foto hero cafe" di folder assets/img/hero.jpg. Ganti file ini dengan foto asli.
Foto produk: diunggah admin lewat menu Produk. Teks alternatif (alt) memakai nama produk.
Ikon: SVG sederhana yang disimpan di folder assets/icons/.
5. Pembagian Hak Akses Pengguna

Menu / Halaman	Publik (Pembeli, Tanpa Login)	Admin (Login Email dan Password)
Beranda, daftar menu, footer	Ya	Ya
Form pemesanan dan halaman pesanan diterima	Ya	Tidak
Form ulasan	Ya	Tidak
Dashboard dan notifikasi pesanan	Tidak	Ya
Kelola foto dan data produk	Tidak	Ya
Lihat ulasan	Tidak	Ya
Detail pesanan dan ubah status	Tidak	Ya
Catat transaksi	Tidak	Ya
Website bersifat publik untuk pembeli tanpa login. Hanya admin yang login dengan email dan password.

6. Alur Kerja dan Fitur Utama

A. Daftar Menu dengan Foto, Deskripsi, dan Harga
Cara Kerja: Pengunjung membuka Beranda dan melihat daftar produk. Setiap kartu menampilkan foto, nama, deskripsi singkat, dan harga dalam rupiah.
Aturan Sistem:
Produk yang tampil hanya yang sudah tersimpan oleh admin.
Harga ditampilkan dalam format rupiah, misalnya Rp25.000.
Produk tanpa foto tidak bisa disimpan (foto wajib).
Kriteria Penerimaan:
Saat Beranda dibuka, maka daftar produk tampil lengkap dengan foto, nama, deskripsi, dan harga.
Saat admin mengubah harga produk, maka harga baru langsung tampil di Beranda.
B. Pemesanan Online (Ambil ke Tempat atau Antar ke Rumah)
Cara Kerja: Pembeli membuka /pesan, memilih produk dan jumlah, memilih metode pesan, mengisi data diri, lalu mengirim pesanan. Sistem menampilkan kode pesanan di /pesan/berhasil.
Aturan Sistem:
Jumlah pesan per item minimal 1 dan maksimal 50.
Nomor HP wajib diisi dengan format angka, panjang 9 sampai 15 digit.
Metode antar ke rumah wajib mengisi alamat. Metode ambil ke tempat tidak menampilkan kolom alamat.
Kode pesanan berformat PSN-YYYYMMDD-XXXX, dengan XXXX adalah 4 karakter acak huruf dan angka.
Pesanan baru berstatus baru dan belum dilihat admin.
Kriteria Penerimaan:
Saat pembeli mengirim pesanan dengan metode antar ke rumah tanpa alamat, maka form menampilkan pesan "Alamat wajib diisi untuk antar ke rumah" dan pesanan tidak tersimpan.
Saat pesanan berhasil dikirim, maka pembeli diarahkan ke /pesan/berhasil yang menampilkan kode pesanan.
Saat pesanan berhasil dikirim, maka pesanan langsung muncul sebagai notifikasi baru di dashboard admin.
C. Pembayaran di Kasir
Cara Kerja: Pembeli membayar di kasir saat mengambil pesanan atau saat pesanan diantar. Admin memilih metode bayar dan mencatat transaksi di menu Catat Transaksi.
Aturan Sistem:
Website tidak memproses pembayaran. Halaman pesanan hanya menampilkan total yang harus dibayar di kasir.
Metode bayar yang bisa dipilih admin: tunai, debit, atau QRIS.
Total transaksi mengikuti total pesanan dan tidak bisa diubah manual saat transaksi berasal dari pesanan website.
Kriteria Penerimaan:
Saat pesanan ditampilkan di halaman pesanan diterima, maka total harga dan teks "Bayar di kasir saat pengambilan atau pengantaran" tampil.
Saat admin menyimpan transaksi dari pesanan, maka status pesanan berubah menjadi selesai.
D. Ulasan Jujur dengan Foto atau Video
Cara Kerja: Pembeli membuka /ulasan, mengisi nama dan isi ulasan, lalu memilih foto atau satu video (opsional), dan mengirim ulasan.
Aturan Sistem:
Isi ulasan wajib diisi, minimal 10 karakter dan maksimal 1000 karakter.
Lampiran boleh maksimal 3 foto atau 1 video dalam satu ulasan.
Video wajib berdurasi maksimal 20 detik. Video yang lebih panjang ditolak sebelum disimpan.
Format foto yang diterima: JPG, PNG, dan WEBP. Format video yang diterima: MP4 dan MOV.
Kriteria Penerimaan:
Saat pembeli mengunggah video berdurasi 25 detik, maka sistem menolak dengan pesan "Durasi video maksimal 20 detik".
Saat pembeli mengirim ulasan dengan isi kurang dari 10 karakter, maka form menampilkan pesan "Ulasan minimal 10 karakter".
Saat ulasan berhasil dikirim, maka ulasan tersimpan dan muncul di daftar ulasan admin.
E. Kompresi Otomatis Foto dan Video
Cara Kerja: Setiap foto atau video yang diunggah, baik foto produk maupun lampiran ulasan, langsung dikompres di server sebelum disimpan. Pembeli dan admin tidak perlu melakukan langkah tambahan.
Aturan Sistem:
Foto dikompres ke format JPEG dengan kualitas 75 dan lebar maksimal 1280 piksel. Foto yang lebih kecil tidak diperbesar.
Video dikompres ke format MP4 (H.264) dengan resolusi maksimal 720 piksel, audio AAC 128 kbps.
File asli dihapus setelah kompresi berhasil. Jika kompresi gagal, unggahan ditolak dengan pesan error.
Ukuran sebelum dan sesudah kompresi dicatat di tabel ulasan_media atau tabel produk.
Kriteria Penerimaan:
Saat admin mengunggah foto produk 4 MB, maka foto tersimpan dalam versi terkompres dengan lebar maksimal 1280 piksel.
Saat video ulasan berhasil diunggah, maka file yang tersimpan adalah versi MP4 terkompres, bukan file asli.
Saat kompresi gagal, maka pembeli atau admin melihat pesan "Berkas gagal diproses, coba unggah ulang" dan tidak ada berkas tersisa di server.
F. Landing Page dengan Foto Hero
Cara Kerja: Pengunjung membuka /, dan bagian paling atas menampilkan foto hero cafe atau rumah makan dengan judul "Kuliner" dan satu tombol menuju daftar menu.
Aturan Sistem:
Foto hero diambil dari file assets/img/hero.jpg dan diganti manual oleh pengelola.
Foto hero tidak bisa diubah lewat dashboard admin.
Kriteria Penerimaan:
Saat Beranda dibuka di HP, maka foto hero tampil penuh di bagian atas tanpa terpotong nama produk.
Saat file hero diganti, maka foto baru tampil setelah halaman dimuat ulang.
G. Footer dengan Google Maps dan Media Sosial
Cara Kerja: Pada bagian bawah setiap halaman publik tampil peta Google Maps lokasi rumah makan dan deretan tautan media sosial.
Aturan Sistem:
Tautan embed Google Maps dan tautan media sosial diambil dari variabel lingkungan (file .env), bukan ditulis langsung di kode.
Tautan media sosial yang kosong di .env tidak ditampilkan.
Kriteria Penerimaan:
Saat halaman publik dibuka, maka footer menampilkan peta Google Maps dari tautan di .env.
Saat tautan Instagram dikosongkan di .env, maka ikon Instagram tidak tampil di footer.
H. Login Admin dan Dashboard
Cara Kerja: Admin membuka /admin/login, memasukkan email dan password, lalu diarahkan ke dashboard /admin. Dashboard menampilkan jumlah pesanan baru, jumlah ulasan, dan total transaksi hari ini.
Aturan Sistem:
Password disimpan dalam bentuk hash bcrypt, tidak dalam teks biasa.
Login gagal lebih dari 5 kali dalam 15 menit dari email atau IP yang sama akan diblokir sementara selama 15 menit.
Akun admin dibuat lewat perintah seed, tidak ada halaman registrasi.
Semua halaman /admin selain login menolak akses tanpa sesi login yang sah.
Kriteria Penerimaan:
Saat admin memasukkan password salah, maka pesan "Email atau password salah" tampil tanpa menyebutkan mana yang salah.
Saat pengunjung membuka /admin tanpa login, maka pengunjung diarahkan ke /admin/login.
Saat login berhasil, maka dashboard menampilkan angka ringkasan yang sesuai data di database.
I. Notifikasi Pesanan dari Website
Cara Kerja: Setiap pesanan baru tampil di bagian notifikasi pada dashboard dan di daftar /admin/pesanan. Admin membuka detail pesanan lalu mengubah status menjadi diproses atau selesai.
Aturan Sistem:
Kolom sudah_dilihat bernilai 0 untuk pesanan baru. Pesanan berubah menjadi 1 saat admin membuka detailnya.
Notifikasi menampilkan jumlah pesanan yang belum dilihat.
Alur status: baru, lalu diproses, lalu selesai. Status tidak bisa kembali ke baru.
Kriteria Penerimaan:
Saat ada pesanan baru dari website, maka angka notifikasi di dashboard bertambah satu.
Saat admin membuka detail pesanan, maka angka notifikasi berkurang.
Saat admin mengubah status ke diproses, maka status di daftar pesanan berubah sesuai.
J. Kelola Foto dan Data Produk
Cara Kerja: Admin membuka /admin/produk, lalu menambah produk baru, mengedit foto atau data produk, atau menghapus produk.
Aturan Sistem:
Nama produk wajib diisi, maksimal 120 karakter.
Harga wajib diisi dalam bilangan bulat rupiah, minimal Rp1.000.
Foto wajib saat tambah produk. Saat edit, foto boleh tetap atau diganti.
Produk yang dihapus tidak lagi tampil di Beranda. Data produk di pesanan lama tetap tersimpan dengan nama produk saat pesanan dibuat.
Kriteria Penerimaan:
Saat admin menghapus produk, maka produk langsung hilang dari Beranda.
Saat admin mengganti foto produk, maka foto lama diganti dan foto baru tampil di Beranda.
Saat harga diisi 0, maka form menampilkan pesan "Harga minimal Rp1.000".
K. Lihat Ulasan dari Pembeli
Cara Kerja: Admin membuka /admin/ulasan dan melihat daftar ulasan terbaru beserta foto atau video lampirannya.
Aturan Sistem:
Ulasan tampil urut dari yang terbaru.
Video ditampilkan dengan pemutar di halaman admin.
Ulasan hanya bisa dilihat admin dan tidak bisa diubah isinya.
Kriteria Penerimaan:
Saat pembeli mengirim ulasan dengan video, maka admin melihat video itu di daftar ulasan.
Saat daftar ulasan kosong, maka tampil teks "Belum ada ulasan masuk".
L. Catat Transaksi
Cara Kerja: Admin membuka /admin/transaksi/tambah, memilih pesanan website atau mengisi transaksi langsung di kasir, memilih metode bayar, lalu menyimpan.
Aturan Sistem:
Satu pesanan hanya boleh memiliki satu transaksi.
Kode transaksi berformat TRX-YYYYMMDD-XXXX.
Transaksi langsung di kasir wajib mengisi total dalam rupiah, minimal Rp1.000.
Transaksi yang sudah tersimpan tidak bisa dihapus dari website.
Kriteria Penerimaan:
Saat admin mencoba mencatat transaksi kedua untuk pesanan yang sama, maka sistem menolak dengan pesan "Pesanan ini sudah dicatat transaksinya".
Saat transaksi tersimpan, maka total transaksi hari ini di dashboard bertambah.
7. Alur Navigasi & Arsitektur Layout

Arsitektur Layout (Persisten)
Layout Publik: Header berisi logo atau nama Kuliner dengan menu Beranda, Pesan, dan Ulasan. Footer berisi peta Google Maps dan tautan media sosial. Dipakai oleh semua halaman di Area Publik.
Layout Admin: Sidebar berisi menu Dashboard, Produk, Pesanan, Ulasan, Transaksi, dan Keluar. Bagian atas menampilkan jumlah notifikasi pesanan baru. Dipakai oleh semua halaman di Area Admin kecuali halaman login.
Bagan Alur (Flowchart)
Salin
flowchart TD
    A[Pembeli] --> B[Beranda]
    B --> C[Form Pemesanan]
    B --> D[Form Ulasan]
    C --> E[Pesanan Diterima]
    E --> F[Bayar di Kasir]
    D --> G[Ulasan Tersimpan]
    H[Admin] --> I[Login]
    I --> J[Dashboard]
    J --> K[Notifikasi Pesanan]
    K --> L[Ubah Status Pesanan]
    L --> M[Catat Transaksi]
    J --> N[Kelola Produk]
    J --> O[Lihat Ulasan]
8. Kebutuhan Non-Fungsional (SEO, Keamanan, & Performa)

SEO:
Beranda: title "Kuliner | Menu Rumah Makan dengan Harga dan Foto", meta description "Lihat menu, foto, dan harga Kuliner. Pesan ambil ke tempat atau antar ke rumah, lalu baca ulasan pembeli."
Halaman Pesan: title "Pesan Menu Kuliner | Ambil ke Tempat atau Antar ke Rumah", meta description yang menjelaskan cara memesan.
Halaman Ulasan: title "Tulis Ulasan Kuliner | Ceritakan Pengalaman Anda", meta description yang menjelaskan ulasan jujur.
Open Graph untuk Beranda memakai foto hero dan nama Kuliner.
Semua halaman /admin diberi noindex.
Keamanan:
Validasi input di sisi server (PHP) untuk semua form. Validasi di browser hanya untuk kenyamanan.
Semua query database memakai PDO dengan prepared statement.
Token CSRF di setiap form POST.
Output ke halaman di-escape untuk mencegah XSS.
Sesi admin memakai cookie HttpOnly dan SameSite.
Upload file dicek tipe MIME dan ekstensinya di server, lalu diproses ulang oleh GD atau FFmpeg. Nama file disimpan dengan nama acak.
Larangan Keamanan Palsu:
Pemeriksaan hak akses admin tidak hanya dilakukan di browser. Setiap halaman /admin dan aksi POST memeriksa sesi di server.
Kunci rahasia (password database, salt, kunci sesi) tidak boleh ada di kode. Semua disimpan di .env yang masuk .gitignore.
Peran admin tidak bisa diubah oleh pengguna lewat formulir apa pun.
Password admin tidak disimpan dalam teks biasa atau hash cepat (MD5, SHA-1, SHA-256). Digunakan bcrypt.
Endpoint login dan form ulasan dibatasi laju percobaannya dan memakai isian tersembunyi (honeypot) untuk menahan spam.
Berkas pribadi tidak disimpan di folder publik yang bisa diakses langsung. Berkas ulasan disimpan di folder uploads/ yang hanya dilayani lewat skrip PHP. Sistem ini tidak mengklaim berkas tidak bisa dibobol.
Aksesibilitas:
Kontras teks minimal WCAG AA.
Setiap input punya label.
Navigasi keyboard dengan fokus yang terlihat.
Alt text untuk foto produk (nama produk) dan foto hero (deskripsi singkat hero).
Performa:
Foto dikompres saat unggah, sehingga halaman publik ringan.
Video ulasan hanya dimuat saat diputar (atribut preload dan lazy loading).
Peta Google Maps dimuat dengan lazy loading.
Risiko & Perlindungan Data:
Nomor HP dan alamat pembeli tersimpan di database. Risiko kebocoran dicegah dengan akses admin login, tidak menampilkannya di halaman publik, dan hanya menyimpan data yang diperlukan untuk pesanan.
Ulasan dan lampiran pembeli bersifat publik di sisi pengunggahan. Jika ulasan belum ditampilkan ke publik, risiko ini belum aktif. Lihat Pertanyaan Terbuka.
Form ulasan dan pemesanan terbuka untuk publik, sehingga risiko spam dan input berbahaya ditangani dengan validasi dan honeypot.
Cadangan database dilakukan rutin oleh pengelola hosting. Tidak ada fitur cadangan di dalam aplikasi.
9. Panduan Bahasa, Copywriting, & Data Dummy

Gaya Bahasa: Ramah, sopan, dan membumi. Menggunakan kata "Anda" untuk pembeli dan "Kami" untuk rumah makan.
Istilah Produk:
Menu, produk, pesanan, ulasan, transaksi, ambil ke tempat, antar ke rumah, kasir, admin.
Istilah "review" dari ide user disebut "ulasan" di seluruh aplikasi agar konsisten dengan bahasa Indonesia.
Hindari kata "promo", "diskon", dan "poin" karena tidak termasuk cakupan.
Contoh Teks Kunci:
Headline Beranda: "Kuliner: Pilih Menu, Lihat Harganya, Pesan Sekarang"
Tombol utama Beranda: "Lihat Menu"
Tombol form pemesanan: "Kirim Pesanan"
Tombol form ulasan: "Kirim Ulasan"
Pesan sukses pesanan: "Pesanan Anda sudah kami terima. Silakan bayar di kasir saat pengambilan atau pengantaran."
Pesan sukses ulasan: "Terima kasih. Ulasan Anda sudah tersimpan."
Pesan error alamat: "Alamat wajib diisi untuk antar ke rumah."
Pesan error video: "Durasi video maksimal 20 detik."
Pesan kosong ulasan: "Belum ada ulasan masuk."
Pesan kosong pesanan: "Belum ada pesanan baru."
Instruksi Data Dummy: JANGAN PERNAH MENGGUNAKAN "Lorem Ipsum". Selalu gunakan data dummy berbahasa Indonesia yang relevan dengan konteks aplikasi. Nomor identitas wajib berformat jelas palsu.
Produk: "Nasi Goreng Kampung" (Rp25.000), "Ayam Geprek Sambal Matah" (Rp22.000), "Es Teh Manis Jumbo" (Rp6.000), "Kopi Susu Gula Aren" (Rp18.000).
Pembeli: "Budi Santoso", nomor HP 0812XXXXXXXX, alamat "Jl. Melati No. 12, Bandung".
Ulasan: "Sari Wulandari", isi "Nasi gorengnya pas bumbunya, porsinya lumayan. Pelayanan cepat, tapi kursi outdoor agak panas siang hari."
Admin dummy: email admin@kuliner.test, password dibuat saat seed dan tidak ditulis di dokumen.
Transaksi: TRX-20250114-A1B2, total Rp47.000, metode bayar tunai.
10. Fondasi Teknis (Untuk Tim Pengembang / Programmer & AI)

Bahasa & Framework: PHP murni (tanpa framework) dengan versi stabil terbaru PHP 8.x, dan MySQL sebagai database. Alasan: user menyebut PHP dan MySQL tanpa framework, dan aplikasi ini cukup sederhana untuk ditangani tanpa framework.
Tampilan Antarmuka (UI): CSS native dan ikon SVG sederhana tanpa library UI pihak ketiga. Mengikuti gaya dari folder design/.
Autentikasi: Sesi PHP untuk admin dengan email dan password. Password di-hash dengan password_hash (bcrypt). Pembeli tidak memiliki autentikasi.
Database: MySQL 8 atau MariaDB dengan PDO. Tidak ada ORM.
Keputusan Teknis:
Kompresi foto memakai ekstensi GD bawaan PHP dengan output JPEG kualitas 75 dan lebar maksimal 1280 piksel. Alasan: GD umumnya tersedia di hosting PHP.
Kompresi video memakai FFmpeg lewat exec dengan output MP4 H.264 maksimal 720 piksel, hanya bila hosting menyediakan ffmpeg yang bisa dijalankan. Alasan: satu-satunya cara umum untuk kompresi video. Durasi diperiksa lewat ffprobe sebelum kompresi bila tersedia.
Pemeriksaan durasi video memakai ffprobe bila tersedia. Jika ffprobe atau ffmpeg tidak tersedia di hosting, video tetap diterima dan disimpan apa adanya tanpa kompresi; durasi hanya diperiksa di browser. Alasan: hosting bersama sering tidak menyediakan keduanya dan unggahan tidak boleh gagal karenanya.
Proses kompresi dijalankan sinkron saat unggah, karena video maksimal 20 detik dan tidak memerlukan worker terpisah. Alasan: paket hosting gratis tidak menyediakan worker latar belakang.
Pembatasan percobaan login disimpan di tabel login_percobaan. Alasan: sesi saja tidak cukup untuk memblokir serangan dari sesi baru.
Token CSRF disimpan di sesi dan dibandingkan dengan hash_equals. Alasan: standar aman untuk form PHP native.
Foto dan video disimpan di folder uploads/ dengan nama acak, dilayani lewat skrip PHP agar tipe dan akses bisa dicek. Alasan: mencegah akses langsung ke berkas tanpa kontrol.
Tautan media sosial dan Google Maps disimpan di .env. Alasan: agar bisa diganti tanpa mengubah kode.
Deploy pada hosting PHP dan MySQL yang mendukung GD. FFmpeg dan ffprobe bersifat opsional untuk kompresi video. Alasan: kebutuhan kompresi video tidak boleh menggagalkan unggahan di hosting terbatas.
Struktur Skema Database Nyata
Salin
CREATE TABLE admin (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE login_percobaan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL,
  ip VARCHAR(45) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_login_email_waktu (email, created_at),
  INDEX idx_login_ip_waktu (ip, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE produk (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  deskripsi TEXT NOT NULL,
  harga INT UNSIGNED NOT NULL,
  foto VARCHAR(255) NOT NULL,
  ukuran_foto_asli_kb INT UNSIGNED NOT NULL DEFAULT 0,
  ukuran_foto_kompres_kb INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pesanan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_pesanan VARCHAR(20) NOT NULL UNIQUE,
  nama_pembeli VARCHAR(100) NOT NULL,
  no_hp VARCHAR(15) NOT NULL,
  metode_pesan ENUM('ambil_ke_tempat','antar_ke_rumah') NOT NULL,
  alamat TEXT NULL,
  catatan TEXT NULL,
  total INT UNSIGNED NOT NULL,
  status ENUM('baru','diproses','selesai') NOT NULL DEFAULT 'baru',
  sudah_dilihat TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pesanan_status (status, sudah_dilihat)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE pesanan_item (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  pesanan_id INT UNSIGNED NOT NULL,
  produk_id INT UNSIGNED NULL,
  nama_produk VARCHAR(120) NOT NULL,
  harga_satuan INT UNSIGNED NOT NULL,
  qty TINYINT UNSIGNED NOT NULL,
  subtotal INT UNSIGNED NOT NULL,
  CONSTRAINT fk_item_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
  CONSTRAINT fk_item_produk FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE transaksi (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_transaksi VARCHAR(20) NOT NULL UNIQUE,
  pesanan_id INT UNSIGNED NULL UNIQUE,
  total INT UNSIGNED NOT NULL,
  metode_bayar ENUM('tunai','debit','qris') NOT NULL,
  catatan TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_transaksi_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ulasan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_pengulas VARCHAR(100) NOT NULL,
  isi TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE ulasan_media (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ulasan_id INT UNSIGNED NOT NULL,
  jenis ENUM('foto','video') NOT NULL,
  path VARCHAR(255) NOT NULL,
  ukuran_asli_kb INT UNSIGNED NOT NULL,
  ukuran_kompres_kb INT UNSIGNED NOT NULL,
  durasi_detik TINYINT UNSIGNED NULL,
  CONSTRAINT fk_media_ulasan FOREIGN KEY (ulasan_id) REFERENCES ulasan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
Variabel Lingkungan (.env.example)
Salin
APP_NAME=Kuliner
APP_ENV=production
APP_URL=https://contoh-domain.test

DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=kuliner
DB_USER=isi_user_db
DB_PASS=isi_password_db

GOOGLE_MAPS_EMBED_URL=
SOCIAL_INSTAGRAM_URL=
SOCIAL_FACEBOOK_URL=

FFMPEG_PATH=/usr/bin/ffmpeg
FFPROBE_PATH=/usr/bin/ffprobe
UPLOAD_FOTO_MAX_MB=5
UPLOAD_VIDEO_MAX_MB=50
VIDEO_MAX_DETIK=20
11. Tahapan Pengerjaan & Daftar Tugas

Tahap 1: Fondasi Proyek, UI/UX, & Semua Halaman (Dummy Data)
Tujuan: Membangun seluruh antarmuka publik dan admin secara lengkap dan responsif menggunakan data dummy sebelum menyentuh database.

 Task 1.1 (Foundations & Design System): Setup proyek PHP native dengan struktur folder public/, app/, config/, views/, dan uploads/. Terapkan gaya desain dari folder design/ dan komponen dasar (tombol, kartu produk, input form, tabel).
 Task 1.2 (Layout & Navigasi): Buat Layout Publik (header dengan menu Beranda, Pesan, Ulasan, serta footer dengan peta dan ikon media sosial dari data dummy) dan Layout Admin (sidebar dengan menu Dashboard, Produk, Pesanan, Ulasan, Transaksi, Keluar).
 Task 1.3 (Beranda /): Tampilkan foto hero dari assets/img/hero.jpg (placeholder) dengan judul "Kuliner" dan tombol "Lihat Menu", serta daftar produk dummy dengan foto, nama, deskripsi, dan harga.
 Task 1.4 (Form Pemesanan /pesan dan /pesan/berhasil): Buat form produk dan jumlah, pilihan metode ambil ke tempat atau antar ke rumah, kolom alamat yang muncul saat antar ke rumah, serta halaman pesanan diterima dengan kode dummy dan teks bayar di kasir.
 Task 1.5 (Form Ulasan /ulasan): Buat form nama, isi ulasan, dan unggah foto (maksimal 3) atau satu video, dengan teks bantuan batas durasi 20 detik dan pesan sukses dummy.
 Task 1.6 (Login Admin /admin/login): Buat halaman login email dan password dengan pesan error dummy.
 Task 1.7 (Dashboard /admin): Buat ringkasan jumlah pesanan baru, ulasan masuk, dan total transaksi hari ini dengan data dummy, serta daftar notifikasi pesanan dummy.
 Task 1.8 (Produk /admin/produk, /admin/produk/tambah, /admin/produk/{id}/edit): Buat daftar produk dengan tombol tambah, edit, dan hapus, serta form tambah dan edit dengan kolom nama, deskripsi, harga, dan foto.
 Task 1.9 (Pesanan /admin/pesanan dan /admin/pesanan/{id}): Buat daftar pesanan dummy dan halaman detail dengan rincian item dan tombol ubah status ke diproses atau selesai.
 Task 1.10 (Ulasan /admin/ulasan): Buat daftar ulasan dummy dengan pemutar video dan foto lampiran.
 Task 1.11 (Transaksi /admin/transaksi dan /admin/transaksi/tambah): Buat daftar transaksi dummy dan form catat transaksi dengan pilihan pesanan atau input langsung di kasir, serta pilihan metode tunai, debit, atau QRIS.
Tahap 2: Database & Backend
Tujuan: Menghidupkan fitur dengan MySQL, PDO, dan logika server sesuai Bab 6.

 Task 2.1 (Skema Database): Buat file database/schema.sql dari Bab 10 untuk tabel admin, login_percobaan, produk, pesanan, pesanan_item, transaksi, ulasan, dan ulasan_media, serta seed admin lewat perintah CLI.
 Task 2.2 (Koneksi & Konfigurasi): Buat koneksi PDO dari variabel .env dan helper pembacaan konfigurasi tanpa kunci rahasia di kode.
 Task 2.3 (Login Admin & Sesi): Implementasikan /admin/login dan /admin/logout dengan password_hash, batas percobaan login di tabel login_percobaan (5 kali per 15 menit), dan pemeriksaan sesi di semua halaman /admin.
 Task 2.4 (Kompresi Otomatis Foto & Video): Buat layanan unggah dengan GD untuk foto (JPEG kualitas 75, lebar maksimal 1280 piksel) dan FFmpeg untuk video (MP4 H.264, maksimal 720 piksel, AAC 128 kbps), termasuk pemeriksaan durasi video maksimal 20 detik lewat ffprobe dan penghapusan berkas asli setelah sukses.
 Task 2.5 (Produk Admin): Implementasikan CRUD tabel produk di /admin/produk, /admin/produk/tambah, dan /admin/produk/{id}/edit dengan validasi nama, harga minimal Rp1.000, foto wajib saat tambah, dan penggantian foto saat edit. Produk yang dihapus tidak tampil di Beranda.
 Task 2.6 (Beranda Dinamis): Ganti data dummy Beranda dengan query tabel produk, dan tampilkan footer dari variabel GOOGLE_MAPS_EMBED_URL serta tautan media sosial yang tidak kosong.
 Task 2.7 (Pemesanan Online): Implementasikan /pesan dan /pesan/berhasil dengan validasi jumlah 1 sampai 50, nomor HP 9 sampai 15 digit, alamat wajib untuk antar ke rumah, pembuatan kode PSN-YYYYMMDD-XXXX, penyimpanan ke tabel pesanan dan pesanan_item, serta token CSRF dan honeypot.
 Task 2.8 (Ulasan Pembeli): Implementasikan /ulasan dengan validasi isi 10 sampai 1000 karakter, maksimal 3 foto atau 1 video, format MP4 dan MOV untuk video, penyimpanan ke tabel ulasan dan ulasan_media, serta pemrosesan kompresi dari Task 2.4.
 Task 2.9 (Dashboard & Notifikasi Pesanan): Implementasikan /admin dengan angka pesanan baru (sudah_dilihat = 0), ulasan masuk, dan total transaksi hari ini, serta daftar notifikasi di /admin/pesanan. Saat detail pesanan dibuka, kolom sudah_dilihat berubah menjadi 1.
 Task 2.10 (Status Pesanan): Implementasikan /admin/pesanan/{id} dengan alur status baru, diproses, dan selesai (tidak bisa kembali ke baru).
 Task 2.11 (Daftar Ulasan Admin): Implementasikan /admin/ulasan yang membaca tabel ulasan dan ulasan_media, dengan pemutar video dan foto yang dilayani lewat skrip PHP.
 Task 2.12 (Catat Transaksi): Implementasikan /admin/transaksi dan /admin/transaksi/tambah dengan kode TRX-YYYYMMDD-XXXX, satu transaksi per pesanan (unique pesanan_id), metode bayar tunai, debit, atau QRIS, dan perubahan status pesanan menjadi selesai saat dicatat dari pesanan.
Tahap 3: Integrasi, Uji, & Deploy
Tujuan: Menyelesaikan integrasi layanan yang diminta, menguji alur, dan merilis website.

 Task 3.1 (Google Maps & Media Sosial): Pastikan tautan embed Google Maps dan tautan Instagram serta Facebook dibaca dari .env dan tampil di footer semua halaman publik.
 Task 3.2 (Uji Alur & Perbaikan): Uji setiap fitur di Bab 2 "Yang Dikerjakan" satu per satu, termasuk pemesanan antar dan ambil, ulasan video 25 detik yang harus ditolak, kompresi foto dan video, login gagal lima kali, dan pencatatan transaksi ganda yang harus ditolak. Perbaiki error dan pastikan tampilan responsif di HP.
 Task 3.3 (Bersih-bersih Kode): Hapus data dummy, kode debug, dan komentar TODO. Pastikan tidak ada kunci rahasia di kode, .env masuk .gitignore, dan lint PHP lolos.
 Task 3.4 (README): Tulis README.md (apa aplikasinya, screenshot, fitur, cara menjalankan, variabel lingkungan, deploy), ikuti aturan README di AGENTS.md bila ada.
 Task 3.5 (Deploy): Upload ke hosting PHP dan MySQL yang mendukung GD dan FFmpeg, jalankan schema.sql dan seed admin, lalu pastikan folder uploads/ dapat ditulis.
12. Master Starter Prompt (Siap Coding untuk AI Agent)

Taruh AGENTS.md di folder proyek supaya AI coding mengikuti aturan kerja dan hasilnya tidak generik. Belum punya? Buat dari PRD ini di AGENTS.md Generator eduwebmu. Lalu salin prompt di bawah ini ke AI coding assistant seperti Claude Code atau Cursor:

Salin
Halo! Kamu berperan sebagai Senior Fullstack Developer.
Saya ingin membangun aplikasi Kuliner berdasarkan dokumen PRD ini.

1. Baca AGENTS.md (aturan kerja proyek) dan folder design/ (referensi tampilan) bila ada.
2. Baca @PRD.md, lalu kerjakan Bab 11 sesuai aturan eksekusi di bawah.

ATURAN EKSEKUSI:
- Kerjakan SELURUH task di Fase 1 (Tahap 1: UI Frontend dengan data dummy) secara mandiri dalam satu putaran kerja sampai selesai. Semua halaman di Bab 3 wajib dibuat lengkap dengan data dummy. Dilarang membuat halaman placeholder atau tulisan "sedang dalam pengembangan".
- Setelah Fase 1 selesai, berhenti. Laporkan hasilnya, jelaskan halaman apa saja yang sudah dibuat beserta rutenya, lalu TUNGGU instruksi konfirmasi dari saya. Jangan mulai Fase 2 sebelum saya setujui.
- Saat masuk Fase 2 dan Fase 3 nanti, kerjakan juga seluruh task dalam fase tersebut sampai tuntas dalam satu putaran, lalu berhenti dan menunggu konfirmasi saya lagi.

Patuhi Tech Stack dan skema database (Bab 10: PHP native, MySQL, PDO), Gaya Desain (Bab 4), Keamanan (Bab 8), dan Gaya Bahasa (Bab 9). Jangan menambah fitur di luar Bab 2 "Yang Dikerjakan", jangan memakai framework, dan jangan mengganti layanan yang sudah ditentukan.
Berikan ringkasan singkat pemahamanmu tentang PRD, lalu tanyakan kesiapan saya untuk mulai.