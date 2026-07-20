<?php
/**
 * =====================================================
 * UTILITY: GENERATE PASSWORD HASH
 * =====================================================
 * Gunakan file ini SEKALI SAJA untuk membuat hash password admin,
 * lalu update kolom `password` pada tabel `admin` di database.sql
 * atau langsung melalui phpMyAdmin.
 *
 * Cara pakai:
 * 1. Jalankan di browser: http://localhost/inventaris_lab/tools/generate_hash.php?password=admin123
 * 2. Salin hash yang dihasilkan.
 * 3. Update query: UPDATE admin SET password = 'HASIL_HASH' WHERE username = 'admin';
 * 4. HAPUS atau pindahkan file ini setelah selesai digunakan (untuk keamanan produksi).
 */

$password = $_GET['password'] ?? 'admin123';
$hash = password_hash($password, PASSWORD_BCRYPT);

echo "<h3>Generator Hash Password</h3>";
echo "<p>Password asli: <b>" . htmlspecialchars($password) . "</b></p>";
echo "<p>Hash Bcrypt:</p>";
echo "<textarea rows='3' cols='80' readonly>" . htmlspecialchars($hash) . "</textarea>";
echo "<p>Query SQL siap pakai:</p>";
echo "<textarea rows='3' cols='80' readonly>UPDATE admin SET password = '" . htmlspecialchars($hash) . "' WHERE username = 'admin';</textarea>";
