CREATE DATABASE IF NOT EXISTS anon_db;
USE anon_db;

-- 1. Struktur Tabel untuk Pesan Masuk
CREATE TABLE IF NOT EXISTS `pesan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_pengirim` VARCHAR(50) DEFAULT 'Pengirim Misterius',
  `isi_pesan` TEXT NOT NULL,
  `hari` VARCHAR(15) NOT NULL,
  `tanggal` DATE NOT NULL,
  `jam` TIME NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Struktur Tabel untuk Admin (Bintang)
CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Insert Akun Admin Default
-- Username: bintang | Password: password123 (Sudah di-hash dengan bcrypt agar aman/profesional)
INSERT INTO `admin` (`username`, `password`) VALUES
('bintang', '$2y$10$m68vSg9aH2v3XyE6Gk8ZWevP6pX1Tym2L6M7G1U6v0h7yE1k5S2mq')
ON DUPLICATE KEY UPDATE `username`=`username`;