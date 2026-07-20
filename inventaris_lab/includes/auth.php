<?php
/**
 * Guard sesi login. Sertakan file ini di paling atas
 * setiap halaman yang membutuhkan login admin.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_admin'])) {
    header('Location: ' . BASE_URL . 'login.php');
    exit;
}
