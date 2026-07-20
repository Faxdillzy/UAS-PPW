<?php
session_start();
define('BASE_URL', '../');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../libs/fpdf/fpdf.php';

// ---------- FILTER ----------
$filterKondisi  = $_GET['kondisi'] ?? '';
$filterKategori = $_GET['kategori'] ?? '';
$dari    = $_GET['dari'] ?? '';
$sampai  = $_GET['sampai'] ?? '';

$sql = "SELECT i.*, k.nama_kategori FROM inventaris i JOIN kategori k ON k.id_kategori = i.id_kategori WHERE 1=1";
$params = [];

if ($filterKondisi !== '') { $sql .= " AND i.kondisi_barang = :kondisi"; $params[':kondisi'] = $filterKondisi; }
if ($filterKategori !== '') { $sql .= " AND i.id_kategori = :kategori"; $params[':kategori'] = $filterKategori; }
if ($dari !== '' && $sampai !== '') { $sql .= " AND i.tanggal_masuk BETWEEN :dari AND :sampai"; $params[':dari'] = $dari; $params[':sampai'] = $sampai; }

$sql .= " ORDER BY i.id_inventaris ASC";

$stmt = $koneksi->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll();

/**
 * Mengubah teks UTF-8 menjadi encoding yang bisa dibaca FPDF (ISO-8859-1)
 */
function txt($str)
{
    return iconv('UTF-8', 'ISO-8859-1//TRANSLIT', (string)$str);
}

class PDFInventaris extends FPDF
{
    public function Header()
    {
        $this->SetFont('Helvetica', 'B', 14);
        $this->Cell(0, 8, txt('LAPORAN INVENTARIS LABORATORIUM KOMPUTER'), 0, 1, 'C');
        $this->SetFont('Helvetica', '', 11);
        $this->Cell(0, 6, txt('STTI NIIT'), 0, 1, 'C');
        $this->SetFont('Helvetica', '', 9);
        $this->Cell(0, 5, txt('Dicetak pada: ' . date('d/m/Y H:i')), 0, 1, 'C');
        $this->Ln(4);

        // Header Tabel
        $this->SetFillColor(37, 99, 235);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Helvetica', 'B', 9);
        $lebar = [10, 22, 45, 28, 15, 20, 35, 25];
        $judul = ['No', 'Kode', 'Nama Barang', 'Kategori', 'Jml', 'Kondisi', 'Lokasi', 'Tgl Masuk'];
        foreach ($judul as $i => $j) {
            $this->Cell($lebar[$i], 8, txt($j), 1, 0, 'C', true);
        }
        $this->Ln();
        $this->SetTextColor(0, 0, 0);
    }

    public function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Helvetica', 'I', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDFInventaris('L', 'mm', 'A4'); // Landscape agar tabel muat
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Helvetica', '', 9);

$lebar = [10, 22, 45, 28, 15, 20, 35, 25];
$no = 1;
$fill = false;

foreach ($data as $item) {
    if ($pdf->GetY() > 180) { // cek jika perlu halaman baru
        $pdf->AddPage();
    }
    $pdf->SetFillColor(248, 250, 252);
    $pdf->Cell($lebar[0], 7, $no++, 1, 0, 'C', $fill);
    $pdf->Cell($lebar[1], 7, txt($item['kode_inventaris']), 1, 0, 'C', $fill);
    $pdf->Cell($lebar[2], 7, txt($item['nama_barang']), 1, 0, 'L', $fill);
    $pdf->Cell($lebar[3], 7, txt($item['nama_kategori']), 1, 0, 'L', $fill);
    $pdf->Cell($lebar[4], 7, $item['jumlah_barang'], 1, 0, 'C', $fill);
    $pdf->Cell($lebar[5], 7, txt($item['kondisi_barang']), 1, 0, 'C', $fill);
    $pdf->Cell($lebar[6], 7, txt($item['lokasi_penyimpanan']), 1, 0, 'L', $fill);
    $pdf->Cell($lebar[7], 7, date('d/m/Y', strtotime($item['tanggal_masuk'])), 1, 0, 'C', $fill);
    $pdf->Ln();
    $fill = !$fill;
}

if (empty($data)) {
    $pdf->Cell(array_sum($lebar), 10, txt('Tidak ada data untuk ditampilkan.'), 1, 1, 'C');
}

$pdf->Output('I', 'Laporan_Inventaris_Lab_STTI_NIIT_' . date('Y-m-d') . '.pdf');
