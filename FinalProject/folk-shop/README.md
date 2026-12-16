# Final Project PBKK (Laravel 12) — FolkShop (TOKOKU) Multi-Seller E-Commerce Platform

### Identitas Kelompok

| No. | Nama Anggota | NRP |
| :---: | --- | :---: |
| 1 | **Rennard Filbert Tanjaya** | `5025241122` |
| 2 | **Willy Marcelius** | `5025241096` |
| 3 | **Nathanael Oliver Amadhika Yuswana** | `5025241109` |

| Informasi Proyek | Keterangan |
| --- | --- |
| **Mata Kuliah** | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| **Kelas** | D |
| **Proyek** | Final Project / Evaluasi Akhir Semester (EAS) — **FolkShop (TOKOKU)** Multi-Seller E-Commerce Web Application |
| **Framework & Stack** | Laravel 12 (PHP 8.2–8.5, MySQL / MariaDB, Blade Templates, Bootstrap 5.3, Bootstrap Icons 1.11, Chart.js 4.4, Vanilla ES6+) |

---

## Ringkasan Proyek

**FolkShop (TOKOKU)** adalah platform e-commerce multi-kategori dan multi-seller berbasis web yang terinspirasi dari Shopee, dibangun menggunakan **Laravel 12** sebagai backend framework dan **MySQL** sebagai database relasional. Aplikasi ini dirancang dengan prinsip **Modern Minimalist E-Commerce** (*Content-First*, *Predictable Hierarchy*, *Low Visual Noise*, dan *Consistent Feedback*) untuk mempermudah pengguna dalam mencari produk kebutuhan harian maupun karya lokal, mengelola keranjang lintas toko, hingga menyelesaikan transaksi secara aman dan terstruktur.

Aplikasi mendukung **8 kategori produk** dari **3 toko resmi terverifikasi** dengan **16 foto produk realistis** (`.jpg`), serta memisahkan pengalaman pengguna berbasis **Role-Based Access Control (RBAC)** untuk 3 peran utama: **Admin**, **Seller (Penjual)**, dan **Customer (Pembeli)**.

| Modul Utama | URL Utama | Role yang Diizinkan | Fitur Kunci |
| --- | --- | --- | --- |
| **Authentication & RBAC** | `/login`, `/register`, `/logout`, `/account/profile` | Publik / Semua Role | Registrasi sebagai Pembeli atau langsung Penjual (membuat toko otomatis), login aman (`bcrypt` + regenerasi sesi + redirect sesuai role + tombol *Isi Cepat* 3 role), aktivasi akun, & fitur *Buka Toko* bagi Pembeli |
| **Storefront & Product Discovery** | `/`, `/products`, `/products/{slug}`, `/stores/{slug}` | Publik | Navbar sticky putih `64px` + dropdown kategori, *Compact Hero Banner* berdekorasi halus, *Horizontal Category Pills*, Promo Terbatas + *countdown*, filter multi-kriteria + *shimmer skeleton loader* (aman *bfcache*), & halaman profil toko |
| **Detail Produk & Varian** | `/products/{slug}` | Publik | Layout split 50/50 (galeri `1:1` + *thumbnail switcher*; detail + pemilih varian & validasi stok real-time), *quantity stepper*, CTA nonaktif (`Stok Habis`) saat stok `0`, serta 3 tab (**Deskripsi**, **Spesifikasi**, **Ulasan**) |
| **Keranjang, Wishlist, Alamat & Checkout** | `/cart`, `/wishlist`, `/account/addresses`, `/checkout` | `customer`, `seller`, `admin` | Keranjang dikelompokkan per toko (split 65/35 sticky summary), stepper & checkbox AJAX real-time, CRUD penuh Buku Alamat (tambah, edit modal, set utama, hapus), kurir per toko (`Hemat`, `Reguler`, `Express`), validasi voucher real-time (`FOLK10`, `HEMAT25K`, `WELCOME15`), & transaksi atomik `DB::transaction` + `lockForUpdate` pemecahan pesanan per toko |
| **Pembayaran, Pesanan & Invoice** | `/orders`, `/orders/{code}`, `.../payment`, `.../invoice` | `customer`, `seller`, `admin` | Transfer Bank/VA, QRIS, E-Wallet, COD; unggah bukti transfer & **Simulasi Bayar Instan (Demo)**; tab status horizontal, timeline pengiriman + No. Resi, konfirmasi diterima, pembatalan (stok kembali atomik), ulasan & rating, serta cetak **Invoice** |
| **Seller Center** | `/seller/dashboard`, `/seller/products`, `/seller/orders`, `/seller/reports` | `seller` | Dashboard KPI & 2 grafik Chart.js, alert stok menipis (`<= 5`), CRUD produk + preview gambar, kelola pesanan & input No. Resi, pengaturan profil toko, serta laporan penjualan (ekspor **CSV** & cetak **PDF**) |
| **Admin Panel** | `/admin/dashboard`, `/admin/payments`, `/admin/stores`, `/admin/reports` | `admin` | Dashboard GMV platform & distribusi kategori Chart.js, CRUD Kategori / Produk / Pengguna / Voucher, verifikasi/suspend toko, verifikasi bukti pembayaran, kelola semua pesanan, serta laporan platform (**CSV** & **PDF**) |

---

## Daftar Isi

1. [Arsitektur Database & ERD (12 Tabel Relasional)](#1-arsitektur-database--erd-12-tabel-relasional)
2. [Alur Transaksi End-to-End (Checkout Multi-Seller hingga Ulasan)](#2-alur-transaksi-end-to-end-checkout-multi-seller-hingga-ulasan)
3. [Lingkungan Pengembangan, Tech Stack, & Modern Minimalist Design System](#3-lingkungan-pengembangan-tech-stack--modern-minimalist-design-system)
4. [Katalog 16 Produk (8 Kategori, 3 Toko) & Akun Demo (3 Role)](#4-katalog-16-produk-8-kategori-3-toko--akun-demo-3-role)
5. [Arsitektur MVC + Service Layer & Daftar Route](#5-arsitektur-mvc--service-layer--daftar-route)
6. [Hak Akses (RBAC) & Mekanisme Keamanan Transaksi](#6-hak-akses-rbac--mekanisme-keamanan-transaksi)
7. [Langkah Instalasi dan Menjalankan Aplikasi](#7-langkah-instalasi-dan-menjalankan-aplikasi)
8. [Skenario Pengujian (Feature Test & UAT)](#8-skenario-pengujian-feature-test--uat)
9. [Dokumentasi Tampilan (Screenshot)](#9-dokumentasi-tampilan-screenshot)
10. [Struktur Folder Proyek](#10-struktur-folder-proyek)

---

## 1. Arsitektur Database & ERD (12 Tabel Relasional)

Skema database `db_folkshop` dibangun menggunakan **Laravel Migrations** yang mencakup **12 tabel domain relasional** ber-Foreign Key (InnoDB `utf8mb4`), dilengkapi file dump SQL siap impor ([`database/db_folkshop.sql`](database/db_folkshop.sql) dan `../database.sql`).

```mermaid
erDiagram
    users ||--o| stores : memiliki_toko
    users ||--o{ shipping_addresses : menyimpan_alamat
    users ||--o{ cart_items : mengisi_keranjang
    users ||--o{ wishlists : menyukai
    users ||--o{ orders : memesan
    users ||--o{ reviews : menulis_ulasan
    stores ||--o{ products : menjual
    categories ||--o{ products : mengelompokkan
    products ||--o{ cart_items : dipilih_di
    products ||--o{ wishlists : disimpan_di
    products ||--o{ order_items : dirinci_di
    products ||--o{ reviews : dinilai_di
    stores ||--o{ orders : menerima_pesanan
    vouchers ||--o{ orders : memberi_diskon
    orders ||--|{ order_items : berisi
    orders ||--|| payments : dibayar_melalui
    orders ||--o{ reviews : mengizinkan_ulasan
    users ||--o{ payments : memverifikasi

    users {
        bigint id PK
        varchar name
        varchar email UK
        varchar phone
        enum role "admin, seller, customer"
        boolean is_active
    }
    stores {
        bigint id PK
        bigint user_id FK
        varchar name
        varchar slug UK
        varchar city
        boolean is_verified
        enum status "active, suspended"
    }
    categories {
        bigint id PK
        varchar name
        varchar slug UK
        varchar icon
        boolean is_active
    }
    products {
        bigint id PK
        bigint store_id FK
        bigint category_id FK
        varchar sku UK
        varchar name
        varchar slug UK
        decimal price
        decimal original_price
        int stock
        boolean is_flash_sale
        int sold_count
    }
    shipping_addresses {
        bigint id PK
        bigint user_id FK
        varchar label
        varchar recipient_name
        text address_line
        varchar city
        boolean is_default
    }
    cart_items {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
        int quantity
        boolean is_selected
    }
    wishlists {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
    }
    vouchers {
        bigint id PK
        varchar code UK
        enum type "percentage, fixed"
        decimal value
        decimal min_purchase
        decimal max_discount
        int quota
        int used_count
    }
    orders {
        bigint id PK
        varchar order_code UK
        bigint user_id FK
        bigint store_id FK
        bigint voucher_id FK
        decimal subtotal
        decimal shipping_cost
        decimal discount_amount
        decimal total_amount
        varchar tracking_number
        enum status "pending_payment, processing, shipped, completed, cancelled"
    }
    order_items {
        bigint id PK
        bigint order_id FK
        bigint product_id FK
        varchar product_name
        decimal product_price
        int quantity
        decimal subtotal
    }
    payments {
        bigint id PK
        bigint order_id FK
        varchar payment_code UK
        enum method "bank_transfer, qris, ewallet, cod"
        decimal amount
        enum status "unpaid, waiting_verification, paid, rejected, refunded"
        bigint verified_by FK
    }
    reviews {
        bigint id PK
        bigint user_id FK
        bigint product_id FK
        bigint order_id FK
        tinyint rating
        text comment
    }
```

### Integritas Stok & Kalkulasi Total Transaksi

$$\text{Total Pesanan} = \max\bigl(0,\; \text{Subtotal Produk} + \text{Ongkos Kirim per Toko} - \text{Diskon Voucher}\bigr)$$

* Saat `OrderService::checkout()` dijalankan, stok setiap produk dikunci secara atomik menggunakan `DB::transaction` + `lockForUpdate()` untuk mencegah *overselling*.
* Keranjang yang berisi produk dari beberapa toko otomatis dipecah menjadi pesanan (`orders`) dan tagihan (`payments`) terpisah per toko dengan `checkout_batch` yang sama dan pembagian diskon voucher proporsional.
* Jika pesanan dibatalkan sebelum dikirim, stok produk otomatis dikembalikan secara atomik.

---

## 2. Alur Transaksi End-to-End (Checkout Multi-Seller hingga Ulasan)

```mermaid
flowchart LR
    A[Customer Cari & Filter Produk] --> B[Tambah ke Keranjang / Beli Langsung]
    B --> C[Checkout: Pilih Alamat, Kurir per Toko, Voucher & Metode Bayar]
    C --> D["OrderService::checkout()<br/>DB::transaction & lockForUpdate Stok"]
    D -->|COD| E[Order: Processing]
    D -->|Non-COD| F[Order: Pending Payment]
    F -->|Upload Bukti Transfer| G[Admin Verifikasi Pembayaran]
    F -->|Simulasi Bayar Instan| E
    G -->|Disetujui| E
    G -->|Ditolak| F
    E --> H[Seller Proses & Input No. Resi]
    H --> I[Order: Shipped]
    I --> J[Customer Konfirmasi Diterima]
    J --> K[Order: Completed & Tambah Sold Count]
    K --> L[Customer Tulis Ulasan & Cetak Invoice]
```

---

## 3. Lingkungan Pengembangan, Tech Stack, & Modern Minimalist Design System

| Komponen | Teknologi / Spesifikasi |
| --- | --- |
| **Sistem Operasi** | Windows 11 |
| **Server Lokal & Database** | XAMPP / Laragon (MySQL / MariaDB port `3306`) |
| **Backend Framework** | Laravel `12.x` (`laravel/framework: ^12.0`, PHP `8.2 – 8.5`) |
| **UI & Frontend** | Blade Templates, Bootstrap `5.3.3`, Bootstrap Icons `1.11.3`, Custom Modern Minimalist CSS (`public/css/folkshop.css`), Vanilla ES6+ (`public/js/folkshop.js`) |
| **Tipografi** | Google Fonts — *Inter* & *Plus Jakarta Sans* dengan `font-variant-numeric: tabular-nums` pada seluruh angka harga, diskon, stok, dan total |
| **Visualisasi Grafik** | Chart.js `4.4.7` (Tren Pendapatan Seller, Distribusi Status Pesanan, Tren GMV Platform, & Distribusi Produk per Kategori) |
| **Design System Palette (60-30-10)** | Canvas `#FFFFFF` · Subtle `#F4F4F5` · Border `#E4E4E7` · Text `#18181B` / `#52525B` · Brand Primary `#0F172A` · Accent `#D97706` · Success `#0D9488` · Danger `#DC2626` |
| **UI Edge States** | *Shimmer Skeleton Loader*, *Empty State* informatif, *Inline Error State* (`#DC2626`), *Out-of-Stock State* (`opacity: 0.65` + tombol `disabled`), & notifikasi *Toast* (XSS-safe) |

---

## 4. Katalog 16 Produk (8 Kategori, 3 Toko) & Akun Demo (3 Role)

### 4.1 Daftar 3 Toko Resmi & 16 Produk Seeded (`DatabaseSeeder`)

Seluruh 16 produk dilengkapi **foto produk realistis berformat `.jpg` (1:1)** yang tersimpan lokal di `folk-shop/public/uploads/products/` (14 foto studio e-commerce + 2 foto resolusi tinggi Unsplash untuk *Kopi Arabika Gayo* & *Buku Jurnal Kulit A5*, ditambah `default-product.svg` sebagai fallback), harga coret diskon, status Promo Terbatas, serta 2 produk dengan stok menipis (`<= 5`) untuk demonstrasi notifikasi restok Seller:

| No. | Nama Produk | Kategori | Toko & Kota | Harga | Catatan Demo |
| :---: | --- | --- | --- | :---: | --- |
| 1 | **Headphone Wireless ANC Studio Folk S2** | Elektronik & Gadget | Karya Tech Official · Bandung | Rp 489.000 | Promo Terbatas (-30%) |
| 2 | **Mechanical Keyboard 75% Hot-Swap Warm Cream** | Elektronik & Gadget | Karya Tech Official · Bandung | Rp 625.000 | Promo Terbatas; ada di Wishlist Rennard |
| 3 | **Charger GaN 65W 3-Port Fast Charging Compact** | Elektronik & Gadget | Karya Tech Official · Bandung | Rp 219.000 | Sedang Diskon |
| 4 | **Kemeja Linen Oversize Terracotta Unisex** | Fashion & Pakaian | Loom & Linen Studio · Yogyakarta | Rp 185.000 | Promo Terbatas |
| 5 | **Jaket Chore Canvas Heritage Olive** | Fashion & Pakaian | Loom & Linen Studio · Yogyakarta | Rp 329.000 | **Stok menipis (4 unit)** — demo alert Seller |
| 6 | **Lampu Meja Keramik Terracotta Warm Glow** | Rumah & Dekorasi | Nusantara Craft & Living · Surabaya | Rp 249.000 | Promo Terbatas; ada di Wishlist Rennard |
| 7 | **Set Cangkir & Teko Keramik Artisan 4 Pcs** | Rumah & Dekorasi | Nusantara Craft & Living · Surabaya | Rp 275.000 | Produk Artisan |
| 8 | **Kopi Arabika Gayo Honey Process 250g** | Kopi & Kuliner | Nusantara Craft & Living · Surabaya | Rp 88.000 | Terlaris (312 terjual); ada di Cart Rennard |
| 9 | **Teh Artisan Melati & Chamomile Kaleng 80g** | Kopi & Kuliner | Nusantara Craft & Living · Surabaya | Rp 69.000 | Loose Leaf Artisan |
| 10 | **Serum Wajah Niacinamide 5% + Centella 30ml** | Kesehatan & Kecantikan | Loom & Linen Studio · Yogyakarta | Rp 112.000 | Promo Terbatas |
| 11 | **Lilin Aromaterapi Soy Wax Sandalwood & Vanilla** | Kesehatan & Kecantikan | Nusantara Craft & Living · Surabaya | Rp 95.000 | Soy Wax Alami |
| 12 | **Buku Jurnal Kulit A5 Dotted 120gsm Refillable** | Hobi & Alat Tulis | Nusantara Craft & Living · Surabaya | Rp 128.000 | **Stok menipis (3 unit)** — demo alert Seller |
| 13 | **Tumbler Vacuum Stainless 750ml Terracotta Matte** | Olahraga & Outdoor | Karya Tech Official · Bandung | Rp 149.000 | Promo Terbatas; ada di Cart Rennard |
| 14 | **Matras Yoga Anti-Slip TPE 6mm + Tali Strap** | Olahraga & Outdoor | Loom & Linen Studio · Yogyakarta | Rp 179.000 | Anti-Slip TPE |
| 15 | **Ransel Laptop Kanvas Anti-Air 15.6 Inch Sand** | Tas & Aksesori | Loom & Linen Studio · Yogyakarta | Rp 295.000 | Promo Terbatas |
| 16 | **Tote Bag Kanvas Tenun Nusantara Everyday** | Tas & Aksesori | Loom & Linen Studio · Yogyakarta | Rp 135.000 | Kanvas 14oz |

### 4.2 Akun Demo 3 Role & Kode Voucher (`DatabaseSeeder`)

Seluruh akun demo menggunakan kata sandi **`password123`** *(tersedia tombol **Isi Cepat** 3 role di halaman `/login`)*:

| Role | Nama | Email | Password | Portal Tujuan & Skenario |
| --- | --- | --- | --- | --- |
| **Admin** | **Admin Folkshop** | `admin@folkshop.id` | `password123` | `/admin/dashboard` — Verifikasi bukti transfer `FS-20261213-G707` & kelola platform |
| **Seller 1** | **Willy Marcelius** (*Nusantara Craft & Living*) | `willy@folkshop.id` | `password123` | `/seller/dashboard` — Proses pesanan `FS-20261212-F606` & alert stok Jurnal A5 (3) |
| **Seller 2** | **Nathanael Oliver Amadhika Yuswana** (*Karya Tech Official*) | `nathan@folkshop.id` | `password123` | `/seller/dashboard` — Katalog gadget & elektronik |
| **Seller 3** | **Mario Napitupulu** (*Loom & Linen Studio*) | `mario@folkshop.id` | `password123` | `/seller/dashboard` — Alert stok Jaket Chore Canvas (4) & pesanan dikirim |
| **Customer 1** | **Rennard Filbert Tanjaya** | `rennard@folkshop.id` | `password123` | `/` — Sudah punya 2 item keranjang lintas toko, 2 wishlist, 2 alamat, & riwayat order |
| **Customer 2** | **Adriel Mahira Dharma** | `adriel@folkshop.id` | `password123` | `/` — Punya pesanan & bukti transfer `FS-20261213-G707` menunggu verifikasi Admin |

**Kode Voucher Aktif:**
* `FOLK10` — Diskon `10%` (min. belanja Rp 100.000, maks. diskon Rp 50.000)
* `HEMAT25K` — Potongan langsung `Rp 25.000` (min. belanja Rp 150.000)
* `WELCOME15` — Diskon pengguna baru `15%` (min. belanja Rp 75.000, maks. diskon Rp 40.000)

---

## 5. Arsitektur MVC + Service Layer & Daftar Route

Logika transaksi kritikal dipisahkan ke dalam **Service Layer** dan **Helper**:
* `app/Services/OrderService.php` — Menangani transaksi checkout atomik (`DB::transaction` + `lockForUpdate()`), pemecahan pesanan per toko, kalkulasi diskon voucher proporsional, pembatalan pesanan dengan pengembalian stok, dan pembaruan status pembayaran/pengiriman.
* `app/Http/Middleware/EnsureUserHasRole.php` — Memastikan pengguna aktif (`is_active`) dan hanya dapat mengakses route sesuai role (`customer`, `seller`, `admin`).
* `app/Support/Format.php` & Blade directive `@rupiah(...)` — Pemformatan mata uang Rupiah yang konsisten di seluruh view.

### Ringkasan 87 Route (`folk-shop/routes/web.php`)

| Area / Middleware | Method & Endpoint | Controller | Fungsi |
| --- | --- | --- | --- |
| **Publik** | `GET /`, `/products`, `/products/{slug}`, `/stores/{slug}` | `HomeController`, `CatalogController` | Beranda, katalog filter/sort, detail produk, & halaman toko |
| **Autentikasi** | `GET/POST /login`, `/register`, `POST /logout` | `AuthController` | Login, registrasi (pembeli/penjual), dan logout aman |
| **Belanja & Akun (`auth`)** | `/cart/*`, `/checkout/*`, `/wishlist/*`, `/account/*` | `CartController`, `CheckoutController`, `WishlistController`, `AccountController` | Keranjang AJAX, validasi voucher & checkout, wishlist, profil, CRUD buku alamat, & buka toko |
| **Pesanan Customer (`auth`)** | `/orders`, `/orders/{code}`, `.../payment`, `.../proof`, `.../simulate`, `.../confirm-received`, `.../cancel`, `.../reviews`, `.../invoice` | `CustomerOrderController` | Riwayat pesanan, pembayaran, upload bukti/simulasi, terima/batal, ulasan, & cetak invoice |
| **Seller Center (`role:seller`)** | `/seller/dashboard`, `/seller/products/*`, `/seller/orders/*`, `/seller/store`, `/seller/reports/*` | `Seller\*Controller` | Dashboard KPI & grafik, CRUD produk, proses pesanan & resi, profil toko, laporan & ekspor CSV |
| **Admin Panel (`role:admin`)** | `/admin/dashboard`, `/admin/categories/*`, `/admin/products/*`, `/admin/users/*`, `/admin/vouchers/*`, `/admin/stores/*`, `/admin/orders/*`, `/admin/payments/*`, `/admin/reports/*` | `Admin\*Controller` | Dashboard GMV, CRUD master data, verifikasi/suspend toko, approve/reject pembayaran, & laporan platform |

---

## 6. Hak Akses (RBAC) & Mekanisme Keamanan Transaksi

### Matriks Hak Akses

| Fitur | Admin | Seller | Customer | Guest |
| --- | :---: | :---: | :---: | :---: |
| Storefront, Katalog, Detail Produk, & Profil Toko | Ya | Ya | Ya | Ya |
| Keranjang, Wishlist, Buku Alamat, Checkout, Pembayaran, & Ulasan | Ya | Ya* | Ya | Tidak |
| Buka Toko (Upgrade Role ke Seller) | Kelola Semua | Sudah Punya | Ya | Daftar Seller |
| Seller Center (Produk, Pesanan Masuk, Resi, Laporan Toko) | Tidak | Ya (Toko Sendiri) | Tidak | Tidak |
| Admin Panel (GMV, Verifikasi Bayar/Toko, CRUD Master, Users) | Ya | Tidak | Tidak | Tidak |

*\*Seller tidak dapat membeli produk dari tokonya sendiri.*

### Praktik Keamanan yang Diterapkan

* **Proteksi CSRF & XSS:** Token `@csrf` wajib di seluruh form `POST/PUT/PATCH/DELETE` serta header `X-CSRF-TOKEN` pada permintaan AJAX keranjang & voucher; seluruh output Blade otomatis ter-escape (`{{ ... }}`) dan pesan toast dirender via `textContent`.
* **Password & Sesi Aman:** Hashing memakai `bcrypt` (`Hash::make`), regenerasi sesi saat login, serta validasi status akun `is_active` pada setiap akses.
* **Proteksi Upload File:** Validasi ekstensi/MIME dan ukuran file untuk gambar produk & bukti transfer, ditambah `.htaccess` pada `public/uploads/`.
* **Anti-Overselling & Integritas Data:** Transaksi checkout dibungkus `DB::transaction` dengan penguncian baris `lockForUpdate()` untuk mencegah *race condition* stok.

---

## 7. Langkah Instalasi dan Menjalankan Aplikasi

### 7.1 Prasyarat

* **PHP 8.2 – 8.5** *(Catatan: Laravel 12.x belum kompatibel penuh dengan PHP 8.6; gunakan PHP 8.2–8.5 via XAMPP, Laragon, atau Laravel Herd)* dengan ekstensi `pdo_mysql`, `mbstring`, `openssl`, `zip`, dan `curl` aktif.
* **MySQL / MariaDB** aktif di port `3306` (misalnya melalui XAMPP Control Panel).
* **Composer 2.x** sudah terpasang.

### 7.2 Instalasi Dependensi & Konfigurasi `.env`

```powershell
cd folk-shop
composer install
Copy-Item .env.example .env
php artisan key:generate
```

*(Jika di Windows terjadi kendala download arsip `.zip` lewat cURL saat `composer install`, jalankan `$env:COMPOSER_IPRESOLVE="4"; composer install` atau `composer install --prefer-source`.)*

Pastikan konfigurasi database berikut sesuai di `folk-shop/.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_folkshop
DB_USERNAME=root
DB_PASSWORD=
```

### 7.3 Menyiapkan Database `db_folkshop`

Pilih salah satu cara berikut:

* **Cara A (Direkomendasikan — via Laravel Artisan):** Buat database kosong bernama `db_folkshop` di phpMyAdmin (`http://localhost/phpmyadmin`), lalu jalankan:
  ```powershell
  php artisan migrate:fresh --seed
  ```
* **Cara B (Impor SQL Langsung):** Impor file [`database/db_folkshop.sql`](database/db_folkshop.sql) (atau `../database.sql`) melalui phpMyAdmin. File sudah mencakup `CREATE DATABASE db_folkshop`, 12 tabel relasional, foreign key, dan seluruh data awal.

### 7.4 Menjalankan Server Lokal

```powershell
php artisan serve
```

Buka browser dan akses **`http://127.0.0.1:8000`**.

---

## 8. Skenario Pengujian (Feature Test & UAT)

### 8.1 Pengujian Otomatis (PHPUnit / Laravel Test)

```powershell
cd folk-shop
php artisan test
```

Suite pengujian utama di `folk-shop/tests/Feature/FolkShopTest.php` telah terverifikasi **11 / 11 test lulus (114 assertions)** serta **42 / 42 halaman** lintas Guest, Customer, Seller, dan Admin merender `HTTP 200` tanpa error.

### 8.2 Hasil Pengujian End-to-End & UAT

| No. | Skenario Pengujian | Hasil yang Diharapkan | Status |
| :---: | --- | --- | :---: |
| 1 | Registrasi (Customer & Seller), login, dan redirect sesuai role | Akun tersimpan dengan `bcrypt`; login mengarahkan ke Storefront / Seller / Admin sesuai role. | Lulus |
| 2 | Pencarian, filter multi-kriteria, sorting, & *skeleton loader* katalog | 16 produk terfilter akurat; *skeleton loader* muncul saat filter/sort (aman tombol *Back*) & *empty state* saat nihil. | Lulus |
| 3 | Detail produk: *thumbnail switcher*, varian stok, & state `Stok Habis` | Varian memvalidasi stok real-time; saat stok `0` gambar meredup dan tombol CTA `disabled`. | Lulus |
| 4 | Keranjang AJAX (checkbox per toko/item, stepper) & validasi voucher | Subtotal & badge keranjang terupdate otomatis; voucher `FOLK10` / `HEMAT25K` tervalidasi. | Lulus |
| 5 | Checkout lintas 2 toko (split order atomik + lock stok) | 1 checkout memecah menjadi 2 order terpisah per toko dan mengurangi stok secara akurat. | Lulus |
| 6 | Pembayaran: Upload bukti transfer (Admin Approve/Reject) & Simulasi Instan | Status berubah dari `pending_payment` ke `processing`; bukti tampil di antrean verifikasi Admin. | Lulus |
| 7 | Seller proses pesanan & input resi → Customer konfirmasi diterima & ulas | Status mengalir `processing` → `shipped` → `completed`, `sold_count` bertambah, & ulasan tersimpan. | Lulus |
| 8 | Pembatalan pesanan, CRUD Buku Alamat, Wishlist, & Pengaturan Profil | Pembatalan mengembalikan stok otomatis; alamat dapat ditambah, diedit (modal), dijadikan utama, & dihapus. | Lulus |
| 9 | Cetak Invoice & Ekspor Laporan Penjualan (CSV & PDF) | Invoice dan laporan Seller/Admin tampil bersih dengan `@media print` serta ekspor CSV valid. | Lulus |
| 10 | Isolasi RBAC (Customer, Seller, Admin) | Akses lintas role ditolak (`403 Forbidden`) oleh middleware `EnsureUserHasRole`. | Lulus |

---

## 9. Dokumentasi Tampilan (Screenshot)

Seluruh tangkapan layar aplikasi di bawah ini diambil langsung dari aplikasi FolkShop (resolusi desktop `1440×900`) dan tersimpan di folder [`../Documentation/`](../Documentation/).

### 9.1 Storefront & Autentikasi (Publik)

#### Beranda Storefront (`/`)
Compact Hero Banner, Category Pills, Promo Terbatas (Flash Sale), dan Rekomendasi Produk Terlaris.
![Beranda FolkShop](../Documentation/01-home.png)

#### Katalog Produk & Sidebar Filter (`/products`)
Pencarian produk, filter multi-kriteria (kategori, rentang harga, lokasi toko, rating minimal), sorting, dan grid 4 kolom.
![Katalog Produk FolkShop](../Documentation/02-catalog.png)

#### Detail Produk (`/products/{slug}`)
Layout split 50/50 dengan foto produk, pemilih varian & indikator stok real-time, kartu toko, serta tab Deskripsi, Spesifikasi, dan Ulasan Pembeli.
![Detail Produk FolkShop](../Documentation/03-product-detail.png)

#### Profil Toko Resmi (`/stores/{slug}`)
Header toko terverifikasi, statistik rating/produk/terjual, dan daftar produk khusus toko tersebut.
![Profil Toko FolkShop](../Documentation/04-store-profile.png)

#### Halaman Login & Isi Cepat 3 Role (`/login`)
Autentikasi dengan tombol *Isi Cepat Akun Demo* untuk peran Pembeli, Penjual, dan Admin.
![Login FolkShop](../Documentation/05-login.png)

---

### 9.2 Customer Experience

#### Keranjang Belanja Per Toko (`/cart`)
Pengelompokan item berdasarkan toko, checkbox pilih toko/item, stepper kuantitas AJAX, dan ringkasan belanja real-time.
![Keranjang Belanja FolkShop](../Documentation/06-cart.png)

#### Checkout Multi-Seller & Voucher (`/checkout`)
Pemilihan buku alamat, pengiriman lintas beberapa toko (split order atomik), metode pembayaran, serta validasi voucher promo (`FOLK10` / `HEMAT25K`).
![Checkout Multi-Seller FolkShop](../Documentation/07-checkout.png)

#### Riwayat Pesanan & Tab Status (`/orders`)
Pemantauan status transaksi (*Menunggu Pembayaran*, *Diproses*, *Dikirim*, *Selesai*, *Dibatalkan*) beserta aksi pembayaran dan konfirmasi pesanan.
![Riwayat Pesanan FolkShop](../Documentation/08-orders.png)

#### Cetak Invoice Pesanan (`/orders/{code}/invoice`)
Halaman invoice terstruktur siap cetak/PDF (`@media print`) dengan rincian toko, alamat pengiriman, item, ongkir, diskon voucher, dan total bayar.
![Invoice Pesanan FolkShop](../Documentation/09-invoice.png)

---

### 9.3 Seller Center & Admin Panel

#### Dashboard Seller Center (`/seller/dashboard`)
KPI penjualan toko, grafik pendapatan 7 hari terakhir (Chart.js), notifikasi stok menipis (`≤ 5`), dan pesanan masuk terbaru.
![Dashboard Seller Center FolkShop](../Documentation/10-seller-dashboard.png)

#### Kelola Produk Seller (`/seller/products`)
CRUD katalog produk toko lengkap dengan SKU, badge Flash Sale, stok, jumlah terjual, dan status aktif/nonaktif.
![Kelola Produk Seller FolkShop](../Documentation/11-seller-products.png)

#### Dashboard Admin Panel (`/admin/dashboard`)
Monitoring GMV platform, grafik pendapatan 14 hari terakhir (Chart.js), antrean verifikasi pembayaran, dan statistik lintas role.
![Dashboard Admin Panel FolkShop](../Documentation/12-admin-dashboard.png)

#### Verifikasi Pembayaran (`/admin/payments`)
Antrean bukti pembayaran transfer bank pelanggan dengan aksi Setujui (*Approve*) atau Tolak (*Reject*) beserta catatan verifikasi.
![Verifikasi Pembayaran FolkShop](../Documentation/13-admin-payments.png)

#### Laporan Penjualan Platform (`/admin/reports`)
Rekapitulasi transaksi lintas toko dengan filter rentang tanggal, performa per toko, produk terlaris platform, serta ekspor CSV dan cetak PDF.
![Laporan Penjualan Platform FolkShop](../Documentation/14-admin-reports.png)

---

## 10. Struktur Folder Proyek

```text
FinalProject/
├── Documentation/                               # 14 tangkapan layar dokumentasi aplikasi (01-home.png – 14-admin-reports.png)
├── database.sql                                 # Dump MySQL siap impor (phpMyAdmin / CLI)
├── README.md                                    # Dokumentasi proyek, ERD, & panduan instalasi
└── folk-shop/                                   # Aplikasi Web Laravel 12
    ├── app/
    │   ├── Http/
    │   │   ├── Controllers/
    │   │   │   ├── AccountController.php        # Profil, password, CRUD buku alamat, & Buka Toko
    │   │   │   ├── AuthController.php           # Login, Register, Logout
    │   │   │   ├── CartController.php           # Keranjang AJAX per toko
    │   │   │   ├── CatalogController.php        # Katalog filter, detail produk, & profil toko
    │   │   │   ├── CheckoutController.php       # Validasi voucher & proses checkout multi-seller
    │   │   │   ├── CustomerOrderController.php  # Pesanan, pembayaran, ulasan, & invoice
    │   │   │   ├── HomeController.php           # Storefront beranda
    │   │   │   ├── WishlistController.php       # Toggle & daftar wishlist
    │   │   │   ├── Seller/                      # Dashboard, Product, Order, StoreProfile, Report
    │   │   │   └── Admin/                       # Dashboard, Category, Product, Store, Order, Payment, User, Voucher, Report
    │   │   └── Middleware/
    │   │       └── EnsureUserHasRole.php        # Middleware RBAC (admin, seller, customer)
    │   ├── Models/                              # 12 Model Eloquent berelasi
    │   ├── Services/
    │   │   └── OrderService.php                 # Transaksi atomik DB::transaction & lockForUpdate
    │   └── Support/
    │       └── Format.php                       # Helper format mata uang (@rupiah)
    ├── database/
    │   ├── migrations/                          # 12 tabel domain + tabel sistem Laravel
    │   ├── seeders/
    │   │   └── DatabaseSeeder.php               # 6 akun tim/demo, 3 toko, 8 kategori, 16 produk, 3 voucher, 8 order
    │   └── db_folkshop.sql                      # Salinan dump MySQL
    ├── public/
    │   ├── css/folkshop.css                     # Modern Minimalist Design System (#FFFFFF / #F4F4F5 / #0F172A)
    │   ├── js/folkshop.js                       # Toast, Countdown, Stepper, Gallery/Variant, Skeleton Loader, Demo Fill
    │   └── uploads/
    │       ├── .htaccess                        # Proteksi direktori upload
    │       ├── products/                        # 16 foto produk realistis (.jpg) + default-product.svg
    │       ├── payments/                        # Bukti transfer pembayaran (termasuk sample-transfer-proof.svg)
    │       └── stores/                          # Aset toko
    ├── resources/views/
    │   ├── layouts/                             # storefront.blade.php, dashboard.blade.php, partials/dashboard-nav.blade.php
    │   ├── components/                          # product-card.blade.php
    │   ├── auth/                                # login.blade.php, register.blade.php
    │   ├── storefront/                          # home, catalog, product-detail, store, partials/catalog-filters
    │   ├── customer/                            # cart, checkout, wishlist, account/, orders/
    │   ├── seller/                              # dashboard, products/, orders/, store-edit, reports
    │   └── admin/                               # dashboard, categories/, products/, stores/, orders/, payments/, users/, vouchers/, reports
    ├── routes/
    │   └── web.php                              # 87 route (Publik, Auth, Customer, Seller Center, & Admin Panel)
    ├── tests/
    │   └── Feature/FolkShopTest.php             # 11 automated tests (114 assertions)
    ├── .env.example                             # Template konfigurasi environment
    ├── composer.json
    └── artisan
```
