<?php
define('BASE_URL', '../');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$judul_halaman = 'Data Inventaris';

// ---------- FILTER ----------
$filterKondisi  = $_GET['kondisi'] ?? '';
$filterKategori = $_GET['kategori'] ?? '';

$sql = "SELECT i.*, k.nama_kategori FROM inventaris i JOIN kategori k ON k.id_kategori = i.id_kategori WHERE 1=1";
$params = [];

if ($filterKondisi !== '') {
    $sql .= " AND i.kondisi_barang = :kondisi";
    $params[':kondisi'] = $filterKondisi;
}
if ($filterKategori !== '') {
    $sql .= " AND i.id_kategori = :kategori";
    $params[':kategori'] = $filterKategori;
}
$sql .= " ORDER BY i.id_inventaris DESC";

$stmt = $koneksi->prepare($sql);
$stmt->execute($params);
$dataInventaris = $stmt->fetchAll();

$daftarKategori = $koneksi->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();

// ---------- TOAST DARI REDIRECT ----------
$toastPesan = $_SESSION['toast_pesan'] ?? '';
$toastTipe  = $_SESSION['toast_tipe'] ?? 'success';
unset($_SESSION['toast_pesan'], $_SESSION['toast_tipe']);

require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

        <div class="content-body">

            <div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-2">
                <div>
                    <h2>Data Inventaris 📦</h2>
                    <ul class="breadcrumb-custom">
                        <li><a href="dashboard.php">Beranda</a></li>
                        <li>Data Inventaris</li>
                    </ul>
                </div>
                <a href="tambah.php" class="btn btn-primary">
                    <i class="fa-solid fa-circle-plus me-1"></i> Tambah Barang
                </a>
            </div>

            <div class="glass-card table-card">

                <div class="table-toolbar">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="tableSearch" class="form-control" placeholder="Cari kode, nama barang, lokasi...">
                    </div>

                    <form method="GET" class="d-flex gap-2 flex-wrap">
                        <select name="kategori" class="form-select form-select-sm" style="min-width:160px;" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($daftarKategori as $kat): ?>
                                <option value="<?= $kat['id_kategori'] ?>" <?= $filterKategori == $kat['id_kategori'] ? 'selected' : '' ?>>
                                    <?= bersihkan($kat['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <select name="kondisi" class="form-select form-select-sm" style="min-width:150px;" onchange="this.form.submit()">
                            <option value="">Semua Kondisi</option>
                            <option value="Baik" <?= $filterKondisi === 'Baik' ? 'selected' : '' ?>>Baik</option>
                            <option value="Rusak" <?= $filterKondisi === 'Rusak' ? 'selected' : '' ?>>Rusak</option>
                            <option value="Perbaikan" <?= $filterKondisi === 'Perbaikan' ? 'selected' : '' ?>>Perbaikan</option>
                        </select>
                        <?php if ($filterKondisi || $filterKategori): ?>
                            <a href="inventaris.php" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-rotate-left"></i></a>
                        <?php endif; ?>
                    </form>

                    <div class="d-flex gap-2">
                        <a href="../actions/export_excel.php?<?= http_build_query($_GET) ?>" class="btn btn-sm btn-success"><i class="fa-solid fa-file-excel"></i> Excel</a>
                        <a href="../actions/export_pdf.php?<?= http_build_query($_GET) ?>" class="btn btn-sm btn-danger" target="_blank"><i class="fa-solid fa-file-pdf"></i> PDF</a>
                        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary no-print"><i class="fa-solid fa-print"></i> Print</button>
                    </div>
                </div>

                <?php if (empty($dataInventaris)): ?>
                    <div class="empty-state">
                        <i class="fa-solid fa-box-open"></i>
                        <h5>Data Tidak Ditemukan</h5>
                        <p>Belum ada data inventaris yang cocok dengan filter ini.</p>
                        <a href="tambah.php" class="btn btn-primary btn-sm mt-2"><i class="fa-solid fa-plus"></i> Tambah Barang Sekarang</a>
                    </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table" id="tabelInventaris">
                        <thead>
                        <tr>
                            <th data-sort>No</th>
                            <th data-sort>Kode</th>
                            <th data-sort>Nama Barang</th>
                            <th data-sort>Kategori</th>
                            <th data-sort>Jumlah</th>
                            <th data-sort>Kondisi</th>
                            <th data-sort>Lokasi</th>
                            <th data-sort>Tanggal</th>
                            <th class="no-print">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php $no = 1; foreach ($dataInventaris as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="fw-semibold text-primary"><?= bersihkan($item['kode_inventaris']) ?></td>
                                <td>
                                    <?php if (!empty($item['foto_barang'])): ?>
                                        <img src="../uploads/<?= bersihkan($item['foto_barang']) ?>" class="table-thumb me-2" alt="">
                                    <?php endif; ?>
                                    <?= bersihkan($item['nama_barang']) ?>
                                </td>
                                <td><?= bersihkan($item['nama_kategori']) ?></td>
                                <td><?= (int)$item['jumlah_barang'] ?></td>
                                <td><?= badgeKondisi($item['kondisi_barang']) ?></td>
                                <td><?= bersihkan($item['lokasi_penyimpanan']) ?></td>
                                <td><?= formatTanggal($item['tanggal_masuk']) ?></td>
                                <td class="no-print">
                                    <div class="action-btns">
                                        <a href="detail.php?id=<?= $item['id_inventaris'] ?>" class="btn btn-outline-secondary btn-sm" title="Detail"><i class="fa-solid fa-eye"></i></a>
                                        <a href="edit.php?id=<?= $item['id_inventaris'] ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                        <a href="../actions/hapus.php?id=<?= $item['id_inventaris'] ?>"
                                           class="btn btn-danger btn-sm btn-hapus-konfirmasi"
                                           data-nama="<?= bersihkan($item['nama_barang']) ?>" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>

        </div>

        <?php require_once __DIR__ . '/../includes/footer.php'; ?>

<?php if ($toastPesan): ?>
<div id="toastData" data-tipe="<?= bersihkan($toastTipe) ?>" data-pesan="<?= bersihkan($toastPesan) ?>"></div>
<?php endif; ?>
