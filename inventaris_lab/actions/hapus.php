<?php
session_start();
define('BASE_URL', '../');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $koneksi->prepare("SELECT * FROM inventaris WHERE id_inventaris = :id");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();

if ($item) {
    // Hapus foto fisik jika ada
    if (!empty($item['foto_barang']) && file_exists(__DIR__ . '/../uploads/' . $item['foto_barang'])) {
        unlink(__DIR__ . '/../uploads/' . $item['foto_barang']);
    }

    $hapus = $koneksi->prepare("DELETE FROM inventaris WHERE id_inventaris = :id");
    $hapus->execute([':id' => $id]);

    catatAktivitas($koneksi, $_SESSION['id_admin'], "Menghapus data inventaris: {$item['nama_barang']}");

    $_SESSION['toast_pesan'] = 'Data barang berhasil dihapus!';
    $_SESSION['toast_tipe']  = 'success';
} else {
    $_SESSION['toast_pesan'] = 'Data tidak ditemukan.';
    $_SESSION['toast_tipe']  = 'error';
}

header('Location: ../pages/inventaris.php');
exit;
