<?php
session_start();
define('BASE_URL', '');
require_once 'config/database.php';
require_once 'includes/functions.php';

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['id_admin'])) {
    header('Location: pages/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $koneksi->prepare("SELECT * FROM admin WHERE username = :username LIMIT 1");
        $stmt->execute([':username' => $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['id_admin']     = $admin['id_admin'];
            $_SESSION['username']     = $admin['username'];
            $_SESSION['nama_lengkap'] = $admin['nama_lengkap'];

            catatAktivitas($koneksi, $admin['id_admin'], 'Login ke sistem');

            header('Location: pages/dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Sistem Inventaris Lab STTI NIIT</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <!-- Sisi Visual -->
        <div class="login-visual d-flex">
            <i class="fa-solid fa-laptop-code big-icon"></i>
            <h2 class="fw-bold mb-2">Sistem Inventaris</h2>
            <h4 class="fw-semibold mb-3">Laboratorium Komputer STTI NIIT</h4>
            <p class="mb-0" style="opacity:.9; font-size:14px; max-width:340px;">
                Kelola seluruh data inventaris laboratorium — komputer, monitor, keyboard, mouse,
                printer, proyektor, dan perangkat pendukung lainnya — secara mudah, cepat, dan real-time.
            </p>
            <div class="mt-4 d-flex gap-3">
                <div><i class="fa-solid fa-shield-halved me-1"></i> Aman</div>
                <div><i class="fa-solid fa-bolt me-1"></i> Cepat</div>
                <div><i class="fa-solid fa-chart-line me-1"></i> Real-Time</div>
            </div>
        </div>

        <!-- Sisi Form -->
        <div class="login-form-side">
            <h3>Selamat Datang 👋</h3>
            <p class="subtitle">Silakan login menggunakan akun Admin Laboratorium Anda.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 py-2" role="alert">
                    <i class="fa-solid fa-circle-exclamation"></i> <?= bersihkan($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="needs-validation" data-loading-btn novalidate>
                <div class="form-floating mb-3">
                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" required autofocus>
                    <label for="username"><i class="fa-solid fa-user me-1"></i> Username</label>
                    <div class="invalid-feedback">Username wajib diisi.</div>
                </div>
                <div class="form-floating mb-3 position-relative">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    <label for="password"><i class="fa-solid fa-lock me-1"></i> Password</label>
                    <div class="invalid-feedback">Password wajib diisi.</div>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="ingat">
                        <label class="form-check-label small text-muted" for="ingat">Ingat saya</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk
                </button>
            </form>

            <div class="text-center mt-4 small text-muted">
                Default: username <b>admin</b> — password sesuai saat setup database.
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
