# TIKETIN — Online Ticket Booking & Management System (Quiz Pertemuan 14)

Aplikasi pemesanan dan pengelolaan tiket acara online berbasis **CodeIgniter 4 (CI4)**, **PHP 8.2+**, **MySQL / MariaDB**, dan **Bootstrap 5**, dibangun sesuai **PRD TIKETIN v1.0** dengan pendekatan desain antarmuka **Unslop** bernuansa palet *Blue Box (Ao no Hako)* (kertas cat air putih hangat + sapuan biru cerulea + garis tinta grafit-indigo).

## Fitur Utama (Sesuai PRD v1.0)

- **Authentication & RBAC (4 Role):** Super Admin, Event Organizer, Ticket Officer, dan Customer — dilengkapi registrasi, login, logout, lupa & atur ulang kata sandi, manajemen akun, serta otorisasi berbasis kepemilikan acara.
- **Event & Ticket Management:** CRUD acara (poster upload bervalidasi MIME + nama acak, status draft/published/archived, penugasan petugas check-in) dan CRUD kategori tiket (Early Bird, Regular, VIP, kuota, batas maksimal pembelian, periode penjualan).
- **Atomic Booking & Stock Reservation:** Penguncian baris database (`SELECT ... FOR UPDATE`) dengan rumus `Available = Quota - Reserved Qty - Sold Qty`, batas waktu pembayaran 15 menit, pembatalan & pelepasan stok otomatis saat kedaluwarsa.
- **Payment & Verified Webhook:** Pemilihan metode pembayaran (QRIS, Virtual Account, E-Wallet, Transfer Bank), endpoint `POST /webhooks/payment` dengan verifikasi signature **HMAC-SHA256**, *idempotency* melalui `payment_logs`, perpindahan stok atomik (`reserved -> sold`), dan verifikasi manual admin.
- **E-Ticket & QR Code PDF:** Penerbitan e-ticket otomatis dengan `ticket_code` dan `qr_token` acak kriptografis, render QR Code SVG (`chillerlan/php-qrcode`), serta unduh e-ticket PDF (`dompdf/dompdf`).
- **QR Validation & Check-in:** Pemindai kamera QR (`html5-qrcode`) dan input manual untuk Petugas/Organizer/Admin dengan validasi atomik anti pemakaian ganda dan pencatatan riwayat check-in.
- **Reporting & Dashboard:** Dashboard KPI + grafik tren penjualan 7 hari (`Chart.js`) + daftar acara terpopuler, serta ekspor laporan PDF dan Excel (Penjualan per Kategori, Daftar Acara, Transaksi Pembayaran, Pendapatan per Acara, Peserta & Kehadiran).

## Skema Database (13 Tabel Relasional — SQL Server / MSSQL Extension VS Code)

Skema lengkap tersedia dalam:
- Pembuatan Database SQL Server: `Database/create_database.sql` (`TiketinDB`)
- Standalone T-SQL DDL (untuk MSSQL Extension VS Code): `Database/tiketin_mssql.sql`
- Standalone MySQL DDL (referensi PRD): `Database/tiketin_schema.sql`
- CodeIgniter 4 Migration: `app/Database/Migrations/2026-12-02-000001_CreateTiketinTables.php`
- Data Awal (Seeder): `app/Database/Seeds/TiketinSeeder.php`

## Cara Menjalankan Lokal (SQL Server + MSSQL Extension VS Code)

1. Pastikan layanan **Microsoft SQL Server** berjalan di `localhost:1433` (Windows Authentication — dapat dipantau langsung melalui ekstensi **SQL Server (mssql)** di VS Code).
2. Buat database `TiketinDB` (jalankan `Database/create_database.sql` lewat MSSQL extension VS Code atau `sqlcmd`).
3. Jalankan migrasi dan seeder dari folder `Quiz - Pertemuan 14`:
   ```bash
   php spark migrate
   php spark db:seed TiketinSeeder
   ```
4. Jalankan server pengembangan CodeIgniter 4:
   ```bash
   php spark serve
   ```
5. Buka `http://localhost:8080`.

## Akun Demo (Sandi: `tiketin123`)

| Role | Email | Akses Utama |
| --- | --- | --- |
| Super Admin | `admin@tiketin.id` | Dashboard penuh, pengguna, kategori acara, semua acara, transaksi, check-in, laporan |
| Event Organizer | `organizer@tiketin.id` | Kelola acara sendiri, kategori tiket, transaksi acara sendiri, check-in, laporan |
| Ticket Officer | `officer@tiketin.id` | Pemindai QR & validasi check-in pada acara yang ditugaskan |
| Customer | `customer@tiketin.id` | Jelajah acara, checkout & pembayaran, e-ticket QR & unduh PDF, profil |
