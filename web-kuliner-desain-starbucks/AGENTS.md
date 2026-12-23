# AGENTS.md: Kuliner

Website promosi rumah makan dan cafe yang menampilkan menu lengkap dengan foto dan harga, menerima pemesanan ambil ke tempat atau antar ke rumah, serta menampilkan ulasan jujur dari pembeli yang bisa dilengkapi foto atau video singkat. Pengguna: Pembeli, Admin

## Dokumen Proyek

- Rencana produk ada di PRD.md (atau folder prd/). Baca bab yang relevan dengan tugas, bukan seluruh dokumen setiap kali.
- Cakupan fitur mengikuti Bab 2 "Yang Dikerjakan". Aturan bisnis mengikuti Bab 6. Urutan kerja mengikuti Bab 11.

## Ringkasan Proyek

- Menampilkan foto dan deskripsi produk beserta harganya
- Sistem pembayaran di kasir
- Metode pemesanan: diambil ke tempat atau diantar ke rumah
- Review jujur dari konsumen atau pembeli
- Review bisa mencantumkan foto atau video
- Video durasi maksimal 20 detik
- Setiap foto atau video yang diupload terkompres otomatis
- Landing page diisi foto hero cafe atau rumah makan
- Footer mencantumkan Google Maps dan tautan media sosial
- Admin bisa melihat dashboard
- Admin bisa melihat notifikasi pemesanan dari website
- Admin bisa menambah, menghapus, dan mengedit foto produk
- Admin bisa melihat review dari pembeli
- Admin bisa mencatat transaksi

## Tech Stack

- PHP. Database: MySQL
- Framework: PHP murni (tanpa framework) dengan versi stabil terbaru PHP 8.x, dan MySQL sebagai database. Alasan: user menyebut PHP dan MySQL tanpa framework, dan aplikasi ini cukup sederhana untuk ditangani tanpa framework.
- UI: CSS native dan ikon SVG sederhana tanpa library UI pihak ketiga. Mengikuti gaya dari folder design/.
- Autentikasi: Sesi PHP untuk admin dengan email dan password. Password di-hash dengan password_hash (bcrypt). Pembeli tidak memiliki autentikasi.
- Database: MySQL 8 atau MariaDB dengan PDO. Tidak ada ORM.
- DILARANG mengganti stack atau database di atas tanpa persetujuan pemilik proyek.

## Struktur Proyek

- Halaman mengikuti Bab 3 PRD:
  - `/` Beranda
  - `/pesan` Form Pemesanan
  - `/pesan/berhasil` Pesanan Diterima
  - `/ulasan` Form Ulasan
  - `/admin/login` Login Admin
  - `/admin` Dashboard
  - `/admin/produk` Daftar Produk
  - `/admin/produk/tambah` Tambah Produk
  - `/admin/produk/{id}/edit` Edit Produk
  - `/admin/pesanan` Notifikasi Pesanan
  - `/admin/pesanan/{id}` Detail Pesanan
  - `/admin/ulasan` Daftar Ulasan
  - `/admin/transaksi` Daftar Transaksi
  - `/admin/transaksi/tambah` Catat Transaksi
- Ikuti struktur folder bawaan framework. Jangan membuat folder atau lapisan baru untuk satu pemakaian.

## Konvensi Kode

- Konsisten design system: Pakai token warna/spacing/radius yang sudah didefinisikan (tanpa hex hardcode); pakai ulang komponen UI yang ada sebelum membuat baru; satu skala radius dan satu set ikon; layout responsif mobile-first.

## Aturan UI/UX

### Aturan anti-slop UI

#### Warna
- Jangan pakai gradien ungu-biru, gradien teks (bg-clip-text), atau glow neon sebagai gaya default. Ganti dengan: isi solid dari warna brand proyek; gradien hanya bila memang bagian identitas brand.
- Jangan menambah warna aksen kedua atau warna berbeda di tiap section. Ganti dengan: satu warna brand proyek beserta skala turunannya (50 sampai 900); warna lain hanya untuk status nyata (sukses, peringatan, error).
- Jangan pakai abu murni atau #000/#fff untuk latar luas. Ganti dengan: netral yang sedikit di-tint ke hue brand, dipakai lewat token semantik (background, card, foreground, muted).
- Jangan membuat dark mode hitam pekat dengan aksen neon, atau section yang tetap terang di mode gelap. Ganti dengan: token yang sama: latar gelap ber-tint brand, permukaan bertingkat sedikit lebih terang, kontras teks minimal WCAG AA.

#### Tipografi
- Jangan membiarkan font bawaan tanpa keputusan atau memakai serif dekoratif sebagai default. Ganti dengan: maksimal 2 keluarga font yang dipilih dengan alasan (satu untuk judul, satu untuk body), dipakai konsisten.
- Jangan pakai ukuran judul dan body yang nyaris sama atau terlalu banyak ukuran. Ganti dengan: lompatan ukuran tegas (H1 desktop sekitar 3x body), body 16-18px, line-height sekitar 1.6, maksimal sekitar 70 karakter per baris.
- Jangan pakai font monospace untuk label, harga, atau statistik demi kesan teknis. Ganti dengan: mono hanya untuk kode, nama file, dan perintah; angka memakai font sans dengan tabular-nums.
- Jangan memberi satu kata di headline warna berbeda, italic, atau gradien. Ganti dengan: headline satu warna; beri penekanan lewat ukuran dan pemenggalan baris.
- Jangan menaruh label kecil kapital atau bernomor di atas setiap judul (mis. '01 · FITUR', 'BUILT FOR TEAMS'). Ganti dengan: label sans dengan kapitalisasi normal, maksimal satu per beberapa section, atau hapus.

#### Layout
- Jangan menyusun fitur sebagai 3 kartu identik (ikon dalam kotak, judul, 2 baris teks) di grid sama besar. Ganti dengan: grid asimetris (1 besar + 2 kecil), daftar tanpa kartu, atau kartu berisi screenshot/output nyata.
- Jangan membuat hero rata tengah dengan latar grid/titik/glow, badge kecil, headline panjang, dan dua tombol setara. Ganti dengan: headline maksimal 2 baris, subteks singkat, satu CTA utama yang terlihat tanpa scroll, dan visual nyata produk.
- Jangan membuat semua judul section rata tengah. Ganti dengan: rata kiri sebagai default; rata tengah hanya untuk CTA penutup atau empty state.
- Jangan mengulang pola 'judul + grid kartu', zig-zag gambar-teks, atau 'cara kerja 1-2-3' bernomor berturut-turut. Ganti dengan: selingi dengan section lebar penuh, daftar, atau satu section kontras; langkah bernomor hanya untuk proses yang memang berurutan.
- Jangan membungkus semua konten dengan kartu atau menaruh kartu di dalam kartu. Ganti dengan: kartu hanya untuk item yang bisa diklik atau ditindaklanjuti; konten lain dikelompokkan dengan jarak.

#### Komponen & Ikon
- Jangan pakai emoji atau ikon sparkle sebagai ikon fitur atau penanda 'AI'. Ganti dengan: satu set ikon yang konsisten (mis. Lucide, Heroicons, Material Symbols) dengan makna yang sesuai.
- Jangan menaburkan badge/pill berwarna, titik status, atau label NEW/BETA sebagai dekorasi. Ganti dengan: badge hanya untuk status nyata (Aktif, Gagal, Gratis) dan rilis yang memang baru.
- Jangan pakai glassmorphism, glow, atau shadow tebal di semua elemen. Ganti dengan: permukaan solid, border 1px tipis, dan shadow halus hanya untuk elemen yang melayang (dropdown, modal).
- Jangan menaruh dua tombol berbobot sama berdampingan. Ganti dengan: satu tombol utama solid, aksi kedua sebagai tombol outline atau link teks yang jelas lebih ringan.
- Jangan membuat terminal, editor kode, atau dashboard palsu dari div kosong sebagai ilustrasi. Ganti dengan: screenshot asli, komponen yang benar-benar berfungsi, atau placeholder netral yang jelas terlihat sebagai placeholder.

#### Copy & Konten
- Jangan pakai kata pengisi seperti Revolusioner, Seamless, Unlock, Elevate, Unleash, atau 'Tingkatkan produktivitasmu'. Ganti dengan: kata kerja konkret + hasil spesifik (mis. 'Kirim invoice dalam 2 klik').
- Jangan pakai em-dash atau en-dash di teks UI (judul, tombol, label, body). Ganti dengan: tanda hubung biasa, koma, titik dua, kurung, atau pecah jadi dua kalimat.
- Jangan pakai Lorem Ipsum, nama generik (John Doe), avatar inisial, atau angka palsu yang terlalu presisi (99,99%, 10k+). Ganti dengan: data dummy realistis dan beragam sesuai pengguna proyek; angka di halaman publik hanya dari data asli.
- Jangan membuat testimoni karangan, logo 'Dipercaya oleh' tanpa kerja sama nyata, atau statistik pengguna fiktif. Ganti dengan: bukti nyata (nama lengkap, peran, link) atau hilangkan section itu sampai datanya ada.

#### Animasi
- Jangan menambah fade/slide-up di setiap section saat scroll. Ganti dengan: konten tampil langsung; maksimal satu momen animasi per halaman yang menjelaskan hierarki atau memberi umpan balik.
- Jangan memaksakan animasi ke semua pengguna. Ganti dengan: setiap animasi punya fallback prefers-reduced-motion yang tampil statis atau instan.
- Jangan pakai transition-all, efek bounce/elastic, atau animasi width/height/top. Ganti dengan: animasikan transform dan opacity, 150-300ms untuk interaksi, dengan satu easing yang konsisten.
- Jangan memberi efek hover (naik, membesar, glow) pada kartu atau elemen yang tidak bisa diklik. Ganti dengan: hover dan :active hanya pada elemen interaktif, dengan umpan balik yang jelas tapi halus.

#### State & Interaksi
- Jangan hanya mendesain kondisi ideal saat data lengkap. Ganti dengan: setiap komponen interaktif punya state hover, focus yang terlihat, active, disabled, loading, empty, dan error.
- Jangan menampilkan 'Tidak ada data' atau ilustrasi kosong saja. Ganti dengan: judul, satu kalimat konteks, dan satu tombol untuk langkah berikutnya.
- Jangan pakai spinner layar penuh atau skeleton untuk konten yang statis. Ganti dengan: render konten statis langsung; skeleton hanya untuk data yang dimuat, ukurannya sama dengan konten akhir agar tidak ada layout shift.

## Aturan Kerja Agent

- Baca kode terkait sebelum mengubah. Jangan mengubah kode di luar lingkup tugas.
- Cara kerja agent: Baca file terkait sebelum mengubah; untuk perubahan besar tulis rencana singkat lalu tunggu persetujuan; buat perubahan kecil dan fokus; jangan refactor/rename kode yang tidak diminta; ikuti pola kode yang sudah ada; bertanya bila kebutuhan ambigu atau aksi bersifat merusak.
- Keamanan Git: Dilarang git commit/push kecuali diminta eksplisit; dilarang force push, reset --hard, menghapus branch, atau menulis ulang history; jangan commit file .env/secret; laporkan daftar file yang berubah di akhir.
- Verifikasi sebelum selesai: Sebelum menyatakan selesai jalankan typecheck/lint/test yang relevan sesuai perintah proyek; laporkan apa yang dijalankan dan hasilnya; jangan mengklaim berhasil tanpa menjalankan; tambah/ubah test saat mengubah logika.
- Di akhir tugas, laporkan ringkas apa yang diubah dan apa yang sudah diverifikasi.

## Keamanan & Data

- Keamanan aplikasi: Secret hanya di environment variable, tidak pernah dikirim ke client atau di-log; validasi semua input di server; cek otorisasi di server untuk setiap aksi; query terparameter; jangan percaya data dari client (harga, role, user id).

## Larangan

- Jangan membuat abstraksi, lapisan, atau file pembantu untuk satu pemakaian. Ganti dengan: kode langsung di tempat dipakai, dipecah hanya bila dipakai di 2+ tempat atau file terlalu panjang.
- Jangan menambah library bila fitur bisa dibuat dengan bawaan stack. Ganti dengan: library hanya untuk kebutuhan nyata (mis. grafik, scan barcode, PDF) dan sebut alasannya.
- Jangan meninggalkan TODO, kode mati, data mock di jalur produksi, console.log debug, atau fungsi palsu yang selalu berhasil. Ganti dengan: fitur jalan sungguhan atau tidak dibuat sama sekali.
- Jangan menelan error (try/catch kosong, error disembunyikan). Ganti dengan: pesan error yang jelas ke user dan log di server.
- Jangan memakai tipe longgar (any, unknown tanpa dicek) atau mematikan aturan lint/typecheck. Ganti dengan: tipe eksplisit untuk data utama.
- Jangan menulis komentar yang mengulang isi kode. Ganti dengan: komentar hanya untuk alasan bisnis atau keputusan yang tidak terlihat dari kode.
- Jangan menyalin blok kode yang sama ke banyak tempat. Ganti dengan: satu fungsi bersama bila logikanya memang sama.
- Jangan menambah fitur, halaman, atau tombol yang tidak ada di PRD atau permintaan user. Ganti dengan: kerjakan cakupan yang diminta saja, usulan ditulis sebagai catatan.
- Jangan mengganti tech stack atau database yang sudah ditetapkan. Ganti dengan: pakai stack di dokumen proyek, tanya dulu bila benar-benar perlu berubah.

## README

- Isi README: satu kalimat apa aplikasinya, screenshot asli, fitur utama, cara menjalankan lokal 3-5 langkah, daftar variabel lingkungan dari .env.example, dan cara deploy.
- Jangan memakai emoji di judul atau daftar, deretan badge, kalimat 'Built with love', atau klaim 'production-ready', 'enterprise-grade', 'blazing fast'.
- Jangan mencantumkan fitur, perintah, atau screenshot yang tidak ada di proyek.

## Definition of Done

- [ ] Fitur sesuai Bab 2 dan aturan Bab 6 PRD, tanpa fitur tambahan
- [ ] Typecheck, lint, dan test yang relevan sudah dijalankan dan lolos
- [ ] Tampilan rapi di HP dan laptop
- [ ] Tidak ada TODO, console.log debug, atau data mock di jalur produksi
- [ ] Tidak ada kunci rahasia di kode
- [ ] Laporan singkat: file yang berubah dan hasil verifikasi
