# Quiz Pertemuan 14 PBKK: TIKETIN — Online Ticket Booking & Management System

![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.7.6-dd4814)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777bb4)
![Database](https://img.shields.io/badge/Database-SQL%20Server-167CE0)
![UI](https://img.shields.io/badge/UI-Bootstrap%205%20%7C%20Blue%20Box-2A9DF4)

| Nama | NRP | Mata Kuliah | Kelas |
|---|---|---|---|
| Willy Marcelius | 5025241096 | Pemrograman Berbasis Kerangka Kerja | D |

---

## 1. Deskripsi

**TIKETIN** adalah aplikasi web pemesanan dan pengelolaan tiket acara online (*seminar & workshop, konser & pertunjukan, kegiatan pendidikan, festival & pameran, serta kegiatan komunitas*) yang dibangun menggunakan **CodeIgniter 4**, **PHP 8.2+**, **Microsoft SQL Server (`SQLSRV`)**, dan **Bootstrap 5** sesuai **Product Requirements Document (PRD) TIKETIN v1.0**.

Aplikasi ini menangani seluruh alur pemesanan tiket secara *end-to-end*:

1. **Event Organizer / Admin** membuat acara, mengunggah poster, mengatur kategori tiket (*Early Bird, Regular, VIP*), kuota, dan menugaskan petugas check-in.
2. **Customer** mencari acara, memilih kategori serta jumlah tiket, mengisi data peserta, lalu membuat pemesanan dengan penguncian stok atomik selama 15 menit.
3. **Customer** menyelesaikan pembayaran (QRIS, Virtual Account, E-Wallet, atau Transfer Manual) yang diverifikasi melalui jalur *webhook* bertanda tangan **HMAC-SHA256** atau verifikasi manual admin.
4. Setelah pembayaran lunas, sistem otomatis memindahkan stok (`reserved_qty` → `sold_qty`) dan menerbitkan **E-Ticket** ber-QR Code acak yang dapat dilihat secara langsung maupun diunduh dalam format **PDF**.
5. **Ticket Officer** memindai QR Code (melalui kamera atau input manual) di pintu masuk untuk validasi check-in satu kali pakai dan pencegahan tiket ganda.
6. **Super Admin** dan **Event Organizer** memantau performa penjualan melalui dashboard statistik (`Chart.js`) serta mengekspor laporan dalam format **PDF** dan **Excel**.

---

## 2. Teknologi dan Arah Desain UI

### Stack Teknologi

| Komponen | Teknologi |
|---|---|
| Backend Framework | CodeIgniter 4.7.6 (Pola MVC + Service Layer) |
| Bahasa Pemrograman | PHP 8.2+ (`intl`, `mbstring`, `sqlsrv`, `pdo_sqlsrv`) |
| Database | Microsoft SQL Server 2022 (`SQLSRV`, kompatibel dengan ekstensi **MSSQL VS Code**) |
| Frontend | HTML5, CSS3, JavaScript, Bootstrap 5.3, Bootstrap Icons |
| Data Table & Chart | DataTables 1.13, Chart.js 4.4 |
| QR Code | `chillerlan/php-qrcode` v6 (render SVG di server), `html5-qrcode` (pindai kamera di browser) |
| Ekspor PDF & Excel | `dompdf/dompdf` v3.1 (E-Ticket & Laporan PDF), SpreadsheetML XML (`.xls` Laporan Excel) |
| Pengujian | PHPUnit 10.5 (`tests/unit/TiketinFlowTest.php`) |

### Arah Desain Antarmuka (*Blue Box* × *Unslop*)

Antarmuka TIKETIN dirancang menggunakan prinsip **Unslop** (grid spasi 4px, *quiet chrome*, tanpa gradien antar-hue/glow/emoji, hierarki berbasis ukuran & warna) dengan identitas visual yang terinspirasi dari *opening title* anime **Blue Box (*Ao no Hako*)**:

- **Palet Kertas Sketsa Hangat & Biru Cerulea:** Kanvas kertas hangat `#FAF8F4`, permukaan kartu `#FFFFFF`, *sidebar* `#F4F1EA`, teks tinta grafit-indigo `#152031` / `#4C5A6E` / `#707E91`, serta satu aksen utama **Sky-Cerulean** (`#167CE0` / `#2A9DF4`) yang memenuhi rasio kontras AA (≥ 4.5:1) pada teks putih.
- **Tipografi Editorial:** **`Instrument Serif`** untuk *headline* utama dan judul acara unggulan, **`DM Sans`** untuk antarmuka dan navigasi, serta **`JetBrains Mono`** (`tabular-nums`) untuk nomor seri tiket, kode booking, tanggal, dan nominal Rupiah.
- **Detail Khas (*Signature Detail*):** Potongan perforasi sobekan tiket (*semicircular notch* + garis putus-putus + kode seri monospace `ETK-...`) yang hadir konsisten pada kartu *Admission Pass* di hero, ringkasan checkout, dan **Boarding-Pass E-Ticket** horizontal di halaman *Tiket saya*.

---

## 3. Arsitektur Aplikasi

TIKETIN menerapkan arsitektur **MVC CodeIgniter 4** yang dilengkapi **Service Layer** agar seluruh logika transaksi bisnis (penguncian stok, verifikasi *webhook*, penerbitan tiket, validasi check-in, dan pelaporan) terpisah rapi dari *Controller*.

```text
┌──────────────────────────────────────────────────────────────────────┐
│  Presentation Layer (Views: Bootstrap 5 + Blue Box Editorial CSS)    │
│      ↕                                                               │
│  HTTP Filters (csrf, auth, role:super_admin|event_organizer|officer) │
│      ↕                                                               │
│  Controllers (Validasi request, otorisasi kepemilikan, response)     │
│      ↕                                                               │
│  Services Layer (Logika bisnis + Database Transaction & Row Lock)    │
│   ├── BookingService    (Reservasi stok, hitung total, auto-expire)  │
│   ├── PaymentService    (Transaksi bayar, HMAC webhook, idempotency) │
│   ├── TicketService     (Generate e-ticket, PDF, check-in atomik)    │
│   ├── QRCodeService     (Generate SVG QR token via php-qrcode)       │
│   ├── ReportService     (KPI dashboard, ekspor PDF & Excel)          │
│   └── ActivityLogService (Audit log aktivitas pengguna & admin)      │
│      ↕                                                               │
│  Models (13 Model Query Builder CodeIgniter 4)                       │
│      ↕                                                               │
│  Microsoft SQL Server — Database [TiketinDB] (Schema dbo)            │
└──────────────────────────────────────────────────────────────────────┘
        ↑ Callback Payment Gateway (POST /webhooks/payment, HMAC-SHA256)
```

---

## 4. Fitur dan Kesesuaian PRD

| Modul | Deskripsi Implementasi | Cakupan PRD |
|---|---|---|
| **Authentication & RBAC** | Registrasi, login, logout, lupa & reset kata sandi berbatas waktu, *hashing* Bcrypt, manajemen akun aktif/nonaktif, dan pembatasan akses 4 role | FR-001 – FR-007 |
| **Event Management** | CRUD acara, upload poster (nama acak & validasi MIME/ukuran), kategori acara, jadwal, venue, status `draft / published / archived`, penugasan officer, katalog publik, pencarian & filter | FR-008 – FR-017 |
| **Ticket Management** | CRUD kategori tiket (*Early Bird, Regular, VIP*), harga, kuota, periode penjualan, batas maksimal per pesanan, tampilan sisa kuota langsung, penghentian otomatis saat kuota habis, status aktif/nonaktif | FR-018 – FR-025 |
| **Booking / Pemesanan** | Pemilihan kategori & jumlah tiket, pengisian nama/email per peserta, kalkulasi `Subtotal + Admin Fee - Discount` di server, kode booking unik, reservasi stok 15 menit, pembatalan otomatis saat kedaluwarsa, riwayat booking | FR-026 – FR-035 |
| **Payment / Pembayaran** | Ringkasan tagihan, metode QRIS / VA BCA / VA Mandiri / GoPay / OVO / Transfer Manual, simulator *gateway* bertanda tangan, endpoint `POST /webhooks/payment` (verifikasi HMAC-SHA256 & idempotency), verifikasi manual admin, log callback | FR-036 – FR-044 |
| **E-Ticket** | Terbit otomatis setelah lunas, kode tiket & `qr_token` acak kriptografis, render QR SVG, tampilan *boarding-pass* di akun pelanggan, dan unduh **PDF** siap cetak | FR-045 – FR-051 |
| **QR Code Validation** | Login petugas, pemindaian kamera (`html5-qrcode`) dan input manual, verifikasi keaslian tiket, status bayar, otorisasi acara, ubah status atomik `Valid → Used`, tolak tiket ganda, pencatatan waktu check-in & rekap kehadiran | FR-052 – FR-060 |
| **Reporting & Dashboard** | Dashboard KPI + grafik tren penjualan 7 hari (`Chart.js`) + daftar acara terpopuler, serta laporan (Daftar Acara, Penjualan per Kategori, Transaksi Pembayaran, Pendapatan per Acara, Peserta & Kehadiran) ekspor **PDF** & **Excel** | FR-061 – FR-068 |

---

## 5. Hak Akses (RBAC) dan Daftar Route

### Matriks Hak Akses

| Fitur | Super Admin | Event Organizer | Ticket Officer | Customer |
|---|:---:|:---:|:---:|:---:|
| Katalog & detail acara publik | Ya | Ya | Ya | Ya |
| Dashboard statistik | Ya (Semua) | Ya (Acara sendiri) | Tidak | Ya (Ringkasan akun) |
| Kelola pengguna & kategori acara | Ya | Tidak | Tidak | Tidak |
| Kelola acara & kategori tiket | Ya | Ya (Acara sendiri) | Tidak | Tidak |
| Pemesanan & unduh e-ticket | Ya | Ya (Acara sendiri) | Tidak | Ya (Milik sendiri) |
| Verifikasi pembayaran & log webhook | Ya | Ya (Acara sendiri) | Tidak | Tidak |
| Pemindaian & validasi QR check-in | Ya | Ya (Acara sendiri) | Ya (Acara ditugaskan) | Tidak |
| Laporan PDF & Excel | Ya | Ya (Acara sendiri) | Tidak | Riwayat sendiri |

### Daftar Route Utama (`app/Config/Routes.php`)

| Method | Endpoint | Controller::Method | Filter Akses |
|---|---|---|---|
| `GET` | `/` | `HomeController::index` | Publik |
| `GET` | `/events`, `/events/{slug}` | `EventController::index`, `show` | Publik |
| `GET / POST` | `/login`, `/auth/login`, `/register`, `/auth/register`, `/logout` | `AuthController` | Publik / Auth |
| `GET / POST` | `/forgot-password`, `/reset-password/{token}` | `AuthController` | Publik |
| `GET` | `/customer/dashboard`, `/customer/profile` | `CustomerController` | `auth` |
| `GET / POST` | `/customer/bookings`, `/customer/bookings/create/{slug}`, `/customer/bookings/{code}` | `BookingController` | `auth` |
| `POST` | `/customer/payments`, `/customer/payments/{ref}/simulate` | `PaymentController` | `auth` |
| `GET` | `/customer/tickets`, `/customer/tickets/{code}`, `/customer/tickets/{code}/pdf` | `ETicketController` | `auth` |
| `GET` | `/admin/dashboard` | `DashboardController::admin` | `role:super_admin,event_organizer` |
| `GET / POST / PUT / DELETE` | `/admin/events`, `/admin/events/create`, `/admin/events/{id}/edit` | `EventController` | `role:super_admin,event_organizer` |
| `GET / POST` | `/admin/tickets`, `/admin/events/{id}/tickets` | `TicketController` | `role:super_admin,event_organizer` |
| `GET / POST` | `/admin/bookings`, `/admin/payments`, `/admin/payments/{id}/verify` | `BookingController`, `PaymentController` | `role:super_admin,event_organizer` |
| `GET` | `/admin/tickets-issued` | `ETicketController::adminIndex` | `role:super_admin,event_organizer` |
| `GET` | `/admin/reports`, `/admin/reports/export/pdf`, `/admin/reports/export/excel` | `ReportController` | `role:super_admin,event_organizer` |
| `GET / POST` | `/admin/users`, `/admin/categories` | `UserController`, `CategoryController` | `role:super_admin` |
| `GET / POST` | `/admin/checkin`, `/admin/checkin/validate` | `ValidationController` | `role:super_admin,event_organizer,ticket_officer` |
| `GET` | `/admin/settings` | `DashboardController::settings` | `role:super_admin,event_organizer,ticket_officer` |
| `POST` | `/webhooks/payment` | `PaymentController::webhook` | Bebas CSRF (HMAC-SHA256) |

---

## 6. Schema Database (SQL Server) dan ERD

Database menggunakan **Microsoft SQL Server (`TiketinDB`, schema `dbo`)** dengan **13 tabel utama** sesuai PRD Bagian 8. Seluruh tabel dibuat lewat migration (`app/Database/Migrations/2026-12-02-000001_CreateTiketinTables.php`) dan tersedia juga sebagai skrip T-SQL mandiri di `Database/tiketin_mssql.sql`.

| No | Tabel | Kolom Penting | Fungsi |
|---|---|---|---|
| 1 | `roles` | `id`, `role_name` (UQ), `description` | Master hak akses (4 role) |
| 2 | `users` | `id`, `role_id` (FK), `name`, `email` (UQ), `password`, `phone`, `status`, `reset_token`, `deleted_at` | Data pengguna sistem |
| 3 | `event_categories` | `id`, `category_name` (UQ), `description`, `deleted_at` | Kategori acara |
| 4 | `events` | `id`, `organizer_id` (FK), `category_id` (FK), `event_name`, `slug` (UQ), `poster`, `event_date`, `start_time`, `end_time`, `venue`, `address`, `status`, `deleted_at` | Data acara |
| 5 | `ticket_categories` | `id`, `event_id` (FK), `ticket_name`, `price`, `quota`, `reserved_qty`, `sold_qty`, `max_per_order`, `sale_start`, `sale_end`, `status`, `deleted_at` | Kategori tiket dan pelacakan kuota |
| 6 | `bookings` | `id`, `booking_code` (UQ), `user_id` (FK), `event_id` (FK), `booking_date`, `subtotal`, `admin_fee`, `discount`, `total_amount`, `status`, `expired_at` | Header transaksi pemesanan |
| 7 | `booking_items` | `id`, `booking_id` (FK), `ticket_category_id` (FK), `quantity`, `unit_price`, `subtotal`, `attendee_notes` | Detail tiket & snapshot harga saat pesan |
| 8 | `payments` | `id`, `booking_id` (FK), `payment_reference` (UQ), `payment_method`, `amount`, `payment_status`, `paid_at` | Data percobaan & status pembayaran |
| 9 | `e_tickets` | `id`, `booking_item_id` (FK), `ticket_code` (UQ), `attendee_name`, `attendee_email`, `qr_token` (UQ), `status`, `issued_at` | Tiket elektronik & token QR unik |
| 10 | `check_ins` | `id`, `e_ticket_id` (FK), `officer_id` (FK), `checkin_time`, `status`, `notes` | Riwayat validasi check-in (sukses/ditolak) |
| 11 | `payment_logs` | `id`, `payment_id` (FK), `gateway_event_id` (UQ), `payload`, `signature_valid`, `processed_at` | Audit log & idempotency callback webhook |
| 12 | `activity_logs` | `id`, `user_id` (FK), `activity`, `description`, `ip_address`, `created_at` | Audit trail aktivitas penting |
| 13 | `event_officers` | `id`, `event_id` (FK), `officer_id` (FK), `assigned_at` | Relasi penugasan petugas check-in ke acara |

```mermaid
erDiagram
    ROLES ||--o{ USERS : memiliki
    USERS ||--o{ EVENTS : menyelenggarakan
    EVENT_CATEGORIES ||--o{ EVENTS : mengelompokkan
    EVENTS ||--o{ TICKET_CATEGORIES : menyediakan
    USERS ||--o{ BOOKINGS : membuat
    EVENTS ||--o{ BOOKINGS : dipesan_pada
    BOOKINGS ||--|{ BOOKING_ITEMS : berisi
    TICKET_CATEGORIES ||--o{ BOOKING_ITEMS : dicatat_di
    BOOKINGS ||--o{ PAYMENTS : dibayar_melalui
    PAYMENTS ||--o{ PAYMENT_LOGS : mencatat_callback
    BOOKING_ITEMS ||--o{ E_TICKETS : menerbitkan
    E_TICKETS ||--o{ CHECK_INS : divalidasi_pada
    USERS ||--o{ CHECK_INS : dipindai_oleh
    USERS ||--o{ ACTIVITY_LOGS : merekam
    EVENTS ||--o{ EVENT_OFFICERS : menugaskan
    USERS ||--o{ EVENT_OFFICERS : bertugas_di
```

### Aturan Integritas & Akun Demo

- **Rumus Ketersediaan Stok:** `Available = Quota − Reserved Qty − Sold Qty`.
- **Soft Delete:** Diaktifkan pada `users`, `event_categories`, `events`, dan `ticket_categories` agar riwayat transaksi lama tetap utuh.
- **Akun Demo Seeder (`TiketinSeeder`, kata sandi semua akun: `tiketin123`):**

| Role | Email | Nama | Akses Utama |
|---|---|---|---|
| Super Admin | `admin@tiketin.id` | Raka Pradipta | Seluruh portal manajemen, pengguna, kategori, acara, transaksi, laporan |
| Event Organizer | `organizer@tiketin.id` | Nadia Kusuma | Kelola acara milik sendiri, kategori tiket, transaksi, check-in, laporan |
| Ticket Officer | `officer@tiketin.id` | Dimas Wijaya | Pemindai QR & riwayat check-in pada 4 acara yang ditugaskan |
| Customer | `customer@tiketin.id` | Alya Rahmawati | Katalog, checkout, pembayaran, e-ticket QR & PDF, profil |

---

## 7. Penjelasan Kode dan Keamanan

### 7.1 Autentikasi, RBAC, dan Kepemilikan Data

- `AuthController::processLogin()` memverifikasi kata sandi dengan `password_verify()`, meregenerasi session ID (`session()->regenerate()`), memeriksa status akun `active`, lalu mencatat aktivitas login ke `activity_logs`.
- `AuthFilter` memastikan pengguna sudah login dan akunnya masih aktif di database; `RoleFilter` memeriksa kesesuaian role terhadap argumen route (misal `role:super_admin,event_organizer`).
- Pembatasan kepemilikan data diterapkan pada level Model & Service: *Event Organizer* hanya dapat melihat/mengubah acara dengan `organizer_id = user_id`, sedangkan *Ticket Officer* hanya dapat memvalidasi tiket pada acara yang terdaftar di `event_officers`.

### 7.2 Pemesanan dan Pengamanan Stok (Anti-Overselling)

`BookingService::createBooking()` membungkus proses reservasi stok dalam **database transaction** dengan *row-level locking* agar dua transaksi serentak tidak pernah menjual kursi melebihi kuota:

```php
$tcLockSql = $db->DBDriver === 'SQLSRV'
    ? 'SELECT * FROM ticket_categories WITH (UPDLOCK, ROWLOCK) WHERE id = ? AND event_id = ? AND deleted_at IS NULL'
    : 'SELECT * FROM ticket_categories WHERE id = ? AND event_id = ? AND deleted_at IS NULL FOR UPDATE';
$tc = $db->query($tcLockSql, [$ticketCategoryId, $eventId])->getRowArray();

$available = (int) $tc['quota'] - (int) $tc['reserved_qty'] - (int) $tc['sold_qty'];
if ($available < $quantity) {
    $db->transRollback();
    return ['ok' => false, 'message' => 'Stok tiket tidak mencukupi'];
}
```

- Harga total (`Total = (Harga × Quantity) + Admin Fee − Discount`) selalu dihitung ulang di server dan disimpan sebagai *snapshot* pada `booking_items.unit_price`.
- `BookingService::expireOverdueBookings()` otomatis mendeteksi booking `Pending` yang melewati `expired_at` (15 menit), mengubah status menjadi `Expired`, dan mengembalikan `reserved_qty` secara atomik.

### 7.3 Pembayaran, Verifikasi Signature Webhook, dan Idempotency

`PaymentService::handleWebhookCallback()` memproses callback `POST /webhooks/payment` (yang dikecualikan dari CSRF) dengan langkah keamanan berlapis:

1. Membandingkan header `X-Tiketin-Signature` terhadap HMAC-SHA256 payload menggunakan `hash_equals()` untuk mencegah *timing attack*.
2. Memeriksa keunikan `gateway_event_id` pada tabel `payment_logs` (**idempotency**) sehingga callback berulang tidak memproses pelunasan atau menerbitkan tiket dua kali.
3. Mencocokkan nominal pembayaran (`amount`) dengan tagihan booking.
4. Menyimpan setiap percobaan callback ke `payment_logs`, lalu memanggil `settlePaymentAtomic()` yang memindahkan stok `reserved_qty → sold_qty`, mengubah status booking & payment menjadi `Paid`, dan memicu `TicketService::issueTicketsForBooking()`.

### 7.4 E-Ticket, QR Code, dan Check-in Atomik

- `TicketService::issueTicketsForBooking()` menerbitkan satu tiket per kuantitas dengan `ticket_code` unik dan `qr_token` acak 48 karakter heksadesimal (`bin2hex(random_bytes(24))`).
- `QRCodeService` menghasilkan QR Code SVG via `chillerlan/php-qrcode` (tanpa bergantung pada ekstensi GD) yang tampil tajam di browser maupun di dalam dokumen PDF `Dompdf`.
- `TicketService::validateAndCheckIn()` mengunci baris `e_tickets` dengan `WITH (UPDLOCK, ROWLOCK)`, memeriksa wewenang petugas, status pembayaran `Paid`, serta status tiket `Valid` sebelum mengubahnya menjadi `Used`. Percobaan pemindaian ulang atau tiket tidak sah dicatat ke `check_ins` dengan status `rejected`.

### 7.5 Ringkasan Mekanisme Keamanan

- **CSRF Protection:** Aktif global melalui `app/Config/Filters.php` (kecuali `webhooks/payment` yang dilindungi HMAC-SHA256).
- **XSS & SQL Injection:** Seluruh output view menggunakan `esc()` dan seluruh query menggunakan *prepared parameter binding* (`?`) atau Query Builder CI4.
- **Upload Poster Aman:** `EventController::handlePosterUpload()` memvalidasi MIME (`image/jpeg`, `image/png`, `image/webp`), ukuran maksimal 3 MB, dan menyimpan file dengan nama acak (`$file->getRandomName()`).

---

## 8. Pengujian Otomatis dan Webhook

Pengujian integrasi *end-to-end* tersedia di `tests/unit/TiketinFlowTest.php` dan dijalankan langsung terhadap database SQL Server `TiketinDB`:

```powershell
.\vendor\bin\phpunit tests/unit/TiketinFlowTest.php
```

Skenario yang diuji otomatis (**22/22 assertions lolos**):

1. Pembuatan booking & penambahan `reserved_qty` secara atomik.
2. Pembuatan transaksi pembayaran (`QRIS`).
3. Penolakan callback webhook dengan signature palsu (**HTTP 401**).
4. Penerimaan callback webhook bertanda tangan **HMAC-SHA256** valid, perpindahan stok `reserved_qty → sold_qty`, dan penerbitan e-ticket.
5. Penanganan **idempotent** saat `gateway_event_id` yang sama dikirim ulang.
6. Render QR Code SVG (`data:image/svg+xml;base64,...`), render PDF E-Ticket (`%PDF-`), ekspor Laporan PDF (`%PDF-`), dan ekspor Laporan Excel (`<Workbook`).
7. Validasi check-in pertama oleh *Ticket Officer* berhasil (`Valid → Used`), lalu pemindaian ulang tiket yang sama ditolak (`already_used`).

---

## 9. Cara Menjalankan

### Prasyarat

- PHP 8.2+ dengan ekstensi `intl`, `mbstring`, `sqlsrv`, dan `pdo_sqlsrv`
- Composer 2.x
- Microsoft SQL Server 2012+ (lokal pada `localhost:1433`, dapat dipantau melalui ekstensi **SQL Server (mssql)** di VS Code)
- Microsoft ODBC Driver for SQL Server

### Langkah Instalasi

Buka terminal pada folder `Quiz - Pertemuan 14`:

```powershell
# 1. Pasang dependensi PHP (CI4, php-qrcode, dompdf)
composer install

# 2. Salin file konfigurasi environment jika belum ada
if (-not (Test-Path .env)) { Copy-Item .env.example .env }

# 3. Buat database TiketinDB (dapat juga dijalankan melalui ekstensi MSSQL VS Code)
sqlcmd -S localhost -E -C -i Database/create_database.sql

# 4. Jalankan migrasi 13 tabel dan seeder data awal
php spark migrate
php spark db:seed TiketinSeeder

# 5. Jalankan server pengembangan lokal
php spark serve
```

Buka `http://localhost:8080` pada browser. Untuk melihat seluruh daftar route aktif, jalankan `php spark routes`.

---

## 10. Dokumentasi Tampilan (Demo End-to-End)

### A. Pengunjung & Katalog Publik

**1. Beranda — Hero *Blue Box* & *Physical Admission Pass***

Halaman utama menampilkan sapuan kuas biru cerulea *Blue Box* di atas kanvas kertas hangat, *headline* `Instrument Serif`, bilah pencarian acara, dan pratinjau fisik kartu tiket ber-QR Code di sisi kanan.

![Beranda Hero](documentation/01-beranda-hero.png)

**2. Beranda — Pilihan Pekan Ini (Tata Letak Editorial Asimetris) & Jadwal Terdekat**

Satu kartu *lead* lebar dengan indikator keterisian kursi dipasangkan bersama dua kartu horizontal ringkas serta filter kategori acara.

![Beranda Editorial](documentation/02-beranda-editorial.png)

**3. Daftar Acara (`/events`)**

Menampilkan 6 acara aktif dengan foto asli, *date stamp*, sisa kuota langsung, pencarian kata kunci, filter kategori, dan pengurutan jadwal.

![Daftar Acara](documentation/03-daftar-acara.png)

**4. Detail Acara & Pemilihan Kategori Tiket (`/events/{slug}`)**

Menampilkan deskripsi lengkap, jadwal, lokasi, dan panel pilihan kategori tiket (*Early Bird, Regular, VIP Workshop*) beserta sisa kuota masing-masing.

![Detail Acara](documentation/04-detail-acara.png)

**5. Halaman Masuk & Registrasi (`/login`, `/register`)**

Halaman login menyediakan tombol pengisian cepat untuk menguji keempat role PRD secara langsung.

![Halaman Login](documentation/05-login.png)

![Halaman Registrasi](documentation/06-register.png)

---

### B. Customer Portal

**1. Dashboard Pelanggan (`/customer/dashboard`)**

Menampilkan ringkasan tiket aktif, pemesanan lunas, menunggu pembayaran, total pembelian, riwayat pemesanan terbaru, dan akses cepat ke e-ticket.

![Dashboard Customer](documentation/07-customer-dashboard.png)

**2. Checkout & Pengisian Data Peserta (`/customer/bookings/create/{slug}`)**

Jumlah formulir peserta menyesuaikan kuantitas tiket secara otomatis, disertai ringkasan biaya real-time (`Subtotal + Biaya Layanan Rp5.000`).

![Halaman Checkout](documentation/08-checkout.png)

**3. Detail Booking Kedaluwarsa & Lunas (`/customer/bookings/{code}`)**

Booking yang melewati batas waktu pembayaran otomatis berstatus `Expired` dan melepaskan kembali stok reservasi; booking berstatus `Paid` langsung menampilkan daftar e-ticket yang diterbitkan beserta tombol buka QR dan unduh PDF.

![Booking Expired](documentation/09-booking-expired.png)

![Booking Lunas](documentation/10-booking-paid.png)

**4. Tiket Saya — *Boarding-Pass* E-Ticket (`/customer/tickets`)**

Seluruh e-ticket milik pelanggan ditampilkan sebagai kartu *boarding-pass* horizontal berfoto acara, pemisah sobekan vertikal, QR Code SVG, serta tombol **Perbesar QR** dan **Unduh PDF**.

![Tiket Saya](documentation/11-tiket-saya.png)

**5. Detail E-Ticket & Token QR (`/customer/tickets/{code}`)**

Menampilkan informasi lengkap peserta, acara, lokasi, token QR kriptografis, gambar QR Code besar, serta aksi unduh PDF dan cetak.

![Detail E-Ticket QR](documentation/12-detail-eticket.png)

**6. Profil Akun & Riwayat Aktivitas (`/customer/profile`)**

Pelanggan dapat memperbarui data diri, mengubah kata sandi, dan memantau log aktivitas akunnya.

![Profil Customer](documentation/13-customer-profile.png)

---

### C. Event Organizer Portal

**1. Dashboard Event Organizer (`/admin/dashboard`)**

Statistik, grafik tren pendapatan 7 hari, acara terpopuler, dan transaksi terbaru dibatasi secara otomatis hanya untuk acara milik organizer yang sedang login.

![Dashboard Organizer](documentation/14-organizer-dashboard.png)

**2. Kelola Acara & Form Tambah Acara (`/admin/events`, `/admin/events/create`)**

Organizer dapat melihat, menambah, mengubah, mengarsipkan acara miliknya, mengunggah poster, serta menugaskan *Ticket Officer*.

![Data Acara Organizer](documentation/15-organizer-events.png)

![Form Tambah Acara](documentation/16-organizer-event-form.png)

**3. Kelola Kategori Tiket & Kuota (`/admin/tickets`)**

Menampilkan kuota total, jumlah reservasi, terjual, sisa tersedia, serta formulir penambahan kategori tiket baru.

![Kategori Tiket Organizer](documentation/17-organizer-tickets.png)

---

### D. Super Admin Portal

**1. Dashboard Super Admin (`/admin/dashboard`)**

Menampilkan statistik keseluruhan sistem (total pendapatan, tiket terjual, acara aktif, rekap check-in), grafik tren pendapatan 7 hari (`Chart.js`), peringkat acara terpopuler, dan transaksi terbaru.

![Dashboard Admin](documentation/18-admin-dashboard.png)

**2. Kelola Pengguna & Kategori Acara (`/admin/users`, `/admin/categories`)**

Menu khusus Super Admin untuk CRUD akun pengguna, filter role, aktivasi/penonaktifan akun, serta manajemen kategori acara.

![Kelola Pengguna](documentation/19-admin-users.png)

![Kelola Kategori Acara](documentation/20-admin-categories.png)

**3. Manajemen Pemesanan & Pembayaran (`/admin/bookings`, `/admin/payments`)**

Menampilkan seluruh pemesanan dengan filter status, data pembayaran dengan verifikasi manual, serta **Log Notifikasi Payment Gateway** (status validasi signature & idempotency).

![Data Pemesanan](documentation/21-admin-bookings.png)

![Data Pembayaran & Log Webhook](documentation/22-admin-payments.png)

**4. Laporan & Ekspor PDF / Excel (`/admin/reports`)**

Menyediakan 5 tab laporan (Penjualan per Kategori, Daftar Acara, Transaksi Pembayaran, Pendapatan per Acara, Peserta & Kehadiran) dengan filter acara/tanggal serta tombol **Unduh PDF** dan **Unduh Excel**.

![Laporan Admin](documentation/23-admin-reports.png)

**5. Pengaturan & Audit Log Sistem (`/admin/settings`)**

Menampilkan profil pengelola, ringkasan konfigurasi sistem (biaya layanan, batas waktu pembayaran, endpoint webhook), serta audit log aktivitas sistem.

![Pengaturan & Audit Log](documentation/24-admin-settings.png)

---

### E. Ticket Officer & Validasi QR Check-in

**1. Halaman Pemindai QR Check-in (`/admin/checkin`)**

Petugas hanya melihat menu operasional *Validasi QR* dan *Pengaturan* khusus acara yang ditugaskan. Mendukung pemindaian kamera langsung (`html5-qrcode`) maupun input manual kode tiket/token QR.

![Halaman Check-in Officer](documentation/25-officer-checkin.png)

**2. Penolakan Tiket yang Sudah Digunakan**

Saat petugas memindai ulang tiket yang sudah berstatus `Used` (`ETK-260101`), sistem menolak dengan kartu umpan balik merah beserta waktu check-in sebelumnya dan mencatat percobaan tersebut ke riwayat validasi.

![Validasi Check-in Ditolak](documentation/26-checkin-rejected-used.png)

---

## 11. Struktur Proyek

```text
Quiz - Pertemuan 14/
├── app/
│   ├── Config/
│   │   ├── Autoload.php
│   │   ├── Database.php
│   │   ├── Filters.php
│   │   ├── Routes.php
│   │   ├── Security.php
│   │   └── Session.php
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── BookingController.php
│   │   ├── CategoryController.php
│   │   ├── CustomerController.php
│   │   ├── DashboardController.php
│   │   ├── ETicketController.php
│   │   ├── EventController.php
│   │   ├── HomeController.php
│   │   ├── PaymentController.php
│   │   ├── ReportController.php
│   │   ├── TicketController.php
│   │   ├── UserController.php
│   │   └── ValidationController.php
│   ├── Database/
│   │   ├── Migrations/2026-12-02-000001_CreateTiketinTables.php
│   │   └── Seeds/TiketinSeeder.php
│   ├── Filters/
│   │   ├── AuthFilter.php
│   │   └── RoleFilter.php
│   ├── Helpers/tiketin_helper.php
│   ├── Models/ (13 Model untuk 13 tabel PRD)
│   ├── Services/
│   │   ├── ActivityLogService.php
│   │   ├── BookingService.php
│   │   ├── PaymentService.php
│   │   ├── QRCodeService.php
│   │   ├── ReportService.php
│   │   └── TicketService.php
│   └── Views/
│       ├── admin/ (dashboard, events, tickets, categories, bookings, payments, tickets_issued, checkin, reports, users, settings)
│       ├── auth/ (login, register, forgot, reset)
│       ├── customer/ (dashboard, bookings, tickets, profile)
│       ├── layouts/ (public.php, admin.php)
│       ├── pdf/ (eticket.php, report.php)
│       └── public/ (home, events, event_detail)
├── Database/
│   ├── create_database.sql
│   ├── tiketin_mssql.sql
│   └── tiketin_schema.sql
├── documentation/ (26 screenshot hasil demo aplikasi)
├── public/
│   └── assets/
│       ├── css/tiketin.css
│       └── img/ (hero-bluebox.svg & 6 foto acara di img/events/)
├── tests/unit/TiketinFlowTest.php
├── .env.example
├── composer.json
├── README.md
└── spark
```
