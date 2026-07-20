<?php
define('BASE_URL', '../');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$judul_halaman = 'Edit Barang';

$id = (int)($_GET['id'] ?? 0);
$stmt = $koneksi->prepare("SELECT * FROM inventaris WHERE id_inventaris = :id");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch();

if (!$item) {
    $_SESSION['toast_pesan'] = 'Data barang tidak ditemukan.';
    $_SESSION['toast_tipe']  = 'error';
    header('Location: inventaris.php');
    exit;
}

$daftarKategori = $koneksi->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

        <div class="content-body">

            <div class="page-heading">
                <h2>Edit Barang ✏️</h2>
                <ul class="breadcrumb-custom">
                    <li><a href="dashboard.php">Beranda</a></li>
                    <li><a href="inventaris.php">Data Inventaris</a></li>
                    <li>Edit Barang</li>
                </ul>
            </div>

            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="glass-card p-4">
                        <form action="../actions/update.php" method="POST" enctype="multipart/form-data" id="formEdit" class="needs-validation" data-loading-btn novalidate>
                            <input type="hidden" name="id_inventaris" value="<?= $item['id_inventaris'] ?>">
                            <input type="hidden" name="foto_lama" value="<?= bersihkan($item['foto_barang'] ?? '') ?>">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="kode_inventaris" value="<?= bersihkan($item['kode_inventaris']) ?>" required>
                                        <label><i class="fa-solid fa-barcode me-1"></i> Kode Inventaris</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="nama_barang" value="<?= bersihkan($item['nama_barang']) ?>" required>
                                        <label><i class="fa-solid fa-tag me-1"></i> Nama Barang</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" name="id_kategori" required>
                                            <?php foreach ($daftarKategori as $kat): ?>
                                                <option value="<?= $kat['id_kategori'] ?>" <?= $kat['id_kategori'] == $item['id_kategori'] ? 'selected' : '' ?>>
                                                    <?= bersihkan($kat['nama_kategori']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <label><i class="fa-solid fa-layer-group me-1"></i> Kategori Barang</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" min="1" class="form-control" name="jumlah_barang" value="<?= (int)$item['jumlah_barang'] ?>" required>
                                        <label><i class="fa-solid fa-cubes me-1"></i> Jumlah Barang</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" name="kondisi_barang" required>
                                            <?php foreach (['Baik', 'Rusak', 'Perbaikan'] as $k): ?>
                                                <option value="<?= $k ?>" <?= $item['kondisi_barang'] === $k ? 'selected' : '' ?>><?= $k ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <label><i class="fa-solid fa-heart-pulse me-1"></i> Kondisi Barang</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" name="lokasi_penyimpanan" value="<?= bersihkan($item['lokasi_penyimpanan']) ?>" required>
                                        <label><i class="fa-solid fa-location-dot me-1"></i> Lokasi Penyimpanan</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="date" class="form-control" name="tanggal_masuk" value="<?= bersihkan($item['tanggal_masuk']) ?>" required>
                                        <label><i class="fa-solid fa-calendar-days me-1"></i> Tanggal Masuk</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" name="keterangan" style="height:90px"><?= bersihkan($item['keterangan'] ?? '') ?></textarea>
                                        <label><i class="fa-solid fa-note-sticky me-1"></i> Keterangan (Opsional)</label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-floppy-disk me-1"></i> Update Data</button>
                                <a href="inventaris.php" class="btn btn-outline-secondary px-4">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="glass-card p-4">
                        <h6 class="fw-bold mb-3"><i class="fa-solid fa-image me-1"></i> Foto Barang</h6>
                        <label for="inputFotoBarang" class="upload-box d-block">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <div class="fw-semibold small">Klik untuk ganti foto</div>
                            <div class="text-muted" style="font-size:12px;">Kosongkan jika tidak ingin mengubah foto.</div>
                        </label>
                        <input type="file" id="inputFotoBarang" name="foto_barang" form="formEdit" accept="image/*" class="d-none">
                        <img id="previewGambar" src="<?= !empty($item['foto_barang']) ? '../uploads/' . bersihkan($item['foto_barang']) : '' ?>"
                             alt="Preview" style="<?= !empty($item['foto_barang']) ? 'display:block;' : '' ?>">
                    </div>
                </div>
            </div>

        </div>

        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
