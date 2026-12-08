# Rumah Sarapan Pak Nardi

Aplikasi web pemesanan sarapan, menu harian, dan katering acara berbasis **Laravel** dan **Filament**.

## Tech Stack

- **PHP** `^8.3`
- **Laravel** `^13.17`
- **Filament** `^5.11` (Admin Panel)
- **Tailwind CSS** `^4.0` & **Vite** `^8.0`
- **Pest** `^4.7` (Testing)
- **SQLite** (konfigurasi default pada `.env.example`)

## Fitur Utama

### Sisi Pelanggan
- **Menu Harian (`/`)**: Menampilkan daftar menu berdasarkan hari dalam seminggu, kategori, dan kuota harian yang tersedia.
- **Pemesanan Reguler (`POST /order`)**: Pemesanan menu harian dengan pilihan waktu pengiriman dan metode pembayaran.
- **Pesanan Khusus / Katering Acara (`/pesanan-khusus`)**: Formulir pengajuan pesanan dalam jumlah besar atau kebutuhan acara khusus.
- **Pelacakan Pesanan (`/tracking`)**: Memantau status pesanan.
- **Autentikasi & Riwayat (`/login`, `/register`, `/pesanan-saya`)**: Login/registrasi pelanggan dan melihat daftar pesanan pribadi.

### Panel Admin (`/admin`)
Dikelola menggunakan Filament Admin Panel dengan resource berikut:
- **Manajemen Menu**: Kategori (`CategoryResource`), Daftar Makanan (`FoodItemResource`), dan Jadwal Menu Harian (`DailyMenuResource`).
- **Transaksi & Pesanan**: Pesanan Reguler (`OrderResource`) dan Pesanan Khusus (`SpecialOrderResource`).
- **Sistem**: Notifikasi Aplikasi (`AppNotificationResource`) dan Pengguna (`UserResource`).
- **Dashboard Widget**: Ringkasan statistik (`StatsOverview`).

## Cara Menjalankan di Lokal

1. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

2. **Konfigurasi Environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Siapkan Database & Seeder**
   Pastikan file `database/database.sqlite` tersedia (jika menggunakan SQLite), lalu jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --seed
   ```
   Seeder (`DatabaseSeeder`) menyediakan data awal kategori, menu makanan, jadwal menu harian, contoh pesanan, serta akun demo:
   - **Admin**: `admin@catering.test` / `password`
   - **Pelanggan**: `budi@gmail.com` / `password`

4. **Build Aset & Jalankan Server**
   ```bash
   npm run build
   php artisan serve
   ```
   Atau jalankan server, queue listener, dan Vite secara bersamaan:
   ```bash
   composer run dev
   ```

5. **Menjalankan Pengujian**
   ```bash
   php artisan test
   ```
