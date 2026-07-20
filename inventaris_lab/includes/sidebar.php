<?php
// Menentukan menu aktif berdasarkan nama file saat ini
$halaman_ini = basename($_SERVER['PHP_SELF']);
function menuAktif($nama)
{
    global $halaman_ini;
    return $halaman_ini === $nama ? 'active' : '';
}
?>
<!-- =====================================================
     SIDEBAR
====================================================== -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-scroll">
        <div class="sidebar-section-title">Menu Utama</div>
        <ul class="sidebar-menu">
            <li class="<?= menuAktif('dashboard.php') ?>">
                <a href="<?= BASE_URL ?>pages/dashboard.php">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="<?= menuAktif('inventaris.php') ?>">
                <a href="<?= BASE_URL ?>pages/inventaris.php">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>Data Inventaris</span>
                </a>
            </li>
            <li class="<?= menuAktif('tambah.php') ?>">
                <a href="<?= BASE_URL ?>pages/tambah.php">
                    <i class="fa-solid fa-circle-plus"></i>
                    <span>Tambah Barang</span>
                </a>
            </li>
            <li class="<?= menuAktif('laporan.php') ?>">
                <a href="<?= BASE_URL ?>pages/laporan.php">
                    <i class="fa-solid fa-file-lines"></i>
                    <span>Laporan</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-section-title">Lainnya</div>
        <ul class="sidebar-menu">
            <li class="<?= menuAktif('pengaturan.php') ?>">
                <a href="<?= BASE_URL ?>pages/pengaturan.php">
                    <i class="fa-solid fa-gear"></i>
                    <span>Pengaturan</span>
                </a>
            </li>
            <li>
                <a href="<?= BASE_URL ?>logout.php">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="sidebar-footer-mini">
        <i class="fa-solid fa-laptop-code"></i>
        <div>
            <div class="fw-semibold small">Lab Komputer</div>
            <div class="text-muted" style="font-size:.72rem;">STTI NIIT &copy; <?= date('Y') ?></div>
        </div>
    </div>
</aside>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
