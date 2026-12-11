# Bank Sampah

Aplikasi pengelolaan bank sampah berbasis web yang dibangun dengan Laravel. Sistem ini menghubungkan admin, petugas, dan nasabah dalam pencatatan setoran sampah, pengelolaan harga, penarikan saldo, laporan, profil, dan notifikasi.

## Fitur
- Login dan register
- Reset password
- Laporan dan export pdf
- Grafik dan statistik
- kalkulasi otomatis saat input harga nasabah (petugas)
- approval tarik saldo
- request tarik saldo
- buku tabungan (riwayat)
- kalkulator estimasi harga (nasabah)
- Notifikasi
- Filter


### Admin
- Dashboard ringkasan data
- Pengelolaan pengguna petugas
- Mengaktifkan atau menonaktifkan akun
- Pengelolaan jenis dan harga sampah
- Laporan bulanan setoran dan pratinjau laporan

### Petugas
- Dashboard aktivitas
- Input setoran nasabah
- Pilih jenis sampah dan menghitung nilai setoran
- Melihat, mengubah, dan menghapus riwayat setoran
- Memproses persetujuan atau penolakan penarikan saldo
- Mengelola notifikasi

### Nasabah
- Dashboard saldo dan informasi tabungan
- Kalkulator estimasi nilai sampah
- Buku tabungan beserta detail setoran dan penarikan
- Pengajuan penarikan saldo beserta bukti pencairan
- Notifikasi
- Pengelolaan profil dan foto

## Teknologi

- PHP 8.3
- Laravel 13
- Blade Template
- SQLite atau MySQL/MariaDB
- Tailwind CSS 4 dan Vite
- DomPDF untuk laporan PDF
- PHPUnit untuk pengujian

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer
- Node.js dan npm
- XAMPP dengan Apache dan PHP
- Ekstensi PHP yang umum digunakan oleh Laravel, seperti `pdo_sqlite` atau `pdo_mysql`

## Instalasi di Windows dengan XAMPP

1. Pindahkan atau clone project ke folder web XAMPP:

   ```powershell
   cd C:\xampp\htdocs
   git clone <URL_REPOSITORY> bank_sampah
   cd C:\xampp\htdocs\bank_sampah
   ```

2. Instal dependensi PHP dan JavaScript:

   ```powershell
   composer install
   npm install
   ```

3. Buat file environment:

   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   ```

4. Siapkan database.

   Default project menggunakan SQLite dan menyertakan file `database/database.sqlite`. Pastikan baris berikut tersedia di `.env`:

   ```dotenv
   DB_CONNECTION=sqlite
   ```

   Jalankan migrasi dan seeder:

   ```powershell
   php artisan migrate --seed
   php artisan db:seed --class=MetodePencairanSeeder
   php artisan storage:link
   ```

   Untuk reset database lengkap saat pengembangan:

   ```powershell
   php artisan migrate:fresh --seed
   php artisan db:seed --class=MetodePencairanSeeder
   ```

5. Build aset frontend:

   ```powershell
   npm run build
   ```

6. Jalankan aplikasi melalui Apache XAMPP atau server bawaan Laravel:

   ```powershell
   php artisan serve
   ```

   Akses melalui `http://127.0.0.1:8000`, atau gunakan URL virtual host dari Apache XAMPP.

Untuk mode pengembangan sekaligus menjalankan server aplikasi, antrean, log, dan Vite:

```powershell
composer run dev
```

## Akun Seeder

Password untuk semua akun bawaan adalah `password123`.

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@gmail.com` | `password123` |
| Petugas | `petugas@gmail.com` | `password123` |
| Nasabah | `nasabah@gmail.com` | `password123` |

Jangan gunakan akun bawaan pada lingkungan produksi.

## Konfigurasi Database

### SQLite

```dotenv
DB_CONNECTION=sqlite
```

Pastikan file `database/database.sqlite` tersedia.

### MySQL/MariaDB

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bank_sampah
DB_USERNAME=root
DB_PASSWORD=
```

Lalu buat database `bank_sampah` dan jalankan:

```powershell
php artisan migrate --seed
php artisan db:seed --class=MetodePencairanSeeder
```

## Struktur Direktori Utama

```text
app/Http/Controllers/  # Controller admin, petugas, nasabah, dan autentikasi
app/Http/Middleware/   # Middleware hak akses berdasarkan role
app/Models/            # Model setoran, penarikan, sampah, dan pengguna
database/migrations/   # Struktur tabel database
database/seeders/      # Data awal pengguna dan jenis sampah
resources/views/       # Tampilan Blade untuk setiap role
routes/web.php         # Rute aplikasi
public/                # Entry point dan aset publik
```

## Perintah Berguna

```powershell
# Jalankan migrasi
php artisan migrate

# Migrasi dan isi data awal
php artisan migrate --seed

# Isi metode pencairan
php artisan db:seed --class=MetodePencairanSeeder

# Jalankan server aplikasi
php artisan serve

# Jalankan pengembangan frontend
npm run dev

# Build aset produksi
npm run build

# Jalankan pengujian
php artisan test

# Format kode PHP
./vendor/bin/pint

# Bersihkan cache konfigurasi
php artisan optimize:clear
```

## Pengujian

```powershell
composer test
```

## Lisensi

Project ini menggunakan lisensi MIT sebagaimana skeleton Laravel. Lihat [MIT License](https://opensource.org/licenses/MIT) untuk informasi lisensi.
