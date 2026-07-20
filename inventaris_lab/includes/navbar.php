<!-- =====================================================
     NAVBAR / HEADER ATAS
====================================================== -->
<nav class="topnav sticky-top">
    <div class="topnav-left">
        <button class="btn-icon-only" id="btnSidebarToggle" title="Buka/Tutup Sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="brand">
            <div class="brand-logo">
                <i class="fa-solid fa-laptop-code"></i>
            </div>
            <div class="brand-text d-none d-md-block">
                <span class="brand-title">Inventaris Lab</span>
                <span class="brand-subtitle">STTI NIIT</span>
            </div>
        </div>
    </div>

    <div class="topnav-right">
        <!-- Tanggal & Jam Digital -->
        <div class="digital-clock d-none d-lg-flex" id="digitalClock">
            <i class="fa-regular fa-clock"></i>
            <span id="jamDigital">00:00:00</span>
            <span class="clock-divider">|</span>
            <span id="tanggalDigital">-</span>
        </div>

        <!-- Toggle Theme -->
        <button class="btn-icon-only" id="btnThemeToggle" title="Ganti Tema">
            <i class="fa-solid fa-moon" id="iconTheme"></i>
        </button>

        <!-- Notifikasi Barang Rusak -->
        <div class="dropdown">
            <button class="btn-icon-only position-relative" data-bs-toggle="dropdown">
                <i class="fa-solid fa-bell"></i>
                <span class="notif-dot"></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-panel">
                <li class="dropdown-header-custom">Notifikasi</li>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>pages/inventaris.php?kondisi=Rusak">
                    <i class="fa-solid fa-triangle-exclamation text-danger me-2"></i> Ada barang kondisi rusak, cek data!
                </a></li>
            </ul>
        </div>

        <!-- Profil Admin -->
        <div class="dropdown">
            <button class="profile-btn" data-bs-toggle="dropdown">
                <img src="<?= BASE_URL ?>assets/images/default-avatar.png" alt="Admin" class="profile-avatar" onerror="this.src='https://ui-avatars.com/api/?name=Admin&background=2563EB&color=fff'">
                <span class="d-none d-md-block profile-name"><?= isset($_SESSION['nama_lengkap']) ? bersihkan($_SESSION['nama_lengkap']) : 'Admin' ?></span>
                <i class="fa-solid fa-chevron-down d-none d-md-block small"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-panel">
                <li class="dropdown-header-custom">Akun Saya</li>
                <li><a class="dropdown-item" href="<?= BASE_URL ?>pages/pengaturan.php"><i class="fa-solid fa-gear me-2"></i> Pengaturan</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= BASE_URL ?>logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
