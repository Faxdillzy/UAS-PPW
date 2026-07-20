<?php
define('BASE_URL', '../');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$judul_halaman = 'Dashboard';

// ---------- STATISTIK ----------
$totalInventaris = $koneksi->query("SELECT COALESCE(SUM(jumlah_barang),0) FROM inventaris")->fetchColumn();
$totalBaik       = $koneksi->query("SELECT COALESCE(SUM(jumlah_barang),0) FROM inventaris WHERE kondisi_barang='Baik'")->fetchColumn();
$totalRusak      = $koneksi->query("SELECT COALESCE(SUM(jumlah_barang),0) FROM inventaris WHERE kondisi_barang='Rusak'")->fetchColumn();
$totalKategori   = $koneksi->query("SELECT COUNT(*) FROM kategori")->fetchColumn();

// ---------- DATA GRAFIK KATEGORI ----------
$stmtKategori = $koneksi->query("
    SELECT k.nama_kategori, COALESCE(SUM(i.jumlah_barang),0) AS total
    FROM kategori k
    LEFT JOIN inventaris i ON i.id_kategori = k.id_kategori
    GROUP BY k.id_kategori, k.nama_kategori
    ORDER BY total DESC
");
$dataKategori = $stmtKategori->fetchAll();

// ---------- DATA TERBARU ----------
$stmtTerbaru = $koneksi->query("
    SELECT i.*, k.nama_kategori FROM inventaris i
    JOIN kategori k ON k.id_kategori = i.id_kategori
    ORDER BY i.created_at DESC LIMIT 5
");
$dataTerbaru = $stmtTerbaru->fetchAll();

// ---------- RIWAYAT AKTIVITAS ----------
$stmtLog = $koneksi->query("
    SELECT l.*, a.nama_lengkap FROM log_aktivitas l
    JOIN admin a ON a.id_admin = l.id_admin
    ORDER BY l.waktu DESC LIMIT 6
");
$dataLog = $stmtLog->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

        <div class="content-body">

            <div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-2">
                <div>
                    <h2>Dashboard 📊</h2>
                    <ul class="breadcrumb-custom">
                        <li><a href="dashboard.php">Beranda</a></li>
                        <li>Dashboard</li>
                    </ul>
                </div>
                <span class="text-muted small">Selamat datang kembali, <b><?= bersihkan($_SESSION['nama_lengkap']) ?></b> 👋</span>
            </div>

            <!-- ================= STAT CARDS ================= -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="stat-card bg-grad-blue animate-fadeup delay-1">
                        <div class="stat-icon"><i class="fa-solid fa-boxes-stacked"></i></div>
                        <div class="stat-value"><?= number_format((int)$totalInventaris) ?></div>
                        <div class="stat-label">Total Inventaris</div>
                        <i class="fa-solid fa-boxes-stacked stat-bg-icon"></i>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card bg-grad-green animate-fadeup delay-2">
                        <div class="stat-icon"><i class="fa-solid fa-circle-check"></i></div>
                        <div class="stat-value"><?= number_format((int)$totalBaik) ?></div>
                        <div class="stat-label">Kondisi Baik</div>
                        <i class="fa-solid fa-circle-check stat-bg-icon"></i>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card bg-grad-red animate-fadeup delay-3">
                        <div class="stat-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                        <div class="stat-value"><?= number_format((int)$totalRusak) ?></div>
                        <div class="stat-label">Kondisi Rusak</div>
                        <i class="fa-solid fa-triangle-exclamation stat-bg-icon"></i>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="stat-card bg-grad-purple animate-fadeup delay-4">
                        <div class="stat-icon"><i class="fa-solid fa-layer-group"></i></div>
                        <div class="stat-value"><?= number_format((int)$totalKategori) ?></div>
                        <div class="stat-label">Total Kategori</div>
                        <i class="fa-solid fa-layer-group stat-bg-icon"></i>
                    </div>
                </div>
            </div>

            <!-- ================= CHARTS ================= -->
            <div class="row g-3 mb-4">
                <div class="col-lg-7">
                    <div class="glass-card chart-card h-100">
                        <h6>Distribusi Barang per Kategori</h6>
                        <div class="chart-sub">Jumlah unit barang berdasarkan kategori</div>
                        <canvas id="chartKategori" height="230"></canvas>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="glass-card chart-card h-100">
                        <h6>Kondisi Barang</h6>
                        <div class="chart-sub">Perbandingan barang baik vs rusak</div>
                        <canvas id="chartKondisi" height="230"></canvas>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <!-- ================= DATA TERBARU ================= -->
                <div class="col-lg-7">
                    <div class="glass-card table-card h-100">
                        <h6 class="mb-3 fw-bold">Barang Terbaru Ditambahkan</h6>
                        <?php if (empty($dataTerbaru)): ?>
                            <div class="empty-state">
                                <i class="fa-solid fa-inbox"></i>
                                <h5>Belum Ada Data</h5>
                                <p>Silakan tambahkan data inventaris baru.</p>
                            </div>
                        <?php else: ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Kondisi</th><th>Tanggal</th></tr></thead>
                                <tbody>
                                <?php foreach ($dataTerbaru as $item): ?>
                                    <tr>
                                        <td><span class="fw-semibold text-primary"><?= bersihkan($item['kode_inventaris']) ?></span></td>
                                        <td><?= bersihkan($item['nama_barang']) ?></td>
                                        <td><?= bersihkan($item['nama_kategori']) ?></td>
                                        <td><?= badgeKondisi($item['kondisi_barang']) ?></td>
                                        <td><?= formatTanggal($item['tanggal_masuk']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ================= RIWAYAT AKTIVITAS ================= -->
                <div class="col-lg-5">
                    <div class="glass-card table-card h-100">
                        <h6 class="mb-3 fw-bold">Riwayat Aktivitas Admin</h6>
                        <?php if (empty($dataLog)): ?>
                            <div class="empty-state">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                                <h5>Belum Ada Aktivitas</h5>
                            </div>
                        <?php else: ?>
                            <ul class="list-unstyled m-0">
                                <?php foreach ($dataLog as $log): ?>
                                    <li class="d-flex gap-3 align-items-start mb-3">
                                        <div class="btn-icon-only" style="width:36px;height:36px;flex-shrink:0;">
                                            <i class="fa-solid fa-clock-rotate-left small"></i>
                                        </div>
                                        <div>
                                            <div class="small fw-semibold"><?= bersihkan($log['aktivitas']) ?></div>
                                            <div class="text-muted" style="font-size:11.5px;">
                                                <?= bersihkan($log['nama_lengkap']) ?> &middot; <?= date('d/m/Y H:i', strtotime($log['waktu'])) ?>
                                            </div>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

        </div>

        <?php require_once __DIR__ . '/../includes/footer.php'; ?>

<script>
// Ambil warna variabel tema aktif agar chart menyesuaikan dark/light mode
const cssVar = (v) => getComputedStyle(document.documentElement).getPropertyValue(v).trim();

const dataKategori = <?= json_encode($dataKategori, JSON_UNESCAPED_UNICODE) ?>;

new Chart(document.getElementById('chartKategori'), {
    type: 'bar',
    data: {
        labels: dataKategori.map(d => d.nama_kategori),
        datasets: [{
            label: 'Jumlah Barang',
            data: dataKategori.map(d => d.total),
            backgroundColor: '#2563EB',
            borderRadius: 8,
            maxBarThickness: 38
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { color: cssVar('--clr-text-muted') } },
            y: { grid: { color: cssVar('--clr-border') }, ticks: { color: cssVar('--clr-text-muted') } }
        }
    }
});

new Chart(document.getElementById('chartKondisi'), {
    type: 'doughnut',
    data: {
        labels: ['Baik', 'Rusak'],
        datasets: [{
            data: [<?= (int)$totalBaik ?>, <?= (int)$totalRusak ?>],
            backgroundColor: ['#22C55E', '#EF4444'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        cutout: '68%',
        plugins: { legend: { position: 'bottom', labels: { color: cssVar('--clr-text-muted'), padding: 16 } } }
    }
});
</script>
