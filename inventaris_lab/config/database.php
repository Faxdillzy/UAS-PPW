<?php
/**
 * =====================================================
 * KONFIGURASI DATABASE
 * Sistem Inventaris Laboratorium Komputer STTI NIIT
 * =====================================================
 * Menggunakan PDO (PHP Data Objects) agar aman dari SQL Injection
 * dan mendukung prepared statement.
 */

// Konfigurasi koneksi database (sesuaikan dengan XAMPP Anda)
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_inventaris_lab');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $koneksi = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
