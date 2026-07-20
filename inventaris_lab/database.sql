-- =====================================================
-- DATABASE: db_inventaris_lab
-- Sistem Inventaris Laboratorium Komputer STTI NIIT
-- =====================================================

CREATE DATABASE IF NOT EXISTS db_inventaris_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_inventaris_lab;

-- =====================================================
-- TABEL: admin
-- =====================================================
CREATE TABLE admin (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    foto VARCHAR(255) DEFAULT 'default-avatar.png',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Password default: admin123 (sudah di-hash menggunakan password_hash bcrypt)
INSERT INTO admin (username, password, nama_lengkap) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator Laboratorium');
-- NOTE: hash di atas adalah contoh untuk password "password". Silakan generate ulang
-- dengan password_hash('admin123', PASSWORD_BCRYPT) melalui file tools/generate_hash.php

-- =====================================================
-- TABEL: kategori
-- =====================================================
CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL UNIQUE,
    icon VARCHAR(50) DEFAULT 'fa-box'
) ENGINE=InnoDB;

INSERT INTO kategori (nama_kategori, icon) VALUES
('Komputer', 'fa-desktop'),
('Monitor', 'fa-tv'),
('Keyboard', 'fa-keyboard'),
('Mouse', 'fa-mouse'),
('Printer', 'fa-print'),
('Proyektor', 'fa-video'),
('Perangkat Jaringan', 'fa-network-wired'),
('Perangkat Pendukung', 'fa-plug');

-- =====================================================
-- TABEL: inventaris
-- =====================================================
CREATE TABLE inventaris (
    id_inventaris INT AUTO_INCREMENT PRIMARY KEY,
    kode_inventaris VARCHAR(30) NOT NULL UNIQUE,
    nama_barang VARCHAR(100) NOT NULL,
    id_kategori INT NOT NULL,
    jumlah_barang INT NOT NULL DEFAULT 1,
    kondisi_barang ENUM('Baik','Rusak','Perbaikan') NOT NULL DEFAULT 'Baik',
    lokasi_penyimpanan VARCHAR(100) NOT NULL,
    foto_barang VARCHAR(255) DEFAULT NULL,
    keterangan TEXT DEFAULT NULL,
    tanggal_masuk DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO inventaris (kode_inventaris, nama_barang, id_kategori, jumlah_barang, kondisi_barang, lokasi_penyimpanan, tanggal_masuk) VALUES
('INV-0001', 'PC Rakitan Core i5 Gen 10', 1, 20, 'Baik', 'Lab Komputer 1', '2024-01-10'),
('INV-0002', 'Monitor LG 19 Inch', 2, 20, 'Baik', 'Lab Komputer 1', '2024-01-10'),
('INV-0003', 'Keyboard Logitech K120', 3, 25, 'Baik', 'Lab Komputer 1', '2024-01-10'),
('INV-0004', 'Mouse Logitech B100', 4, 22, 'Rusak', 'Lab Komputer 1', '2024-01-10'),
('INV-0005', 'Printer Epson L3110', 5, 2, 'Baik', 'Ruang Admin', '2024-02-15'),
('INV-0006', 'Proyektor Epson EB-X05', 6, 3, 'Baik', 'Lab Komputer 2', '2024-03-01'),
('INV-0007', 'Switch Hub TP-Link 24 Port', 7, 4, 'Rusak', 'Ruang Server', '2024-03-20'),
('INV-0008', 'Stabilizer 1000VA', 8, 10, 'Baik', 'Lab Komputer 2', '2024-04-05'),
('INV-0009', 'PC Rakitan Core i3 Gen 9', 1, 15, 'Perbaikan', 'Lab Komputer 2', '2023-11-01'),
('INV-0010', 'Monitor Samsung 21 Inch', 2, 15, 'Baik', 'Lab Komputer 2', '2023-11-01');

-- =====================================================
-- TABEL: log_aktivitas (riwayat aktivitas admin)
-- =====================================================
CREATE TABLE log_aktivitas (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_admin INT NOT NULL,
    aktivitas VARCHAR(255) NOT NULL,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_admin) REFERENCES admin(id_admin) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO log_aktivitas (id_admin, aktivitas) VALUES
(1, 'Login ke sistem'),
(1, 'Menambahkan data inventaris baru: PC Rakitan Core i5 Gen 10');
