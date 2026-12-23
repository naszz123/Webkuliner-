-- Skema database Kuliner.
-- Buat database lebih dulu, lalu impor berkas ini:
--   CREATE DATABASE kuliner CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
--   mysql -u USER -p kuliner < database/schema.sql
-- Setelah itu buat akun admin lewat perintah seed:
--   php database/seed_admin.php admin@contoh.test "password-awal"

CREATE TABLE IF NOT EXISTS admin (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS login_percobaan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL,
  ip VARCHAR(45) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_login_email_waktu (email, created_at),
  INDEX idx_login_ip_waktu (ip, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS produk (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  deskripsi TEXT NOT NULL,
  kategori ENUM('makanan','minuman') NOT NULL DEFAULT 'makanan',
  harga INT UNSIGNED NOT NULL,
  foto VARCHAR(255) NOT NULL,
  ukuran_foto_asli_kb INT UNSIGNED NOT NULL DEFAULT 0,
  ukuran_foto_kompres_kb INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_produk_kategori (kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS kode_promo (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(30) NOT NULL UNIQUE,
  persen TINYINT UNSIGNED NOT NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pesanan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_pesanan VARCHAR(20) NOT NULL UNIQUE,
  nama_pembeli VARCHAR(100) NOT NULL,
  no_hp VARCHAR(15) NOT NULL,
  metode_pesan ENUM('ambil_ke_tempat','antar_ke_rumah') NOT NULL,
  alamat TEXT NULL,
  catatan TEXT NULL,
  kode_promo VARCHAR(30) NULL,
  diskon INT UNSIGNED NOT NULL DEFAULT 0,
  total INT UNSIGNED NOT NULL,
  status ENUM('baru','diproses','selesai') NOT NULL DEFAULT 'baru',
  sudah_dilihat TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_pesanan_status (status, sudah_dilihat),
  INDEX idx_pesanan_waktu (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS pesanan_item (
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

CREATE TABLE IF NOT EXISTS transaksi (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kode_transaksi VARCHAR(20) NOT NULL UNIQUE,
  pesanan_id INT UNSIGNED NULL UNIQUE,
  total INT UNSIGNED NOT NULL,
  metode_bayar ENUM('tunai','debit','qris') NOT NULL,
  catatan TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_transaksi_waktu (created_at),
  CONSTRAINT fk_transaksi_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ulasan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_pengulas VARCHAR(100) NOT NULL,
  bintang TINYINT UNSIGNED NOT NULL DEFAULT 5,
  isi TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ulasan_waktu (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ulasan_media (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ulasan_id INT UNSIGNED NOT NULL,
  jenis ENUM('foto','video') NOT NULL,
  path VARCHAR(255) NOT NULL,
  ukuran_asli_kb INT UNSIGNED NOT NULL,
  ukuran_kompres_kb INT UNSIGNED NOT NULL,
  durasi_detik TINYINT UNSIGNED NULL,
  CONSTRAINT fk_media_ulasan FOREIGN KEY (ulasan_id) REFERENCES ulasan(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Pengaturan usaha dari menu Pengaturan admin. Nilai awal diambil dari .env bila baris belum ada.
CREATE TABLE IF NOT EXISTS pengaturan (
  kunci VARCHAR(50) NOT NULL PRIMARY KEY,
  nilai TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Pembatas laju pengiriman form ulasan per IP.
CREATE TABLE IF NOT EXISTS ulasan_percobaan (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip VARCHAR(45) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ulasan_percobaan_ip_waktu (ip, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
