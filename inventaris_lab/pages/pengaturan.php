<?php
define('BASE_URL', '../');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$judul_halaman = 'Pengaturan';

$stmt = $koneksi->prepare("SELECT * FROM admin WHERE id_admin = :id");
$stmt->execute([':id' => $_SESSION['id_admin']]);
$admin = $stmt->fetch();

$pesan = '';
$tipePesan = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profil'])) {
        $nama = trim($_POST['nama_lengkap'] ?? '');
        if ($nama !== '') {
            $up = $koneksi->prepare("UPDATE admin SET nama_lengkap = :nama WHERE id_admin = :id");
            $up->execute([':nama' => $nama, ':id' => $_SESSION['id_admin']]);
            $_SESSION['nama_lengkap'] = $nama;
            catatAktivitas($koneksi, $_SESSION['id_admin'], 'Memperbarui profil admin');
            $pesan = 'Profil berhasil diperbarui.';
        }
    }

    if (isset($_POST['ganti_password'])) {
        $lama = $_POST['password_lama'] ?? '';
        $baru = $_POST['password_baru'] ?? '';
        $konfirmasi = $_POST['konfirmasi_password'] ?? '';

        if (!password_verify($lama, $admin['password'])) {
            $pesan = 'Password lama tidak sesuai.';
            $tipePesan = 'error';
        } elseif ($baru !== $konfirmasi) {
            $pesan = 'Konfirmasi password tidak cocok.';
            $tipePesan = 'error';
        } elseif (strlen($baru) < 6) {
            $pesan = 'Password baru minimal 6 karakter.';
            $tipePesan = 'error';
        } else {
            $hashBaru = password_hash($baru, PASSWORD_BCRYPT);
            $up = $koneksi->prepare("UPDATE admin SET password = :password WHERE id_admin = :id");
            $up->execute([':password' => $hashBaru, ':id' => $_SESSION['id_admin']]);
            catatAktivitas($koneksi, $_SESSION['id_admin'], 'Mengganti password akun');
            $pesan = 'Password berhasil diubah.';
        }
    }

    // refresh data admin
    $stmt->execute([':id' => $_SESSION['id_admin']]);
    $admin = $stmt->fetch();
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="app-wrapper">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>

    <main class="main-content">
        <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

        <div class="content-body">

            <div class="page-heading">
                <h2>Pengaturan ⚙️</h2>
                <ul class="breadcrumb-custom">
                    <li><a href="dashboard.php">Beranda</a></li>
                    <li>Pengaturan</li>
                </ul>
            </div>

            <?php if ($pesan): ?>
                <div class="alert alert-<?= $tipePesan === 'success' ? 'success' : 'danger' ?> d-flex align-items-center gap-2">
                    <i class="fa-solid fa-circle-info"></i> <?= bersihkan($pesan) ?>
                </div>
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-lg-6">
                    <div class="glass-card p-4">
                        <h6 class="fw-bold mb-3"><i class="fa-solid fa-user-pen me-1"></i> Profil Admin</h6>
                        <form method="POST" class="needs-validation" novalidate>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" value="<?= bersihkan($admin['username']) ?>" disabled>
                                <label>Username</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="text" class="form-control" name="nama_lengkap" value="<?= bersihkan($admin['nama_lengkap']) ?>" required>
                                <label>Nama Lengkap</label>
                            </div>
                            <button type="submit" name="update_profil" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Simpan Profil</button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="glass-card p-4">
                        <h6 class="fw-bold mb-3"><i class="fa-solid fa-key me-1"></i> Ganti Password</h6>
                        <form method="POST" class="needs-validation" novalidate>
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" name="password_lama" placeholder="Password Lama" required>
                                <label>Password Lama</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" name="password_baru" placeholder="Password Baru" required minlength="6">
                                <label>Password Baru</label>
                            </div>
                            <div class="form-floating mb-3">
                                <input type="password" class="form-control" name="konfirmasi_password" placeholder="Konfirmasi Password" required minlength="6">
                                <label>Konfirmasi Password Baru</label>
                            </div>
                            <button type="submit" name="ganti_password" class="btn btn-warning"><i class="fa-solid fa-key me-1"></i> Ganti Password</button>
                        </form>
                    </div>
                </div>
            </div>

        </div>

        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
