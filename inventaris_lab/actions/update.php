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

$id        = (int)$_POST['id_inventaris'];
$kode      = trim($_POST['kode_inventaris']);
$nama      = trim($_POST['nama_barang']);
$kategori  = (int)$_POST['id_kategori'];
$jumlah    = (int)$_POST['jumlah_barang'];
$kondisi   = $_POST['kondisi_barang'];
$lokasi    = trim($_POST['lokasi_penyimpanan']);
$tanggal   = $_POST['tanggal_masuk'];
$keterangan = trim($_POST['keterangan'] ?? '');
$namaFoto  = $_POST['foto_lama'] ?? null;

// ---------- UPLOAD FOTO BARU (jika ada) ----------
if (isset($_FILES['foto_barang']) && $_FILES['foto_barang']['error'] === UPLOAD_ERR_OK) {
    $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
    $ekstensi = strtolower(pathinfo($_FILES['foto_barang']['name'], PATHINFO_EXTENSION));

    if (in_array($ekstensi, $ekstensiValid) && $_FILES['foto_barang']['size'] <= 2 * 1024 * 1024) {
        // Hapus foto lama jika ada
        if (!empty($namaFoto) && file_exists(__DIR__ . '/../uploads/' . $namaFoto)) {
            unlink(__DIR__ . '/../uploads/' . $namaFoto);
        }
        $namaFoto = 'inv_' . time() . '_' . uniqid() . '.' . $ekstensi;
        move_uploaded_file($_FILES['foto_barang']['tmp_name'], __DIR__ . '/../uploads/' . $namaFoto);
    }
}

try {
    $stmt = $koneksi->prepare("
        UPDATE inventaris SET
            kode_inventaris = :kode,
            nama_barang = :nama,
            id_kategori = :kategori,
            jumlah_barang = :jumlah,
            kondisi_barang = :kondisi,
            lokasi_penyimpanan = :lokasi,
            foto_barang = :foto,
            keterangan = :keterangan,
            tanggal_masuk = :tanggal
        WHERE id_inventaris = :id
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
        ':id'         => $id,
    ]);

    catatAktivitas($koneksi, $_SESSION['id_admin'], "Memperbarui data inventaris: $nama");

    $_SESSION['toast_pesan'] = 'Data barang berhasil diperbarui!';
    $_SESSION['toast_tipe']  = 'success';
} catch (PDOException $e) {
    $_SESSION['toast_pesan'] = 'Gagal memperbarui data.';
    $_SESSION['toast_tipe']  = 'error';
}

header('Location: ../pages/inventaris.php');
exit;
