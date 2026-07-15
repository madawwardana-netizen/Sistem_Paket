-- ============================================
-- SCRIPT DATABASE SISTEM PENGANTARAN PAKET
-- Jalankan script ini di PhpMyAdmin
-- ============================================

-- Buat database
CREATE DATABASE IF NOT EXISTS db_paket;
USE db_paket;

-- ============================================
-- TABEL USERS (untuk login admin dan kurir)
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'kurir') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL KURIR (untuk menyimpan data kurir)
-- ============================================
CREATE TABLE IF NOT EXISTS kurir (
    id_kurir INT PRIMARY KEY AUTO_INCREMENT,
    id_user INT NOT NULL,
    kendaraan VARCHAR(50) NOT NULL,
    plat_nomor VARCHAR(20) UNIQUE NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL PAKET (untuk menyimpan data paket)
-- ============================================
CREATE TABLE IF NOT EXISTS paket (
    id_paket INT PRIMARY KEY AUTO_INCREMENT,
    nama_penerima VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    no_hp_penerima VARCHAR(15) NOT NULL,
    berat DECIMAL(5,2) NOT NULL,
    status ENUM('pending', 'diantar', 'terkirim', 'gagal') DEFAULT 'pending',
    id_kurir INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kurir) REFERENCES kurir(id_kurir) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL PENGIRIMAN (untuk riwayat pengiriman)
-- ============================================
CREATE TABLE IF NOT EXISTS pengiriman (
    id_pengiriman INT PRIMARY KEY AUTO_INCREMENT,
    id_paket INT NOT NULL,
    status ENUM('pending', 'diantar', 'terkirim', 'gagal') NOT NULL,
    keterangan TEXT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_paket) REFERENCES paket(id_paket) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABEL BUKTI PENGIRIMAN (untuk foto bukti)
-- ============================================
CREATE TABLE IF NOT EXISTS bukti_pengiriman (
    id_bukti INT PRIMARY KEY AUTO_INCREMENT,
    id_paket INT NOT NULL,
    foto VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_paket) REFERENCES paket(id_paket) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INSERT DATA AWAL (USER ADMIN DAN KURIR)
-- ============================================

-- Insert user admin
INSERT INTO users (nama, username, password, role) 
VALUES ('Administrator', 'admin', SHA2('admin123', 256), 'admin');

-- Insert user kurir
INSERT INTO users (nama, username, password, role) 
VALUES ('Ahmad Iqbal', 'kurir1', SHA2('kurir123', 256), 'kurir');

INSERT INTO users (nama, username, password, role) 
VALUES ('Budi Santoso', 'kurir2', SHA2('kurir123', 256), 'kurir');

-- Insert data kurir
INSERT INTO kurir (id_user, kendaraan, plat_nomor) 
VALUES (2, 'Motorcycle', 'AB 1234 CD');

INSERT INTO kurir (id_user, kendaraan, plat_nomor) 
VALUES (3, 'Car', 'AB 5678 CD');

-- Insert data paket contoh
INSERT INTO paket (nama_penerima, alamat, no_hp_penerima, berat, status, id_kurir)
VALUES ('Siti Nurhaliza', 'Jl. Merdeka No. 123, Jakarta', '081234567890', 2.5, 'pending', NULL);

INSERT INTO paket (nama_penerima, alamat, no_hp_penerima, berat, status, id_kurir)
VALUES ('Rudi Hartono', 'Jl. Sudirman No. 456, Bandung', '082987654321', 1.8, 'diantar', 1);

-- ============================================
-- TAMBAHKAN INDEX UNTUK PERFORMA QUERY
-- ============================================
CREATE INDEX idx_username ON users(username);
CREATE INDEX idx_role ON users(role);
CREATE INDEX idx_id_kurir ON paket(id_kurir);
CREATE INDEX idx_status_paket ON paket(status);
CREATE INDEX idx_id_paket ON pengiriman(id_paket);
