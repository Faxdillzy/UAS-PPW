<?php
define('BASE_URL', '../');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$judul_halaman = 'Laporan';

$dariTanggal = $_GET['dari'] ?? date('Y-m-01');
$sampaiTanggal = $_GET['sampai'] ?? date('Y-m-d');

$stmt = $koneksi->prepare("
    SELECT i.*, k.nama_kategori FROM inventaris i
    JOIN kategori k ON k.id_kategori = i.id_kategori
    WHERE i.tanggal_masuk BETWEEN :dari AND :sampai
    ORDER BY i.tanggal_masuk ASC
");
$stmt->execute([':dari' => $dariTanggal, ':sampai' => $sampaiTanggal]);
$dataLaporan = $stmt->fetchAll();

$totalUnit = array_sum(array_column($dataLaporan, 'jumlah_barang'));
$totalBaik = array_sum(array_column(array_filter($dataLaporan, fn($d) => $d['kondisi_barang'] === 'Baik'), 'jumlah_barang'));
$totalRusak = array_sum(array_column(array_filter($dataLaporan, fn($d) => $d['kondisi_barang'] === 'Rusak'), 'jumlah_barang'));
$totalPerbaikan = array_sum(array_column(array_filter($dataLaporan, fn($d) => $d['kondisi_barang'] === 'Perbaikan'), 'jumlah_barang'));

require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

        <div class="content-body">

            <div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-2">
                <div>
                    <h2>Laporan Inventaris 📄</h2>
                    <ul class="breadcrumb-custom">
                        <li><a href="dashboard.php">Beranda</a></li>
                        <li>Laporan</li>
                    </ul>
                </div>
            </div>

            <div class="glass-card p-4 mb-3 no-print">
                <form method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Dari Tanggal</label>
                        <input type="date" name="dari" class="form-control" value="<?= bersihkan($dariTanggal) ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Sampai Tanggal</label>
                        <input type="date" name="sampai" class="form-control" value="<?= bersihkan($sampaiTanggal) ?>">
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill"><i class="fa-solid fa-filter"></i> Terapkan</button>
                        <button type="button" onclick="window.print()" class="btn btn-outline-secondary"><i class="fa-solid fa-print"></i></button>
                        <a href="../actions/export_excel.php?<?= http_build_query($_GET) ?>" class="btn btn-success"><i class="fa-solid fa-file-excel"></i></a>
                        <a href="../actions/export_pdf.php?<?= http_build_query($_GET) ?>" target="_blank" class="btn btn-danger"><i class="fa-solid fa-file-pdf"></i></a>
                    </div>
                </form>
            </div>

            <div class="glass-card p-4">
                <div class="text-center mb-4 d-none d-print-block">
                    <h4 class="fw-bold">LAPORAN INVENTARIS LABORATORIUM KOMPUTER STTI NIIT</h4>
                    <div class="text-muted">Periode: <?= formatTanggal($dariTanggal) ?> — <?= formatTanggal($sampaiTanggal) ?></div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="text-center p-3 rounded-4" style="background:var(--clr-bg-secondary);">
                            <div class="fw-bold fs-4"><?= $totalUnit ?></div>
                            <div class="text-muted small">Total Unit</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-center p-3 rounded-4" style="background:var(--clr-bg-secondary);">
                            <div class="fw-bold fs-4 text-success"><?= $totalBaik ?></div>
                            <div class="text-muted small">Kondisi Baik</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-center p-3 rounded-4" style="background:var(--clr-bg-secondary);">
                            <div class="fw-bold fs-4 text-danger"><?= $totalRusak ?></div>
                            <div class="text-muted small">Kondisi Rusak</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="text-center p-3 rounded-4" style="background:var(--clr-bg-secondary);">
                            <div class="fw-bold fs-4 text-warning"><?= $totalPerbaikan ?></div>
                            <div class="text-muted small">Dalam Perbaikan</div>
                        </div>
                    </div>
                </div>

                <?php if (empty($dataLaporan)): ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-file-circle-xmark"></i>
                        <h5>Tidak Ada Data</h5>
                        <p>Tidak ada data inventaris pada rentang tanggal ini.</p>
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                        <tr><th>No</th><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Jumlah</th><th>Kondisi</th><th>Lokasi</th><th>Tanggal Masuk</th></tr>
                        </thead>
                        <tbody>
                        <?php $no = 1; foreach ($dataLaporan as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= bersihkan($item['kode_inventaris']) ?></td>
                                <td><?= bersihkan($item['nama_barang']) ?></td>
                                <td><?= bersihkan($item['nama_kategori']) ?></td>
                                <td><?= (int)$item['jumlah_barang'] ?></td>
                                <td><?= badgeKondisi($item['kondisi_barang']) ?></td>
                                <td><?= bersihkan($item['lokasi_penyimpanan']) ?></td>
                                <td><?= formatTanggal($item['tanggal_masuk']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>

        </div>

        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
