<?php
session_start();
define('BASE_URL', '');

if (isset($_SESSION['id_admin'])) {
    header('Location: pages/dashboard.php');
} else {
    header('Location: login.php');
}
exit;
