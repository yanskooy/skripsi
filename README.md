# SPK Kinerja & Gaji Karyawan Berbasis Absensi dan Penjualan

## 📋 Deskripsi Aplikasi

Aplikasi Sistem Pendukung Keputusan (SPK) untuk mengelola kinerja dan gaji karyawan berdasarkan data absensi dan penjualan. Sistem ini menghitung otomatis insentif kehadiran dan bonus penjualan untuk menentukan total gaji bulanan karyawan.

---

## 👥 Aktor Sistem

### 1. Karyawan
- Melakukan absensi dengan selfie dan verifikasi lokasi (≤ 500m dari kantor)
- Melihat data kehadiran dan riwayat absensi
- Input data penjualan harian
- Melihat bonus hasil penjualan
- Melihat gaji bulanan (gaji pokok + insentif + bonus)

### 2. Admin
- Monitoring absensi semua karyawan
- Monitoring penjualan karyawan
- Monitoring total gaji & bonus
- Menyetujui atau mengoreksi data penjualan
- Export laporan (PDF/Excel)

---

## ⚙️ Fitur Utama

### 📱 Fitur Karyawan

| Fitur | Deskripsi |
|-------|-----------|
| **Absensi Selfie & Lokasi** | Karyawan wajib melakukan selfie dan sistem memeriksa apakah lokasi ≤ 500 meter dari kantor |
| **Lihat Riwayat Absensi** | Menampilkan daftar hadir dan keterlambatan |
| **Input Penjualan** | Karyawan memasukkan data transaksi penjualan (tanggal, produk, jumlah, nominal) |
| **Lihat Bonus** | Menampilkan bonus yang dihitung otomatis berdasarkan total penjualan |
| **Lihat Gaji Bulanan** | Menampilkan gaji pokok + insentif dari absensi + bonus dari penjualan |

### 💻 Fitur Admin

| Fitur | Deskripsi |
|-------|-----------|
| **Monitoring Absensi** | Melihat status kehadiran dan foto selfie semua karyawan |
| **Monitoring Penjualan** | Melihat daftar penjualan dari setiap karyawan |
| **Monitoring Bonus & Gaji** | Melihat total perhitungan gaji + bonus |
| **Laporan Bulanan** | Mencetak/export laporan (PDF/Excel) untuk HR |
| **Koreksi Data** | Menyetujui atau mengoreksi data penjualan karyawan |

---

## 🧮 Rumus dan Logika SPK

### 4.1 Insentif Absensi

```
Jika kehadiran ≥ 90%  → Insentif = Rp 300.000
Jika kehadiran 80-89% → Insentif = Rp 150.000
Jika kehadiran < 80%  → Insentif = Rp 0
```

**Perhitungan Persentase Kehadiran:**
```
Persentase Kehadiran = (Jumlah Hari Hadir / Jumlah Hari Kerja dalam Bulan) × 100%
```

### 4.2 Bonus Penjualan

```
Bonus = 5% × Total Penjualan Bulanan
```

### 4.3 Gaji Total

```
Gaji_Total = Gaji_Pokok + Insentif_Absensi + Bonus_Penjualan
```

---

## 🗄️ Struktur Database

### Tabel: `karyawan`

| Kolom | Tipe Data | Keterangan |
|-------|-----------|------------|
| `id_karyawan` | INT (PK, AUTO_INCREMENT) | ID unik karyawan |
| `nama` | VARCHAR(100) | Nama lengkap karyawan |
| `jabatan` | VARCHAR(50) | Jabatan karyawan |
| `gaji_pokok` | DECIMAL(15,2) | Gaji pokok bulanan |
| `username` | VARCHAR(50) UNIQUE | Username untuk login |
| `password` | VARCHAR(255) | Password (hashed) |
| `lokasi_kantor_lat` | DECIMAL(10,8) | Latitude lokasi kantor |
| `lokasi_kantor_long` | DECIMAL(11,8) | Longitude lokasi kantor |
| `created_at` | TIMESTAMP | Waktu pembuatan |
| `updated_at` | TIMESTAMP | Waktu update terakhir |

### Tabel: `absensi`

| Kolom | Tipe Data | Keterangan |
|-------|-----------|------------|
| `id_absensi` | INT (PK, AUTO_INCREMENT) | ID unik absensi |
| `id_karyawan` | INT (FK) | Referensi ke tabel karyawan |
| `tanggal` | DATE | Tanggal absensi |
| `jam_masuk` | TIME | Jam masuk karyawan |
| `foto_selfie` | VARCHAR(255) | Path/URL foto selfie |
| `lat` | DECIMAL(10,8) | Latitude lokasi absensi |
| `long` | DECIMAL(11,8) | Longitude lokasi absensi |
| `jarak_dari_kantor` | DECIMAL(10,2) | Jarak dalam meter |
| `status_kehadiran` | ENUM('hadir', 'terlambat', 'tidak_hadir') | Status kehadiran |
| `status_validasi` | ENUM('valid', 'invalid', 'pending') | Status validasi lokasi |
| `created_at` | TIMESTAMP | Waktu pembuatan |
| `updated_at` | TIMESTAMP | Waktu update terakhir |

### Tabel: `penjualan`

| Kolom | Tipe Data | Keterangan |
|-------|-----------|------------|
| `id_penjualan` | INT (PK, AUTO_INCREMENT) | ID unik penjualan |
| `id_karyawan` | INT (FK) | Referensi ke tabel karyawan |
| `tanggal` | DATE | Tanggal transaksi |
| `produk` | VARCHAR(100) | Nama produk yang dijual |
| `jumlah` | INT | Jumlah produk |
| `nominal` | DECIMAL(15,2) | Nominal penjualan |
| `status` | ENUM('pending', 'approved', 'rejected') | Status persetujuan |
| `catatan_admin` | TEXT | Catatan dari admin (jika ada koreksi) |
| `created_at` | TIMESTAMP | Waktu pembuatan |
| `updated_at` | TIMESTAMP | Waktu update terakhir |

### Tabel: `bonus`

| Kolom | Tipe Data | Keterangan |
|-------|-----------|------------|
| `id_bonus` | INT (PK, AUTO_INCREMENT) | ID unik bonus |
| `id_karyawan` | INT (FK) | Referensi ke tabel karyawan |
| `bulan` | DATE | Bulan perhitungan (format: YYYY-MM-01) |
| `total_penjualan` | DECIMAL(15,2) | Total penjualan bulanan |
| `bonus` | DECIMAL(15,2) | Bonus yang diterima (5% dari total) |
| `created_at` | TIMESTAMP | Waktu pembuatan |
| `updated_at` | TIMESTAMP | Waktu update terakhir |

### Tabel: `gaji`

| Kolom | Tipe Data | Keterangan |
|-------|-----------|------------|
| `id_gaji` | INT (PK, AUTO_INCREMENT) | ID unik gaji |
| `id_karyawan` | INT (FK) | Referensi ke tabel karyawan |
| `bulan` | DATE | Bulan perhitungan (format: YYYY-MM-01) |
| `gaji_pokok` | DECIMAL(15,2) | Gaji pokok |
| `insentif` | DECIMAL(15,2) | Insentif dari absensi |
| `bonus` | DECIMAL(15,2) | Bonus dari penjualan |
| `total_gaji` | DECIMAL(15,2) | Total gaji (pokok + insentif + bonus) |
| `persentase_kehadiran` | DECIMAL(5,2) | Persentase kehadiran bulanan |
| `created_at` | TIMESTAMP | Waktu pembuatan |
| `updated_at` | TIMESTAMP | Waktu update terakhir |

---

## 🔄 Alur Proses (Flow)

### 🧍‍♂️ Alur Karyawan

#### 1. Login
```
Karyawan → Input Username & Password → Sistem Validasi → Dashboard
```

#### 2. Absensi Masuk
```
Karyawan → Klik "Absen Masuk" 
→ Sistem meminta izin lokasi & kamera
→ Ambil selfie
→ Sistem cek jarak dari kantor
→ Jika ≤ 500m → Absensi berhasil ✅
→ Jika > 500m → Absensi ditolak ❌
```

#### 3. Input Penjualan
```
Karyawan → Menu "Input Penjualan"
→ Isi form (tanggal, produk, jumlah, nominal)
→ Submit → Data tersimpan dengan status "pending"
→ Admin dapat approve/reject
```

#### 4. Lihat Gaji & Bonus
```
Karyawan → Menu "Gaji & Bonus"
→ Sistem menampilkan:
  - Gaji pokok
  - Insentif absensi
  - Bonus penjualan
  - Total gaji bulanan
```

### 👨‍💼 Alur Admin

#### 1. Login Admin
```
Admin → Input Username & Password → Sistem Validasi → Dashboard Admin
```

#### 2. Monitoring Absensi
```
Admin → Menu "Monitoring Absensi"
→ Lihat daftar semua karyawan
→ Filter berdasarkan tanggal/bulan
→ Lihat foto selfie dan lokasi absensi
→ Lihat statistik kehadiran
```

#### 3. Monitoring Penjualan
```
Admin → Menu "Monitoring Penjualan"
→ Lihat daftar penjualan semua karyawan
→ Filter berdasarkan karyawan/tanggal
→ Approve/Reject penjualan yang pending
→ Koreksi data jika diperlukan
```

#### 4. Monitoring Gaji & Bonus
```
Admin → Menu "Monitoring Gaji & Bonus"
→ Lihat perhitungan gaji semua karyawan
→ Filter berdasarkan bulan
→ Export laporan (PDF/Excel)
```

#### 5. Proses Perhitungan Gaji Bulanan
```
Sistem (Otomatis di akhir bulan):
1. Hitung persentase kehadiran setiap karyawan
2. Hitung insentif berdasarkan persentase kehadiran
3. Hitung total penjualan bulanan (hanya yang approved)
4. Hitung bonus (5% dari total penjualan)
5. Hitung total gaji (pokok + insentif + bonus)
6. Simpan ke tabel gaji
```

---

## 🏗️ Arsitektur Sistem

### Frontend
- **Mobile**: Flutter (Android/iOS)
- **Web**: React.js atau Vue.js
- **Admin Panel**: React.js dengan dashboard modern

### Backend
- **Framework**: Laravel (PHP) atau Express.js (Node.js)
- **API**: RESTful API
- **Authentication**: JWT (JSON Web Token)

### Database
- **DBMS**: MySQL atau PostgreSQL

### Integrasi Eksternal
- **Lokasi**: Google Maps API atau Geolocation API
- **Storage**: Firebase Storage / AWS S3 untuk foto selfie
- **Export**: Library untuk generate PDF/Excel (jsPDF, ExcelJS)

---

## 📱 Desain Antarmuka

### Karyawan App (Mobile)

#### Halaman Login
- Input username
- Input password
- Tombol "Masuk"

#### Dashboard
- Ringkasan kehadiran bulan ini
- Total penjualan bulan ini
- Bonus yang diterima
- Gaji bulan ini
- Quick action: "Absen Masuk"

#### Menu Absensi
- Tombol "Absen Masuk" (dengan countdown jika sudah absen)
- Riwayat absensi (kalender view)
- Statistik kehadiran bulan ini

#### Menu Penjualan
- Form input penjualan
- Daftar penjualan (history)
- Total penjualan bulan ini

#### Menu Gaji & Bonus
- Detail gaji bulanan
- Breakdown: Gaji pokok + Insentif + Bonus = Total
- Riwayat gaji bulan-bulan sebelumnya

### Admin Web

#### Dashboard
- Statistik keseluruhan:
  - Total karyawan
  - Rata-rata kehadiran
  - Total penjualan bulan ini
  - Total gaji yang dibayarkan
- Grafik kehadiran (chart)
- Grafik penjualan (chart)

#### Halaman Monitoring Absensi
- Tabel dengan kolom:
  - Nama Karyawan
  - Tanggal
  - Jam Masuk
  - Foto Selfie (thumbnail)
  - Lokasi (jarak dari kantor)
  - Status
- Filter: Tanggal, Karyawan
- Export ke Excel

#### Halaman Monitoring Penjualan
- Tabel dengan kolom:
  - Nama Karyawan
  - Tanggal
  - Produk
  - Jumlah
  - Nominal
  - Status
  - Action (Approve/Reject)
- Filter: Tanggal, Karyawan, Status
- Export ke Excel

#### Halaman Monitoring Gaji & Bonus
- Tabel dengan kolom:
  - Nama Karyawan
  - Kehadiran (%)
  - Total Penjualan
  - Insentif
  - Bonus
  - Gaji Total
- Filter: Bulan
- Export ke PDF/Excel

---

## 📊 Contoh Data Dashboard Admin

| Nama Karyawan | Kehadiran (%) | Total Penjualan | Insentif | Bonus | Gaji Total |
|---------------|---------------|-----------------|----------|-------|------------|
| Budi Santoso  | 95%           | Rp 20.000.000   | Rp 300.000 | Rp 1.000.000 | Rp 6.300.000 |
| Sari Indah    | 88%           | Rp 10.000.000   | Rp 150.000 | Rp 500.000 | Rp 5.650.000 |
| Ahmad Rizki   | 75%           | Rp 15.000.000   | Rp 0      | Rp 750.000 | Rp 5.750.000 |

**Asumsi:**
- Gaji pokok Budi: Rp 5.000.000
- Gaji pokok Sari: Rp 5.000.000
- Gaji pokok Ahmad: Rp 5.000.000

---

## 🔐 Keamanan

1. **Authentication & Authorization**
   - Login dengan username/password
   - JWT token untuk session
   - Role-based access control (Karyawan vs Admin)

2. **Validasi Lokasi**
   - Verifikasi jarak ≤ 500m dari kantor
   - Simpan koordinat GPS untuk audit

3. **Validasi Foto Selfie**
   - Wajib selfie saat absensi
   - Simpan foto untuk verifikasi

4. **Data Penjualan**
   - Status pending sampai admin approve
   - Admin bisa koreksi/reject

---

## 📅 Timeline Pengembangan (Saran)

### Phase 1: Setup & Database (1-2 minggu)
- Setup project structure
- Design database
- Create migrations
- Setup authentication

### Phase 2: Fitur Absensi (2-3 minggu)
- Fitur absensi dengan selfie
- Validasi lokasi
- Riwayat absensi
- Dashboard kehadiran

### Phase 3: Fitur Penjualan (2 minggu)
- Input penjualan
- Approval system
- Monitoring penjualan

### Phase 4: Perhitungan Gaji (1-2 minggu)
- Logic perhitungan insentif
- Logic perhitungan bonus
- Perhitungan total gaji
- Auto-generate gaji bulanan

### Phase 5: Admin Panel (2-3 minggu)
- Dashboard admin
- Monitoring semua fitur
- Export laporan

### Phase 6: Testing & Deployment (1-2 minggu)
- Testing semua fitur
- Bug fixing
- Deployment

**Total Estimasi: 9-14 minggu**

---

## 🚀 Teknologi yang Disarankan

### Stack Lengkap (Laravel + React)

**Backend:**
- Laravel 10+
- MySQL/PostgreSQL
- JWT Auth (tymon/jwt-auth)
- Intervention Image (untuk foto)
- Maatwebsite Excel (export Excel)
- DomPDF (export PDF)

**Frontend Mobile:**
- Flutter 3.x
- HTTP package (API calls)
- Geolocator (lokasi)
- Image Picker (selfie)
- Shared Preferences (local storage)

**Frontend Web (Admin):**
- React.js 18+
- React Router
- Axios
- Chart.js (untuk grafik)
- Material-UI atau Ant Design

---

## 📝 Catatan Penting

1. **Validasi Lokasi**: Pastikan menggunakan API yang akurat untuk menghitung jarak (Haversine formula)

2. **Foto Selfie**: Simpan foto dengan ukuran yang dioptimasi untuk menghemat storage

3. **Perhitungan Gaji**: Proses perhitungan gaji bisa dijadwalkan otomatis di akhir bulan menggunakan cron job

4. **Backup Data**: Penting untuk backup database secara berkala

5. **Security**: Pastikan password di-hash dengan bcrypt, dan API menggunakan HTTPS

---

## 📞 Kontak & Support

Untuk pertanyaan atau dukungan teknis, silakan hubungi tim pengembang.

---

**Versi Dokumentasi: 1.0**  
**Terakhir Diupdate: 2024**

# skripsi
