# Saung Lembayung - UAS Rekayasa Web (Laravel)

Aplikasi web profil dan manajemen restoran masakan Sunda **Saung Lembayung**. Project ini dibuat untuk memenuhi tugas UAS mata kuliah **Rekayasa Web**, Prodi Sistem Informasi, Universitas Pamulang.

## Fitur Utama
- **Halaman Publik (tanpa login):** Beranda, daftar Menu Kami (dengan filter kategori, pencarian live, dan detail menu), halaman Promo aktif, halaman Ulasan pelanggan (lengkap dengan form kirim ulasan dan tampilan balasan resmi admin), Tentang Kami, serta Kontak.
- **Login Admin Manual:** Autentikasi menggunakan `username` dan `password` dengan proteksi middleware `auth`, rate limiting login, dan logout aman.
- **Dashboard Admin:** Ringkasan statistik restoran dan data terbaru.
- **CRUD Data Menu & Promo:** Tambah, lihat detail, edit, dan hapus data lengkap dengan upload gambar (validasi format/ukuran, preview gambar, dan hapus file lama otomatis).
- **Kelola Ulasan:** Moderasi ulasan pelanggan (tanggapi/balas ulasan, tampilkan/sembunyikan di website, dan hapus ulasan spam).
- **DataTables & Export PDF:** Fitur pencarian, sorting, pagination, serta export laporan data menu ke PDF (DomPDF).
- **Validasi Server-Side:** Pesan error menggunakan Bahasa Indonesia.
- **Seeder & Feature Test:** Data awal siap pakai beserta automated test (PHPUnit).

## Teknologi
- PHP 8.3+
- Laravel 12
- MySQL
- Bootstrap 5 (CDN), Bootstrap Icons, Google Fonts
- jQuery + DataTables (CDN)
- SweetAlert2
- barryvdh/laravel-dompdf

> Semua aset frontend dimuat via CDN sehingga tidak perlu menjalankan `npm install` atau `npm run build`.

## Kebutuhan Sistem
- PHP >= 8.3 (ekstensi standar Laravel: mbstring, openssl, pdo_mysql, fileinfo, gd)
- Composer
- MySQL / MariaDB (Laragon / XAMPP)

## Cara Instalasi (Lokal)

1. **Buat database MySQL**
   ```sql
   CREATE DATABASE db_uas_251011700032 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **Masuk ke folder project & install dependency**
   ```bash
   cd crud_uas_251011700032
   composer install
   ```

3. **Salin file environment & generate key**
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

4. **Atur koneksi database di `.env`**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_uas_251011700032
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Migrasi database + seeder**
   ```bash
   php artisan migrate --seed
   ```

6. **Buat symbolic link storage (untuk menampilkan gambar upload)**
   ```bash
   php artisan storage:link
   ```

7. **Jalankan aplikasi**
   ```bash
   php artisan serve
   ```
   Buka di browser: `http://127.0.0.1:8000`

## Akun Login Default
- **Username:** `admin`
- **Password:** `admin123`

## Menjalankan Test
```bash
php artisan test
```

---
**UAS Rekayasa Web** | Prodi Sistem Informasi, Universitas Pamulang