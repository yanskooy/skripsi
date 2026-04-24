# Business Logic - SPK Kinerja & Gaji Karyawan

## 📋 Ringkasan Sistem

Sistem ini menghitung gaji karyawan berdasarkan:
1. **Gaji Pokok** (fixed per karyawan)
2. **Insentif Absensi** (berdasarkan persentase kehadiran)
3. **Bonus Penjualan** (5% dari total penjualan bulanan)

---

## 🧮 Logika Perhitungan

### 1. Perhitungan Insentif Absensi

#### Rumus:
```
Persentase Kehadiran = (Jumlah Hari Hadir / Jumlah Hari Kerja) × 100%

Jika Persentase ≥ 90%  → Insentif = Rp 300.000
Jika Persentase 80-89% → Insentif = Rp 150.000
Jika Persentase < 80%  → Insentif = Rp 0
```

#### Contoh Perhitungan:

**Kasus 1: Karyawan A**
- Jumlah hari kerja dalam bulan: 26 hari
- Jumlah hari hadir: 24 hari
- Persentase: (24/26) × 100% = **92.31%**
- Insentif: **Rp 300.000** ✅

**Kasus 2: Karyawan B**
- Jumlah hari kerja dalam bulan: 26 hari
- Jumlah hari hadir: 22 hari
- Persentase: (22/26) × 100% = **84.62%**
- Insentif: **Rp 150.000** ✅

**Kasus 3: Karyawan C**
- Jumlah hari kerja dalam bulan: 26 hari
- Jumlah hari hadir: 18 hari
- Persentase: (18/26) × 100% = **69.23%**
- Insentif: **Rp 0** ❌

#### Catatan Penting:
- **Hari Kerja**: Dihitung berdasarkan hari kerja dalam bulan (exclude weekend/holiday)
- **Hari Hadir**: Dihitung dari absensi dengan `status_validasi = 'valid'`
- **Absensi Valid**: Lokasi ≤ 500m dari kantor dan foto selfie tersedia

---

### 2. Perhitungan Bonus Penjualan

#### Rumus:
```
Bonus = Total Penjualan Bulanan × 5%
```

#### Contoh Perhitungan:

**Kasus 1: Karyawan A**
- Total penjualan bulan Januari: Rp 20.000.000
- Bonus: Rp 20.000.000 × 5% = **Rp 1.000.000** ✅

**Kasus 2: Karyawan B**
- Total penjualan bulan Januari: Rp 10.000.000
- Bonus: Rp 10.000.000 × 5% = **Rp 500.000** ✅

**Kasus 3: Karyawan C**
- Total penjualan bulan Januari: Rp 0
- Bonus: Rp 0 × 5% = **Rp 0** ❌

#### Catatan Penting:
- **Total Penjualan**: Hanya menghitung penjualan dengan `status = 'approved'`
- **Periode**: Perhitungan berdasarkan bulan kalender (1-31)
- **Persentase**: Fixed 5% dari total penjualan

---

### 3. Perhitungan Total Gaji

#### Rumus:
```
Total Gaji = Gaji Pokok + Insentif Absensi + Bonus Penjualan
```

#### Contoh Perhitungan Lengkap:

**Karyawan: Budi Santoso**
- Gaji Pokok: Rp 5.000.000
- Persentase Kehadiran: 95% → Insentif: Rp 300.000
- Total Penjualan: Rp 20.000.000 → Bonus: Rp 1.000.000
- **Total Gaji**: Rp 5.000.000 + Rp 300.000 + Rp 1.000.000 = **Rp 6.300.000** ✅

**Karyawan: Sari Indah**
- Gaji Pokok: Rp 5.000.000
- Persentase Kehadiran: 88% → Insentif: Rp 150.000
- Total Penjualan: Rp 10.000.000 → Bonus: Rp 500.000
- **Total Gaji**: Rp 5.000.000 + Rp 150.000 + Rp 500.000 = **Rp 5.650.000** ✅

**Karyawan: Ahmad Rizki**
- Gaji Pokok: Rp 5.000.000
- Persentase Kehadiran: 75% → Insentif: Rp 0
- Total Penjualan: Rp 15.000.000 → Bonus: Rp 750.000
- **Total Gaji**: Rp 5.000.000 + Rp 0 + Rp 750.000 = **Rp 5.750.000** ✅

---

## 🔄 Alur Proses Bisnis

### A. Alur Absensi Karyawan

```
1. Karyawan membuka aplikasi
   ↓
2. Klik tombol "Absen Masuk"
   ↓
3. Sistem meminta izin:
   - Akses lokasi (GPS)
   - Akses kamera
   ↓
4. Karyawan mengambil foto selfie
   ↓
5. Sistem mendapatkan koordinat GPS karyawan
   ↓
6. Sistem menghitung jarak dari kantor menggunakan Haversine Formula
   ↓
7. Validasi:
   - Jika jarak ≤ 500m → Status: VALID ✅
   - Jika jarak > 500m → Status: INVALID ❌
   ↓
8. Jika VALID:
   - Simpan absensi ke database
   - Status kehadiran: "hadir" atau "terlambat" (jika jam > 08:00)
   - Foto selfie disimpan ke storage
   ↓
9. Jika INVALID:
   - Tampilkan pesan error
   - Absensi tidak tersimpan
```

#### Haversine Formula (Menghitung Jarak):
```javascript
function calculateDistance(lat1, lon1, lat2, lon2) {
  const R = 6371000; // Radius bumi dalam meter
  const dLat = (lat2 - lat1) * Math.PI / 180;
  const dLon = (lon2 - lon1) * Math.PI / 180;
  const a = 
    Math.sin(dLat/2) * Math.sin(dLat/2) +
    Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
    Math.sin(dLon/2) * Math.sin(dLon/2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
  const distance = R * c; // Jarak dalam meter
  return distance;
}
```

---

### B. Alur Input Penjualan

```
1. Karyawan membuka menu "Input Penjualan"
   ↓
2. Karyawan mengisi form:
   - Tanggal transaksi
   - Nama produk
   - Jumlah produk
   - Nominal penjualan
   ↓
3. Karyawan submit form
   ↓
4. Sistem menyimpan data dengan status: "pending"
   ↓
5. Admin mendapat notifikasi (opsional)
   ↓
6. Admin review data penjualan
   ↓
7. Admin memilih:
   - APPROVE → Status menjadi "approved", masuk ke perhitungan bonus
   - REJECT → Status menjadi "rejected", tidak masuk perhitungan
   ↓
8. Jika ada koreksi, admin bisa edit data sebelum approve
```

---

### C. Alur Perhitungan Gaji Bulanan

```
1. Di akhir bulan (atau manual trigger oleh admin)
   ↓
2. Sistem mengambil semua karyawan aktif
   ↓
3. Untuk setiap karyawan:
   
   a. Hitung Persentase Kehadiran:
      - Ambil jumlah hari kerja dalam bulan
      - Ambil jumlah hari hadir (absensi valid)
      - Hitung persentase
   
   b. Hitung Insentif:
      - Jika ≥ 90% → Rp 300.000
      - Jika 80-89% → Rp 150.000
      - Jika < 80% → Rp 0
   
   c. Hitung Total Penjualan:
      - Ambil semua penjualan dengan status "approved"
      - Filter berdasarkan bulan
      - Sum total nominal
   
   d. Hitung Bonus:
      - Bonus = Total Penjualan × 5%
   
   e. Hitung Total Gaji:
      - Total = Gaji Pokok + Insentif + Bonus
   
   f. Simpan ke tabel gaji:
      - Insert atau update record gaji bulanan
      - Simpan juga ke tabel bonus
   ↓
4. Proses selesai untuk semua karyawan
   ↓
5. Admin bisa melihat dan export laporan gaji
```

---

## ⚙️ Aturan Bisnis (Business Rules)

### 1. Absensi
- ✅ Satu karyawan hanya bisa absen **sekali per hari**
- ✅ Absensi harus dilakukan dengan **foto selfie**
- ✅ Lokasi harus **≤ 500 meter** dari kantor
- ✅ Absensi yang invalid **tidak dihitung** dalam persentase kehadiran
- ✅ Jam masuk standar: **08:00 WIB**
  - Jika absen ≤ 08:00 → Status: "hadir"
  - Jika absen > 08:00 → Status: "terlambat" (tetap dihitung hadir)

### 2. Penjualan
- ✅ Penjualan harus **disetujui admin** sebelum masuk perhitungan bonus
- ✅ Status default: **"pending"**
- ✅ Hanya penjualan dengan status **"approved"** yang dihitung
- ✅ Admin bisa **koreksi/edit** data sebelum approve
- ✅ Admin bisa **reject** dengan catatan

### 3. Perhitungan Gaji
- ✅ Perhitungan dilakukan **per bulan kalender** (1-31)
- ✅ Gaji pokok **fixed** per karyawan
- ✅ Insentif dihitung berdasarkan **persentase kehadiran**
- ✅ Bonus dihitung dari **total penjualan approved**
- ✅ Perhitungan bisa di-trigger **manual** atau **otomatis** (cron job)

### 4. Bonus
- ✅ Persentase bonus: **5%** (fixed)
- ✅ Bonus dihitung dari **total penjualan bulanan**
- ✅ Hanya penjualan **approved** yang dihitung
- ✅ Bonus bisa **Rp 0** jika tidak ada penjualan

---

## 🔍 Validasi & Error Handling

### Validasi Absensi
- ❌ **Error**: Lokasi tidak tersedia
  - **Pesan**: "Tidak dapat mendapatkan lokasi. Pastikan GPS aktif."
  
- ❌ **Error**: Jarak > 500m
  - **Pesan**: "Anda terlalu jauh dari kantor. Jarak: {jarak}m (maks: 500m)"
  
- ❌ **Error**: Foto selfie tidak tersedia
  - **Pesan**: "Foto selfie wajib diisi"
  
- ❌ **Error**: Sudah absen hari ini
  - **Pesan**: "Anda sudah melakukan absensi hari ini"

### Validasi Penjualan
- ❌ **Error**: Tanggal kosong
  - **Pesan**: "Tanggal wajib diisi"
  
- ❌ **Error**: Nominal ≤ 0
  - **Pesan**: "Nominal harus lebih dari 0"
  
- ❌ **Error**: Produk kosong
  - **Pesan**: "Nama produk wajib diisi"

### Validasi Perhitungan Gaji
- ⚠️ **Warning**: Tidak ada data absensi
  - **Aksi**: Persentase kehadiran = 0%, Insentif = Rp 0
  
- ⚠️ **Warning**: Tidak ada penjualan approved
  - **Aksi**: Bonus = Rp 0

---

## 📊 Contoh Skenario Lengkap

### Skenario: Karyawan Budi - Bulan Januari 2024

**Data Awal:**
- Gaji Pokok: Rp 5.000.000
- Lokasi Kantor: -6.2088, 106.8456

**Absensi:**
- Hari kerja: 26 hari
- Hari hadir: 25 hari (1 hari tidak hadir)
- Persentase: (25/26) × 100% = **96.15%**
- Insentif: **Rp 300.000** ✅

**Penjualan:**
- 15 Jan: Produk A, Rp 5.000.000 (approved)
- 20 Jan: Produk B, Rp 10.000.000 (approved)
- 25 Jan: Produk C, Rp 5.000.000 (pending) → belum dihitung
- Total Penjualan Approved: Rp 15.000.000
- Bonus: Rp 15.000.000 × 5% = **Rp 750.000** ✅

**Total Gaji:**
- Gaji Pokok: Rp 5.000.000
- Insentif: Rp 300.000
- Bonus: Rp 750.000
- **TOTAL: Rp 6.050.000** ✅

---

## 🔄 Cron Job (Scheduled Tasks)

### Generate Gaji Otomatis
```php
// Di app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    // Jalankan setiap tanggal 1 setiap bulan jam 00:00
    $schedule->call(function () {
        $bulan = now()->subMonth()->format('Y-m-01');
        GajiService::generateGajiBulanan($bulan);
    })->monthlyOn(1, '00:00');
}
```

---

## 📝 Catatan Implementasi

1. **Timezone**: Pastikan semua perhitungan menggunakan timezone yang sama (Asia/Jakarta)

2. **Rounding**: Untuk nilai uang, gunakan 2 desimal (DECIMAL(15,2))

3. **Hari Kerja**: Bisa dihitung otomatis atau disimpan di tabel konfigurasi

4. **Backup**: Lakukan backup database sebelum generate gaji bulanan

5. **Audit Trail**: Simpan log semua perubahan data penting (gaji, penjualan approval)

---

**Versi: 1.0**  
**Terakhir Diupdate: 2024**

