<?php
session_start();
define('BASE_URL', '../');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// ---------- FILTER (mendukung filter dari halaman inventaris ATAU rentang tanggal dari laporan) ----------
$filterKondisi  = $_GET['kondisi'] ?? '';
$filterKategori = $_GET['kategori'] ?? '';
$dari    = $_GET['dari'] ?? '';
$sampai  = $_GET['sampai'] ?? '';

$sql = "SELECT i.*, k.nama_kategori FROM inventaris i JOIN kategori k ON k.id_kategori = i.id_kategori WHERE 1=1";
$params = [];

if ($filterKondisi !== '') { $sql .= " AND i.kondisi_barang = :kondisi"; $params[':kondisi'] = $filterKondisi; }
if ($filterKategori !== '') { $sql .= " AND i.id_kategori = :kategori"; $params[':kategori'] = $filterKategori; }
if ($dari !== '' && $sampai !== '') { $sql .= " AND i.tanggal_masuk BETWEEN :dari AND :sampai"; $params[':dari'] = $dari; $params[':sampai'] = $sampai; }

$sql .= " ORDER BY i.id_inventaris ASC";

$stmt = $koneksi->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll();

$namaFile = 'Data_Inventaris_Lab_STTI_NIIT_' . date('Y-m-d') . '.xls';

header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $namaFile . '"');
header('Pragma: no-cache');
header('Expires: 0');

echo "\xEF\xBB\xBF"; // BOM agar karakter UTF-8 terbaca benar oleh Excel
?>
<table border="1">
    <thead>
    <tr style="background:#2563EB;color:#fff;font-weight:bold;">
        <th>No</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th>
        <th>Jumlah</th><th>Kondisi</th><th>Lokasi</th><th>Tanggal Masuk</th><th>Keterangan</th>
    </tr>
    </thead>
    <tbody>
    <?php $no = 1; foreach ($data as $item): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($item['kode_inventaris']) ?></td>
            <td><?= htmlspecialchars($item['nama_barang']) ?></td>
            <td><?= htmlspecialchars($item['nama_kategori']) ?></td>
            <td><?= (int)$item['jumlah_barang'] ?></td>
            <td><?= htmlspecialchars($item['kondisi_barang']) ?></td>
            <td><?= htmlspecialchars($item['lokasi_penyimpanan']) ?></td>
            <td><?= htmlspecialchars($item['tanggal_masuk']) ?></td>
            <td><?= htmlspecialchars($item['keterangan'] ?? '') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
