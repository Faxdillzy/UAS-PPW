<?php
define('BASE_URL', '../');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$judul_halaman = 'Detail Barang';

$id = (int)($_GET['id'] ?? 0);
$stmt = $koneksi->prepare("
    SELECT i.*, k.nama_kategori, k.icon FROM inventaris i
    JOIN kategori k ON k.id_kategori = i.id_kategori
    WHERE i.id_inventaris = :id
");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();

if (!$item) {
    $_SESSION['toast_pesan'] = 'Data barang tidak ditemukan.';
    $_SESSION['toast_tipe']  = 'error';
    header('Location: inventaris.php');
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

        <div class="content-body">

            <div class="page-heading">
                <h2>Detail Barang 🔍</h2>
                <ul class="breadcrumb-custom">
                    <li><a href="dashboard.php">Beranda</a></li>
                    <li><a href="inventaris.php">Data Inventaris</a></li>
                    <li>Detail Barang</li>
                </ul>
            </div>

            <div class="row g-3">
                <div class="col-lg-4">
                    <div class="glass-card p-4 text-center">
                        <?php if (!empty($item['foto_barang'])): ?>
                            <img src="../uploads/<?= bersihkan($item['foto_barang']) ?>" class="w-100 rounded-4 mb-3" alt="" style="max-height:220px; object-fit:cover;">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center rounded-4 mb-3" style="height:180px; background:var(--clr-bg-secondary);">
                                <i class="fa-solid <?= bersihkan($item['icon'] ?: 'fa-box') ?>" style="font-size:56px; color:var(--clr-primary);"></i>
                            </div>
                        <?php endif; ?>
                        <h5 class="fw-bold mb-1"><?= bersihkan($item['nama_barang']) ?></h5>
                        <div class="text-muted small mb-2"><?= bersihkan($item['kode_inventaris']) ?></div>
                        <?= badgeKondisi($item['kondisi_barang']) ?>

                        <div class="d-flex gap-2 mt-4">
                            <a href="edit.php?id=<?= $item['id_inventaris'] ?>" class="btn btn-warning flex-fill"><i class="fa-solid fa-pen"></i> Edit</a>
                            <a href="../actions/hapus.php?id=<?= $item['id_inventaris'] ?>" class="btn btn-danger flex-fill btn-hapus-konfirmasi" data-nama="<?= bersihkan($item['nama_barang']) ?>"><i class="fa-solid fa-trash"></i> Hapus</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="glass-card p-4">
                        <h6 class="fw-bold mb-3">Informasi Barang</h6>
                        <table class="table table-borderless mb-0">
                            <tbody>
                            <tr><td class="text-muted" style="width:220px;">Kode Inventaris</td><td class="fw-semibold"><?= bersihkan($item['kode_inventaris']) ?></td></tr>
                            <tr><td class="text-muted">Nama Barang</td><td class="fw-semibold"><?= bersihkan($item['nama_barang']) ?></td></tr>
                            <tr><td class="text-muted">Kategori</td><td><?= bersihkan($item['nama_kategori']) ?></td></tr>
                            <tr><td class="text-muted">Jumlah Barang</td><td><?= (int)$item['jumlah_barang'] ?> unit</td></tr>
                            <tr><td class="text-muted">Kondisi Barang</td><td><?= badgeKondisi($item['kondisi_barang']) ?></td></tr>
                            <tr><td class="text-muted">Lokasi Penyimpanan</td><td><?= bersihkan($item['lokasi_penyimpanan']) ?></td></tr>
                            <tr><td class="text-muted">Tanggal Masuk</td><td><?= formatTanggal($item['tanggal_masuk']) ?></td></tr>
                            <tr><td class="text-muted">Keterangan</td><td><?= nl2br(bersihkan($item['keterangan'] ?? '-')) ?></td></tr>
                            <tr><td class="text-muted">Terakhir Diperbarui</td><td><?= date('d/m/Y H:i', strtotime($item['updated_at'])) ?></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
