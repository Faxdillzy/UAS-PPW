<?php
define('BASE_URL', '../');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$judul_halaman = 'Tambah Barang';
$daftarKategori = $koneksi->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
$kodeOtomatis = generateKodeInventaris($koneksi);

require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

        <div class="content-body">

            <div class="page-heading">
                <h2>Tambah Barang ➕</h2>
                <ul class="breadcrumb-custom">
                    <li><a href="dashboard.php">Beranda</a></li>
                    <li><a href="inventaris.php">Data Inventaris</a></li>
                    <li>Tambah Barang</li>
                </ul>
            </div>

            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="glass-card p-4">
                        <form action="../actions/simpan.php" method="POST" enctype="multipart/form-data" id="formTambah" class="needs-validation" data-loading-btn novalidate>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="kode_inventaris" name="kode_inventaris" value="<?= bersihkan($kodeOtomatis) ?>" required>
                                        <label for="kode_inventaris"><i class="fa-solid fa-barcode me-1"></i> Kode Inventaris</label>
                                        <div class="invalid-feedback">Kode inventaris wajib diisi.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Nama Barang" required>
                                        <label for="nama_barang"><i class="fa-solid fa-tag me-1"></i> Nama Barang</label>
                                        <div class="invalid-feedback">Nama barang wajib diisi.</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" id="id_kategori" name="id_kategori" required>
                                            <option value="" selected disabled>Pilih Kategori</option>
                                            <?php foreach ($daftarKategori as $kat): ?>
                                                <option value="<?= $kat['id_kategori'] ?>"><?= bersihkan($kat['nama_kategori']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <label for="id_kategori"><i class="fa-solid fa-layer-group me-1"></i> Kategori Barang</label>
                                        <div class="invalid-feedback">Silakan pilih kategori.</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="number" min="1" class="form-control" id="jumlah_barang" name="jumlah_barang" placeholder="Jumlah" required>
                                        <label for="jumlah_barang"><i class="fa-solid fa-cubes me-1"></i> Jumlah Barang</label>
                                        <div class="invalid-feedback">Jumlah barang wajib diisi (minimal 1).</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select" id="kondisi_barang" name="kondisi_barang" required>
                                            <option value="Baik" selected>Baik</option>
                                            <option value="Rusak">Rusak</option>
                                            <option value="Perbaikan">Perbaikan</option>
                                        </select>
                                        <label for="kondisi_barang"><i class="fa-solid fa-heart-pulse me-1"></i> Kondisi Barang</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="lokasi_penyimpanan" name="lokasi_penyimpanan" placeholder="Lokasi" required>
                                        <label for="lokasi_penyimpanan"><i class="fa-solid fa-location-dot me-1"></i> Lokasi Penyimpanan</label>
                                        <div class="invalid-feedback">Lokasi penyimpanan wajib diisi.</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" value="<?= date('Y-m-d') ?>" required>
                                        <label for="tanggal_masuk"><i class="fa-solid fa-calendar-days me-1"></i> Tanggal Masuk</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="keterangan" name="keterangan" placeholder="Keterangan" style="height:90px"></textarea>
                                        <label for="keterangan"><i class="fa-solid fa-note-sticky me-1"></i> Keterangan (Opsional)</label>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-primary px-4"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Data</button>
                                <a href="inventaris.php" class="btn btn-outline-secondary px-4">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Upload Foto -->
                <div class="col-lg-4">
                    <div class="glass-card p-4">
                        <h6 class="fw-bold mb-3"><i class="fa-solid fa-image me-1"></i> Foto Barang</h6>
                        <label for="inputFotoBarang" class="upload-box d-block">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <div class="fw-semibold small">Klik untuk unggah foto</div>
                            <div class="text-muted" style="font-size:12px;">Format JPG, PNG. Maks 2MB.</div>
                        </label>
                        <input type="file" id="inputFotoBarang" name="foto_barang" form="formTambah" accept="image/*" class="d-none">
                        <img id="previewGambar" src="" alt="Preview">
                    </div>
                </div>
            </div>

        </div>

        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
