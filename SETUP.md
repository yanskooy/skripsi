# Setup Aplikasi SPK Karyawan

## Persyaratan
- PHP >= 7.3 (atau 8.0+)
- Composer
- MySQL/MariaDB
- Web Server (Apache/Nginx) atau PHP Built-in Server

## Instalasi

### 1. Setup Database
Buat database MySQL:
```sql
CREATE DATABASE spk_karyawan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Konfigurasi Environment
Copy file `.env.example` menjadi `.env` (jika belum ada):
```bash
cp .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=spk_karyawan
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Generate Application Key
```bash
php artisan key:generate
```

### 4. Generate JWT Secret
```bash
php artisan jwt:secret
```

### 5. Run Migrations
```bash
php artisan migrate
```

### 6. Seed Database (Optional)
```bash
php artisan db:seed
```

Ini akan membuat data sample:
- **Admin**: username: `admin`, password: `password`
- **Karyawan**: username: `budi`, password: `password`
- **Karyawan**: username: `sari`, password: `password`
- **Karyawan**: username: `ahmad`, password: `password`

### 7. Create Storage Link
```bash
php artisan storage:link
```

### 8. Start Server
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## Akses Aplikasi

### Web Interface
- Login: `http://localhost:8000/login`
- Dashboard Karyawan: `http://localhost:8000/karyawan/dashboard`
- Dashboard Admin: `http://localhost:8000/admin/dashboard`

### API Endpoints
Base URL: `http://localhost:8000/api/v1`

Lihat file `API_DOCUMENTATION.md` untuk dokumentasi lengkap API.

## Default Credentials

### Admin
- Username: `admin`
- Password: `password`

### Karyawan
- Username: `budi`
- Password: `password`

## Troubleshooting

### Error: JWT Secret not set
```bash
php artisan jwt:secret
```

### Error: Storage link not found
```bash
php artisan storage:link
```

### Error: Permission denied (storage)
```bash
chmod -R 775 storage bootstrap/cache
```

### Error: Class not found
```bash
composer dump-autoload
```

## Catatan Penting

1. **Lokasi Kantor Default**: -6.2088, 106.8456 (Jakarta)
   - Edit di seeder atau langsung di database untuk mengubah lokasi kantor

2. **Jarak Maksimal Absensi**: 500 meter dari lokasi kantor

3. **Foto Selfie**: Disimpan di `storage/app/public/selfies/`

4. **Perhitungan Gaji**: 
   - Insentif: ≥90% = Rp 300.000, 80-89% = Rp 150.000, <80% = Rp 0
   - Bonus: 5% dari total penjualan bulanan (approved only)

## Development

### Menjalankan Tests
```bash
php artisan test
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## Production

Sebelum deploy ke production:

1. Set `APP_ENV=production` di `.env`
2. Set `APP_DEBUG=false` di `.env`
3. Run:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

