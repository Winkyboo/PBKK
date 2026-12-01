# Latihan Pertemuan 13 PBKK: Laravel Hello World

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777bb4)
![Composer](https://img.shields.io/badge/Composer-2.x-885630)

| Nama | NRP | Mata Kuliah | Kelas |
|---|---|---|---|
| Willy Marcelius | 5025241096 | Pemrograman Berbasis Kerangka Kerja | D |

---

## 1. Deskripsi

Latihan ini menyiapkan project menggunakan **Laravel** dan **Composer**, lalu mengubah route utama agar menampilkan tulisan **Hello, World!**. Saat browser mengirim request `GET /`, Laravel menjalankan route di `routes/web.php` dan mengembalikan tulisan sebagai HTML.

## 2. Lingkungan dan Persiapan

Versi yang digunakan saat mengerjakan latihan:

| Komponen | Versi | Perintah untuk memeriksa |
|---|---|---|
| PHP | 8.2.12 | `php -v` |
| Composer | 2.11.1 | `composer -V` |
| Laravel Framework | 12.74.0 | Tercatat di `composer.lock` |

PHP dan Composer harus dapat dijalankan dari terminal. Di Windows, jika perintah `php` belum dikenali, tambahkan folder PHP (misalnya `C:\xampp\php`) ke `PATH`, kemudian buka terminal baru.

Project Laravel dibuat menggunakan Composer. Untuk membuat salinan project baru dari folder induk:

```powershell
composer create-project laravel/laravel "Latihan 9 - Pertemuan 13" "^12.0"
Set-Location "Latihan 9 - Pertemuan 13"
```

Jika project diambil dari repository dan folder `vendor` belum tersedia, buka terminal pada folder project dan pasang dependensi:

```powershell
composer install
```

File `.env` berisi konfigurasi lokal dan tidak disimpan di repository. Jika file ini belum ada, salin konfigurasi contoh:

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

Jika `APP_KEY` masih kosong, buat application key satu kali:

```powershell
php artisan key:generate
```

Pada project baru yang dibuat dengan `composer create-project`, Composer menyiapkan `.env` dan application key secara otomatis.

## 3. Route Hello World

Route web Laravel didefinisikan di `routes/web.php`. Pada latihan ini, route bawaan `/` diubah menjadi:

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '<h1><b>Hello, World!</b></h1>';
});
```

`Route::get('/', ...)` menangani request GET ke halaman utama. Closure mengembalikan string HTML langsung ke browser, sehingga latihan ini tidak memerlukan controller atau Blade view. Elemen `<h1>` menampilkan judul dan `<b>` membuat tulisannya tebal.

| Method | URL | File | Hasil |
|---|---|---|---|
| GET | `/` | `routes/web.php` | Hello, World! |

## 4. Menjalankan Aplikasi

Dari folder `Latihan 9 - Pertemuan 13`, jalankan server pengembangan Laravel:

```powershell
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser. Halaman menampilkan **Hello, World!** dalam huruf tebal. Hentikan server dengan `Ctrl + C`.

Jika port 8000 sedang digunakan, pilih port lain:

```powershell
php artisan serve --port=8080
```

![Tampilan Web](documentation/result.png)

## 5. Alur Request

```text
Browser -- GET / --> routes/web.php --> closure --> HTML "Hello, World!"
```

## 6. Struktur Proyek

```text
Latihan 9 - Pertemuan 13/
├── app/                    # Kode aplikasi Laravel
├── bootstrap/               # Bootstrap dan konfigurasi awal aplikasi
├── public/                  # Titik masuk aplikasi
├── resources/               # Asset dan view bawaan project
├── routes/
│   └── web.php              # Route Hello World
├── storage/                 # Log dan file yang dibuat saat aplikasi berjalan
├── .env.example             # Contoh konfigurasi environment
├── artisan                  # CLI Laravel
├── composer.json            # Dependensi dan perintah Composer
└── composer.lock            # Versi dependensi yang dipasang
```

Folder `vendor` berisi dependensi Composer dan tidak perlu disimpan di repository. Project ini tidak membutuhkan database untuk menampilkan halaman Hello World.

## 7. Troubleshooting

| Masalah | Solusi |
|---|---|
| `php` tidak dikenali di terminal | Tambahkan folder PHP ke `PATH`, lalu buka terminal baru. |
| `composer` tidak dikenali di terminal | Pasang Composer dan buka terminal baru. |
| `No application encryption key has been specified.` | Pastikan `.env` sudah dibuat, lalu jalankan `php artisan key:generate`. |
| Port 8000 tidak dapat digunakan | Jalankan server dengan port lain, misalnya `php artisan serve --port=8080`. |
| Halaman Laravel welcome masih muncul | Pastikan perubahan `routes/web.php` sudah disimpan, lalu jalankan `php artisan route:clear` dan muat ulang halaman. |
