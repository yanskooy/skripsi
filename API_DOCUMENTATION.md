# API Documentation - SPK Kinerja & Gaji Karyawan

## 🔐 Base URL
```
http://localhost:8000/api/v1
```

## 📋 Authentication
Semua endpoint (kecuali login) memerlukan token JWT di header:
```
Authorization: Bearer {token}
```

---

## 🔑 Authentication Endpoints

### 1. Login
**POST** `/auth/login`

**Request Body:**
```json
{
  "username": "budi",
  "password": "password"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Login berhasil",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "user": {
      "id_karyawan": 1,
      "nama": "Budi Santoso",
      "username": "budi",
      "role": "karyawan"
    }
  }
}
```

**Response Error (401):**
```json
{
  "success": false,
  "message": "Username atau password salah"
}
```

---

## 👤 Karyawan Endpoints

### 2. Get Profile
**GET** `/karyawan/profile`

**Response (200):**
```json
{
  "success": true,
  "data": {
    "id_karyawan": 1,
    "nama": "Budi Santoso",
    "jabatan": "Sales",
    "gaji_pokok": 5000000,
    "username": "budi"
  }
}
```

---

### 3. Absensi Masuk
**POST** `/karyawan/absensi`

**Request Body (multipart/form-data):**
```
foto_selfie: [file image]
lat: -6.2088
long: 106.8456
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Absensi berhasil",
  "data": {
    "id_absensi": 1,
    "tanggal": "2024-01-15",
    "jam_masuk": "08:30:00",
    "jarak_dari_kantor": 250.5,
    "status_validasi": "valid"
  }
}
```

**Response Error (400):**
```json
{
  "success": false,
  "message": "Jarak dari kantor terlalu jauh (> 500m)"
}
```

---

### 4. Get Riwayat Absensi
**GET** `/karyawan/absensi?bulan=2024-01&tahun=2024`

**Query Parameters:**
- `bulan` (optional): Bulan (1-12)
- `tahun` (optional): Tahun (default: tahun sekarang)

**Response (200):**
```json
{
  "success": true,
  "data": {
    "bulan": "2024-01",
    "total_hadir": 22,
    "total_hari_kerja": 26,
    "persentase_kehadiran": 84.62,
    "absensi": [
      {
        "id_absensi": 1,
        "tanggal": "2024-01-01",
        "jam_masuk": "08:00:00",
        "status_kehadiran": "hadir",
        "status_validasi": "valid"
      },
      {
        "id_absensi": 2,
        "tanggal": "2024-01-02",
        "jam_masuk": "08:15:00",
        "status_kehadiran": "terlambat",
        "status_validasi": "valid"
      }
    ]
  }
}
```

---

### 5. Input Penjualan
**POST** `/karyawan/penjualan`

**Request Body:**
```json
{
  "tanggal": "2024-01-15",
  "produk": "Produk A",
  "jumlah": 10,
  "nominal": 5000000
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Data penjualan berhasil disimpan",
  "data": {
    "id_penjualan": 1,
    "tanggal": "2024-01-15",
    "produk": "Produk A",
    "jumlah": 10,
    "nominal": 5000000,
    "status": "pending"
  }
}
```

---

### 6. Get Daftar Penjualan
**GET** `/karyawan/penjualan?bulan=2024-01&tahun=2024`

**Query Parameters:**
- `bulan` (optional): Bulan (1-12)
- `tahun` (optional): Tahun

**Response (200):**
```json
{
  "success": true,
  "data": {
    "bulan": "2024-01",
    "total_penjualan": 20000000,
    "penjualan": [
      {
        "id_penjualan": 1,
        "tanggal": "2024-01-15",
        "produk": "Produk A",
        "jumlah": 10,
        "nominal": 5000000,
        "status": "approved"
      },
      {
        "id_penjualan": 2,
        "tanggal": "2024-01-16",
        "produk": "Produk B",
        "jumlah": 5,
        "nominal": 15000000,
        "status": "pending"
      }
    ]
  }
}
```

---

### 7. Get Gaji Bulanan
**GET** `/karyawan/gaji?bulan=2024-01&tahun=2024`

**Query Parameters:**
- `bulan` (optional): Bulan (1-12)
- `tahun` (optional): Tahun (default: bulan sekarang)

**Response (200):**
```json
{
  "success": true,
  "data": {
    "bulan": "2024-01",
    "gaji_pokok": 5000000,
    "insentif": 300000,
    "bonus": 1000000,
    "total_gaji": 6300000,
    "persentase_kehadiran": 95.00,
    "jumlah_hari_hadir": 25,
    "jumlah_hari_kerja": 26,
    "total_penjualan": 20000000
  }
}
```

---

### 8. Get Bonus
**GET** `/karyawan/bonus?bulan=2024-01&tahun=2024`

**Response (200):**
```json
{
  "success": true,
  "data": {
    "bulan": "2024-01",
    "total_penjualan": 20000000,
    "bonus": 1000000,
    "persentase_bonus": 5
  }
}
```

---

## 👨‍💼 Admin Endpoints

### 9. Get Dashboard Stats
**GET** `/admin/dashboard`

**Response (200):**
```json
{
  "success": true,
  "data": {
    "total_karyawan": 10,
    "rata_rata_kehadiran": 85.5,
    "total_penjualan_bulan_ini": 150000000,
    "total_gaji_bulan_ini": 55000000,
    "absensi_hari_ini": 8,
    "penjualan_pending": 5
  }
}
```

---

### 10. Get All Absensi
**GET** `/admin/absensi?tanggal=2024-01-15&id_karyawan=1`

**Query Parameters:**
- `tanggal` (optional): Filter by tanggal
- `id_karyawan` (optional): Filter by karyawan
- `bulan` (optional): Filter by bulan
- `tahun` (optional): Filter by tahun
- `page` (optional): Halaman (default: 1)
- `per_page` (optional): Item per halaman (default: 10)

**Response (200):**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "per_page": 10,
    "total": 25,
    "absensi": [
      {
        "id_absensi": 1,
        "karyawan": {
          "id_karyawan": 1,
          "nama": "Budi Santoso"
        },
        "tanggal": "2024-01-15",
        "jam_masuk": "08:00:00",
        "foto_selfie": "https://storage.com/selfie/1.jpg",
        "lat": -6.2088,
        "long": 106.8456,
        "jarak_dari_kantor": 250.5,
        "status_kehadiran": "hadir",
        "status_validasi": "valid"
      }
    ]
  }
}
```

---

### 11. Get All Penjualan
**GET** `/admin/penjualan?status=pending&id_karyawan=1&bulan=2024-01`

**Query Parameters:**
- `status` (optional): Filter by status (pending/approved/rejected)
- `id_karyawan` (optional): Filter by karyawan
- `bulan` (optional): Filter by bulan
- `tahun` (optional): Filter by tahun
- `page` (optional): Halaman
- `per_page` (optional): Item per halaman

**Response (200):**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "per_page": 10,
    "total": 15,
    "penjualan": [
      {
        "id_penjualan": 1,
        "karyawan": {
          "id_karyawan": 1,
          "nama": "Budi Santoso"
        },
        "tanggal": "2024-01-15",
        "produk": "Produk A",
        "jumlah": 10,
        "nominal": 5000000,
        "status": "pending",
        "created_at": "2024-01-15 10:30:00"
      }
    ]
  }
}
```

---

### 12. Approve/Reject Penjualan
**PUT** `/admin/penjualan/{id_penjualan}/approve`

**Request Body:**
```json
{
  "action": "approve",
  "catatan": "Data sudah sesuai"
}
```

atau

```json
{
  "action": "reject",
  "catatan": "Data tidak sesuai, silakan perbaiki"
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Penjualan berhasil di-approve",
  "data": {
    "id_penjualan": 1,
    "status": "approved",
    "catatan_admin": "Data sudah sesuai"
  }
}
```

---

### 13. Get All Gaji
**GET** `/admin/gaji?bulan=2024-01&tahun=2024`

**Query Parameters:**
- `bulan` (optional): Bulan (1-12)
- `tahun` (optional): Tahun
- `id_karyawan` (optional): Filter by karyawan

**Response (200):**
```json
{
  "success": true,
  "data": {
    "bulan": "2024-01",
    "gaji": [
      {
        "id_gaji": 1,
        "karyawan": {
          "id_karyawan": 1,
          "nama": "Budi Santoso"
        },
        "gaji_pokok": 5000000,
        "insentif": 300000,
        "bonus": 1000000,
        "total_gaji": 6300000,
        "persentase_kehadiran": 95.00,
        "jumlah_hari_hadir": 25,
        "jumlah_hari_kerja": 26
      },
      {
        "id_gaji": 2,
        "karyawan": {
          "id_karyawan": 2,
          "nama": "Sari Indah"
        },
        "gaji_pokok": 5000000,
        "insentif": 150000,
        "bonus": 500000,
        "total_gaji": 5650000,
        "persentase_kehadiran": 88.00,
        "jumlah_hari_hadir": 23,
        "jumlah_hari_kerja": 26
      }
    ]
  }
}
```

---

### 14. Generate Gaji Bulanan
**POST** `/admin/gaji/generate`

**Request Body:**
```json
{
  "bulan": "2024-01",
  "tahun": 2024
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Gaji bulanan berhasil di-generate",
  "data": {
    "bulan": "2024-01",
    "total_karyawan": 10,
    "total_gaji": 55000000
  }
}
```

---

### 15. Export Laporan Gaji (PDF)
**GET** `/admin/gaji/export/pdf?bulan=2024-01&tahun=2024`

**Response:** File PDF

---

### 16. Export Laporan Gaji (Excel)
**GET** `/admin/gaji/export/excel?bulan=2024-01&tahun=2024`

**Response:** File Excel (.xlsx)

---

### 17. Get All Karyawan
**GET** `/admin/karyawan`

**Response (200):**
```json
{
  "success": true,
  "data": [
    {
      "id_karyawan": 1,
      "nama": "Budi Santoso",
      "jabatan": "Sales",
      "gaji_pokok": 5000000,
      "username": "budi"
    }
  ]
}
```

---

### 18. Create Karyawan
**POST** `/admin/karyawan`

**Request Body:**
```json
{
  "nama": "John Doe",
  "jabatan": "Sales",
  "gaji_pokok": 5000000,
  "username": "john",
  "password": "password123",
  "lokasi_kantor_lat": -6.2088,
  "lokasi_kantor_long": 106.8456
}
```

**Response Success (201):**
```json
{
  "success": true,
  "message": "Karyawan berhasil ditambahkan",
  "data": {
    "id_karyawan": 11,
    "nama": "John Doe",
    "jabatan": "Sales",
    "gaji_pokok": 5000000,
    "username": "john"
  }
}
```

---

### 19. Update Karyawan
**PUT** `/admin/karyawan/{id_karyawan}`

**Request Body:**
```json
{
  "nama": "John Doe Updated",
  "jabatan": "Senior Sales",
  "gaji_pokok": 6000000
}
```

**Response Success (200):**
```json
{
  "success": true,
  "message": "Data karyawan berhasil diupdate",
  "data": {
    "id_karyawan": 11,
    "nama": "John Doe Updated",
    "jabatan": "Senior Sales",
    "gaji_pokok": 6000000
  }
}
```

---

### 20. Delete Karyawan
**DELETE** `/admin/karyawan/{id_karyawan}`

**Response Success (200):**
```json
{
  "success": true,
  "message": "Karyawan berhasil dihapus"
}
```

---

## ⚠️ Error Responses

### 400 Bad Request
```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "tanggal": ["Tanggal wajib diisi"],
    "nominal": ["Nominal harus berupa angka"]
  }
}
```

### 401 Unauthorized
```json
{
  "success": false,
  "message": "Unauthorized. Token tidak valid atau sudah expired"
}
```

### 403 Forbidden
```json
{
  "success": false,
  "message": "Anda tidak memiliki akses untuk endpoint ini"
}
```

### 404 Not Found
```json
{
  "success": false,
  "message": "Data tidak ditemukan"
}
```

### 500 Internal Server Error
```json
{
  "success": false,
  "message": "Terjadi kesalahan pada server"
}
```

---

## 📝 Notes

1. **Pagination**: Endpoint yang mengembalikan list data menggunakan pagination dengan format:
   - `page`: Halaman saat ini
   - `per_page`: Item per halaman
   - `total`: Total item
   - `last_page`: Halaman terakhir

2. **Date Format**: Semua tanggal menggunakan format `YYYY-MM-DD`

3. **Time Format**: Semua waktu menggunakan format `HH:mm:ss`

4. **Currency**: Semua nilai uang dalam format Rupiah (IDR), tanpa titik/koma pemisah ribuan

5. **File Upload**: Upload foto selfie menggunakan `multipart/form-data` dengan maksimal ukuran 2MB

6. **Rate Limiting**: API memiliki rate limiting untuk mencegah abuse (100 requests per menit per IP)

---

## 🔧 Testing dengan Postman/Insomnia

### Setup Collection
1. Import collection ke Postman/Insomnia
2. Set environment variable:
   - `base_url`: `http://localhost:8000/api/v1`
   - `token`: (akan diisi setelah login)

### Flow Testing
1. Login → Simpan token ke environment variable
2. Set header `Authorization: Bearer {{token}}` untuk semua request selanjutnya
3. Test endpoint sesuai kebutuhan

---

**Versi API: 1.0**  
**Terakhir Diupdate: 2024**

