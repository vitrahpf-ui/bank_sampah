# Bank Sampah

## Deskripsi Singkat

Bank Sampah adalah aplikasi web untuk mengelola aktivitas bank sampah secara digital. Aplikasi ini memfasilitasi admin, petugas, dan nasabah dalam pencatatan setoran sampah, pengelolaan harga sampah, pencairan saldo, laporan bulanan, profil pengguna, dan notifikasi.

## Fitur Utama

### Admin
- Dashboard ringkasan data
- Pengelolaan pengguna petugas
- Pengaktifan dan penonaktifan akun
- Pengelolaan jenis serta harga sampah
- Penyajian laporan bulanan

### Petugas
- Dashboard aktivitas
- Pencatatan setoran sampah nasabah
- Pengelolaan riwayat setoran
- Persetujuan atau penolakan penarikan saldo
- Pengelolaan notifikasi

### Nasabah
- Dashboard saldo dan riwayat tabungan
- Kalkulator estimasi nilai sampah
- Buku tabungan beserta detail setoran
- Pengajuan penarikan saldo
- Penerimaan notifikasi
- Pengelolaan profil

## Teknologi yang Digunakan

- PHP 8.3
- Laravel 13
- Blade Template
- SQLite / MySQL
- Tailwind CSS 4
- Vite
- DomPDF

## Cara Instalasi

### Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- XAMPP atau MySQL jika tidak menggunakan SQLite

### Langkah Instalasi

1. Masuk ke folder proyek:

   ```powershell
   cd C:\xampp\htdocs\bank_sampah
   ```

2. Instal dependensi:

   ```powershell
   composer install
   npm install
   ```

3. Buat file konfigurasi:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

4. Konfigurasi database SQLite pada `.env`:

   ```dotenv
   DB_CONNECTION=sqlite
   ```

   Pastikan file `database/database.sqlite` tersedia.

   Jika menggunakan MySQL, ubah konfigurasi database pada `.env`:

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=bank_sampah
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. Jalankan migrasi dan seeder:

   ```powershell
   php artisan migrate --seed
   php artisan db:seed --class=MetodePencairanSeeder
   php artisan storage:link
   ```

6. Bangun aset frontend:

   ```powershell
   npm run build
   ```

## Cara Menjalankan Project

### Menggunakan Laravel Artisan

```powershell
php artisan serve
```

Buka aplikasi melalui `http://127.0.0.1:8000`.

### Menggunakan Mode Pengembangan

```powershell
composer run dev
```

Perintah tersebut menjalankan server aplikasi, antrean, log Laravel, dan Vite secara bersamaan.

### Akun untuk Pengujian

Password untuk semua akun berikut adalah `password123`.

| Peran | Email |
|---|---|
| Admin | `admin@gmail.com` |
| Petugas | `petugas@gmail.com` |
| Nasabah | `nasabah@gmail.com` |

## Preview Tampilan

Preview tampilan dapat ditambahkan dengan menyimpan tangkapan layar pada folder `docs/screenshots/` lalu menampilkan gambar pada README, misalnya:

```markdown
![Dashboard](docs/screenshots/dashboard.png)
```

## Perintah Pengujian

```powershell
php artisan test
```
