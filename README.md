# SPK Pemilihan E-Wallet Terbaik (SAW)

Aplikasi Sistem Pendukung Keputusan Pemilihan E-Wallet Terbaik pada Mahasiswa Universitas Bahaudin Mudhary Madura Menggunakan Metode Simple Additive Weighting (SAW).

## Kebutuhan Sistem

- PHP 8.2+
- Composer
- MySQL / MariaDB

## Cara Install

1. Salin file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
2. Pasang dependensi Laravel:
   ```bash
   composer install
   ```
3. Generate application key:
   ```bash
   php artisan key:generate
   ```
4. Atur konfigurasi database dan akun admin awal di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=spk_ewallet_saw
   DB_USERNAME=root
   DB_PASSWORD=

   ADMIN_USERNAME=admin
   ADMIN_PASSWORD=isi_password_admin
   ```
5. Buat database `spk_ewallet_saw` di MySQL, lalu jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```
6. Jalankan server lokal:
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

## Akun Admin Awal

Akun admin dibuat oleh `DatabaseSeeder` menggunakan nilai `ADMIN_USERNAME` dan `ADMIN_PASSWORD` dari file `.env`.

## Pengujian

Jalankan semua pengujian dengan perintah:
```bash
php artisan test
```
