<?php
session_start();
define('BASE_URL', '');
require_once 'config/database.php';
require_once 'includes/functions.php';

if (isset($_SESSION['id_admin'])) {
    catatAktivitas($koneksi, $_SESSION['id_admin'], 'Logout dari sistem');
}

$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
