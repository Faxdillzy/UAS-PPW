<?php
session_start();
define('BASE_URL', '../');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/inventaris.php');
    exit;
}

$kode      = trim($_POST['kode_inventaris']);
$nama      = trim($_POST['nama_barang']);
$kategori  = (int)$_POST['id_kategori'];
$jumlah    = (int)$_POST['jumlah_barang'];
$kondisi   = $_POST['kondisi_barang'];
$lokasi    = trim($_POST['lokasi_penyimpanan']);
$tanggal   = $_POST['tanggal_masuk'];
$keterangan = trim($_POST['keterangan'] ?? '');

$namaFoto = null;

// ---------- UPLOAD FOTO (jika ada) ----------
if (isset($_FILES['foto_barang']) && $_FILES['foto_barang']['error'] === UPLOAD_ERR_OK) {
    $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
    $ekstensi = strtolower(pathinfo($_FILES['foto_barang']['name'], PATHINFO_EXTENSION));

    if (in_array($ekstensi, $ekstensiValid) && $_FILES['foto_barang']['size'] <= 2 * 1024 * 1024) {
        $namaFoto = 'inv_' . time() . '_' . uniqid() . '.' . $ekstensi;
        $tujuan = __DIR__ . '/../uploads/' . $namaFoto;
        move_uploaded_file($_FILES['foto_barang']['tmp_name'], $tujuan);
    }
}

try {
    $stmt = $koneksi->prepare("
        INSERT INTO inventaris
        (kode_inventaris, nama_barang, id_kategori, jumlah_barang, kondisi_barang, lokasi_penyimpanan, foto_barang, keterangan, tanggal_masuk)
        VALUES (:kode, :nama, :kategori, :jumlah, :kondisi, :lokasi, :foto, :keterangan, :tanggal)
    ");
    $stmt->execute([
        ':kode'       => $kode,
        ':nama'       => $nama,
        ':kategori'   => $kategori,
        ':jumlah'     => $jumlah,
        ':kondisi'    => $kondisi,
        ':lokasi'     => $lokasi,
        ':foto'       => $namaFoto,
        ':keterangan' => $keterangan,
        ':tanggal'    => $tanggal,
    ]);

    catatAktivitas($koneksi, $_SESSION['id_admin'], "Menambahkan data inventaris baru: $nama");

    $_SESSION['toast_pesan'] = 'Data barang berhasil ditambahkan!';
    $_SESSION['toast_tipe']  = 'success';
} catch (PDOException $e) {
    $_SESSION['toast_pesan'] = 'Gagal menyimpan data. Kode inventaris mungkin sudah digunakan.';
    $_SESSION['toast_tipe']  = 'error';
}

header('Location: ../pages/inventaris.php');
exit;
