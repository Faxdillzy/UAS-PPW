<?php
/**
 * =====================================================
 * KUMPULAN FUNGSI BANTUAN (HELPER FUNCTIONS)
 * =====================================================
 */

/**
 * Mencatat aktivitas admin ke tabel log_aktivitas
 */
function catatAktivitas(PDO $koneksi, int $id_admin, string $aktivitas): void
{
    $stmt = $koneksi->prepare("INSERT INTO log_aktivitas (id_admin, aktivitas) VALUES (:id_admin, :aktivitas)");
    $stmt->execute([':id_admin' => $id_admin, ':aktivitas' => $aktivitas]);
}

/**
 * Menghasilkan badge warna Bootstrap sesuai kondisi barang
 */
function badgeKondisi(string $kondisi): string
{
    switch ($kondisi) {
        case 'Baik':
            return '<span class="badge badge-baik"><i class="fa-solid fa-circle-check"></i> Baik</span>';
        case 'Rusak':
            return '<span class="badge badge-rusak"><i class="fa-solid fa-circle-xmark"></i> Rusak</span>';
        case 'Perbaikan':
            return '<span class="badge badge-perbaikan"><i class="fa-solid fa-screwdriver-wrench"></i> Perbaikan</span>';
        default:
            return '<span class="badge bg-secondary">' . htmlspecialchars($kondisi) . '</span>';
    }
}

/**
 * Format tanggal Indonesia, contoh: 19 Juli 2026
 */
function formatTanggal(?string $tanggal): string
{
    if (!$tanggal) return '-';
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $ts = strtotime($tanggal);
    return date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}

/**
 * Generate kode inventaris otomatis berikutnya, format: INV-0001
 */
function generateKodeInventaris(PDO $koneksi): string
{
    $stmt = $koneksi->query("SELECT kode_inventaris FROM inventaris ORDER BY id_inventaris DESC LIMIT 1");
    $last = $stmt->fetchColumn();
    if (!$last) {
        return 'INV-0001';
    }
    $angka = (int) substr($last, 4) + 1;
    return 'INV-' . str_pad((string)$angka, 4, '0', STR_PAD_LEFT);
}

/**
 * Membersihkan input teks sederhana
 */
function bersihkan(string $data): string
{
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}
