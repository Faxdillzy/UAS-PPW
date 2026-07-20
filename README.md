# Sistem Inventaris Laboratorium Komputer STTI NIIT

Website manajemen inventaris laboratorium komputer berbasis **PHP Native + MySQL + Bootstrap 5**,
dengan tampilan modern dashboard SaaS (glassmorphism, dark/light mode, animasi halus).

## ✨ Fitur Utama
- Login admin dengan session & password ter-enkripsi (bcrypt)
- Dashboard statistik real-time + grafik Chart.js (kategori & kondisi barang)
- CRUD data inventaris lengkap (tambah, edit, hapus, detail)
- Upload & preview foto barang
- Pencarian, filter (kategori & kondisi), sorting, dan pagination tabel
- Export data ke Excel (.xls) dan PDF (menggunakan library FPDF)
- Cetak laporan langsung dari browser
- Dark mode & light mode (tersimpan di localStorage)
- Sidebar collapse, scroll to top, toast notification (SweetAlert2)
- Riwayat aktivitas admin & jam digital real-time
- Fully responsive (desktop, tablet, mobile)

## 🗂️ Struktur Folder
```
inventaris_lab/
├── actions/            # Script proses (simpan, update, hapus, export)
├── assets/
│   ├── css/style.css   # Semua styling (tema, animasi, responsive)
│   ├── js/script.js    # Semua interaktivitas
│   └── images/
├── config/
│   └── database.php    # Koneksi PDO ke MySQL
├── includes/
│   ├── header.php       # <head> HTML
│   ├── navbar.php       # Navbar atas
│   ├── sidebar.php      # Sidebar menu
│   ├── footer.php       # Footer + script penutup
│   ├── auth.php         # Guard session login
│   └── functions.php    # Fungsi bantuan (badge, format tanggal, dll.)
├── libs/fpdf/           # Library FPDF untuk export PDF
├── pages/
│   ├── dashboard.php
│   ├── inventaris.php
│   ├── tambah.php
│   ├── edit.php
│   ├── detail.php
│   ├── laporan.php
│   └── pengaturan.php
├── tools/
│   └── generate_hash.php  # Utility membuat hash password
├── uploads/              # Folder penyimpanan foto barang
├── database.sql          # Struktur & data awal database
├── index.php
├── login.php
└── logout.php
```

## 🚀 Cara Menjalankan (XAMPP)

1. **Salin folder** `inventaris_lab` ke dalam `htdocs` (misal: `C:\xampp\htdocs\inventaris_lab`).
2. **Jalankan Apache & MySQL** melalui XAMPP Control Panel.
3. **Buat database** melalui phpMyAdmin (`http://localhost/phpmyadmin`):
   - Klik menu **Import**, pilih file `database.sql`, lalu klik **Go**.
   - Ini akan otomatis membuat database `db_inventaris_lab` beserta tabel dan data contoh.
4. **Atur ulang password admin** (WAJIB, karena hash contoh di `database.sql` bukan untuk password final Anda):
   - Buka `http://localhost/inventaris_lab/tools/generate_hash.php?password=admin123`
   - Salin query SQL yang muncul, lalu jalankan di tab **SQL** phpMyAdmin.
5. **Cek konfigurasi** `config/database.php` bila username/password MySQL Anda berbeda dari default XAMPP (`root` tanpa password).
6. **Beri izin tulis** pada folder `uploads/` agar fitur upload foto barang berfungsi.
7. Buka browser: `http://localhost/inventaris_lab/`
   - Login dengan **username:** `admin` dan **password** sesuai yang Anda set di langkah 4.

## 🔑 Login Default
| Username | Password (setelah reset hash) |
|----------|-------------------------------|
| admin    | admin123                      |

## 🎨 Palet Warna
| Warna         | Kode      |
|---------------|-----------|
| Primary Blue  | `#2563EB` |
| Success Green | `#22C55E` |
| Warning Orange| `#F59E0B` |
| Danger Red    | `#EF4444` |
| Background    | `#F8FAFC` |
| Dark BG       | `#0F172A` |

## 🧩 Teknologi
HTML5 • CSS3 • Bootstrap 5 • JavaScript • PHP Native (PDO) • MySQL • Chart.js • SweetAlert2 • Font Awesome 6 • FPDF

## 📌 Catatan
- Export PDF menggunakan library **FPDF** (murni PHP, tanpa perlu Composer).
- Export Excel dihasilkan dalam format `.xls` (HTML table) yang dapat dibuka langsung oleh Microsoft Excel.
- Untuk keamanan produksi, hapus/lindungi file `tools/generate_hash.php` setelah selesai digunakan.
