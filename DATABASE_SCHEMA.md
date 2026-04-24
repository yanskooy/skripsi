# Database Schema - SPK Kinerja & Gaji Karyawan

## 📊 Entity Relationship Diagram (ERD)

```
┌─────────────┐         ┌─────────────┐         ┌─────────────┐
│   karyawan  │────────<│   absensi   │         │  penjualan  │
└─────────────┘ 1    N  └─────────────┘         └─────────────┘
      │ 1                                              │ N
      │                                                │
      │ N                                              │
      │                                                │
┌─────────────┐         ┌─────────────┐         ┌─────────────┐
│    gaji     │         │    bonus    │<────────┘             │
└─────────────┘         └─────────────┘                       │
      │ N                      │ N                            │
      │                        │                              │
      └────────────────────────┴──────────────────────────────┘
                               │
                               │
                        (id_karyawan)
```

---

## 📋 SQL Schema

### 1. Tabel `karyawan`

```sql
CREATE TABLE karyawan (
    id_karyawan INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(50) NOT NULL,
    gaji_pokok DECIMAL(15,2) NOT NULL DEFAULT 0,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    lokasi_kantor_lat DECIMAL(10,8) NOT NULL,
    lokasi_kantor_long DECIMAL(11,8) NOT NULL,
    role ENUM('karyawan', 'admin') DEFAULT 'karyawan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 2. Tabel `absensi`

```sql
CREATE TABLE absensi (
    id_absensi INT PRIMARY KEY AUTO_INCREMENT,
    id_karyawan INT NOT NULL,
    tanggal DATE NOT NULL,
    jam_masuk TIME NOT NULL,
    foto_selfie VARCHAR(255) NOT NULL,
    lat DECIMAL(10,8) NOT NULL,
    long DECIMAL(11,8) NOT NULL,
    jarak_dari_kantor DECIMAL(10,2) NOT NULL COMMENT 'Jarak dalam meter',
    status_kehadiran ENUM('hadir', 'terlambat', 'tidak_hadir') DEFAULT 'hadir',
    status_validasi ENUM('valid', 'invalid', 'pending') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan) ON DELETE CASCADE,
    UNIQUE KEY unique_absensi (id_karyawan, tanggal),
    INDEX idx_tanggal (tanggal),
    INDEX idx_karyawan_tanggal (id_karyawan, tanggal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 3. Tabel `penjualan`

```sql
CREATE TABLE penjualan (
    id_penjualan INT PRIMARY KEY AUTO_INCREMENT,
    id_karyawan INT NOT NULL,
    tanggal DATE NOT NULL,
    produk VARCHAR(100) NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    nominal DECIMAL(15,2) NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    catatan_admin TEXT NULL,
    id_admin_approve INT NULL COMMENT 'ID admin yang approve/reject',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan) ON DELETE CASCADE,
    INDEX idx_tanggal (tanggal),
    INDEX idx_karyawan_tanggal (id_karyawan, tanggal),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 4. Tabel `bonus`

```sql
CREATE TABLE bonus (
    id_bonus INT PRIMARY KEY AUTO_INCREMENT,
    id_karyawan INT NOT NULL,
    bulan DATE NOT NULL COMMENT 'Format: YYYY-MM-01',
    total_penjualan DECIMAL(15,2) NOT NULL DEFAULT 0,
    bonus DECIMAL(15,2) NOT NULL DEFAULT 0 COMMENT '5% dari total_penjualan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan) ON DELETE CASCADE,
    UNIQUE KEY unique_bonus_bulan (id_karyawan, bulan),
    INDEX idx_bulan (bulan),
    INDEX idx_karyawan_bulan (id_karyawan, bulan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 5. Tabel `gaji`

```sql
CREATE TABLE gaji (
    id_gaji INT PRIMARY KEY AUTO_INCREMENT,
    id_karyawan INT NOT NULL,
    bulan DATE NOT NULL COMMENT 'Format: YYYY-MM-01',
    gaji_pokok DECIMAL(15,2) NOT NULL,
    insentif DECIMAL(15,2) NOT NULL DEFAULT 0,
    bonus DECIMAL(15,2) NOT NULL DEFAULT 0,
    total_gaji DECIMAL(15,2) NOT NULL,
    persentase_kehadiran DECIMAL(5,2) NOT NULL COMMENT 'Persentase kehadiran bulanan',
    jumlah_hari_kerja INT NOT NULL COMMENT 'Jumlah hari kerja dalam bulan',
    jumlah_hari_hadir INT NOT NULL COMMENT 'Jumlah hari hadir',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_karyawan) REFERENCES karyawan(id_karyawan) ON DELETE CASCADE,
    UNIQUE KEY unique_gaji_bulan (id_karyawan, bulan),
    INDEX idx_bulan (bulan),
    INDEX idx_karyawan_bulan (id_karyawan, bulan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

## 🔑 Indexes & Constraints

### Primary Keys
- `karyawan.id_karyawan`
- `absensi.id_absensi`
- `penjualan.id_penjualan`
- `bonus.id_bonus`
- `gaji.id_gaji`

### Foreign Keys
- `absensi.id_karyawan` → `karyawan.id_karyawan`
- `penjualan.id_karyawan` → `karyawan.id_karyawan`
- `bonus.id_karyawan` → `karyawan.id_karyawan`
- `gaji.id_karyawan` → `karyawan.id_karyawan`

### Unique Constraints
- `karyawan.username` (unique)
- `absensi(id_karyawan, tanggal)` (satu absensi per hari per karyawan)
- `bonus(id_karyawan, bulan)` (satu bonus per bulan per karyawan)
- `gaji(id_karyawan, bulan)` (satu gaji per bulan per karyawan)

---

## 📊 Sample Data

### Insert Sample Karyawan

```sql
-- Admin
INSERT INTO karyawan (nama, jabatan, gaji_pokok, username, password, lokasi_kantor_lat, lokasi_kantor_long, role) 
VALUES 
('Admin Sistem', 'Administrator', 0, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -6.2088, 106.8456, 'admin');

-- Karyawan
INSERT INTO karyawan (nama, jabatan, gaji_pokok, username, password, lokasi_kantor_lat, lokasi_kantor_long, role) 
VALUES 
('Budi Santoso', 'Sales', 5000000, 'budi', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -6.2088, 106.8456, 'karyawan'),
('Sari Indah', 'Sales', 5000000, 'sari', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -6.2088, 106.8456, 'karyawan'),
('Ahmad Rizki', 'Sales', 5000000, 'ahmad', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -6.2088, 106.8456, 'karyawan');
```

**Note:** Password default: `password` (harus di-hash dengan bcrypt)

---

## 🔍 Query Examples

### 1. Hitung Persentase Kehadiran Bulanan

```sql
SELECT 
    k.id_karyawan,
    k.nama,
    COUNT(DISTINCT DATE(a.tanggal)) as hari_hadir,
    DAY(LAST_DAY('2024-01-01')) as hari_kerja,
    ROUND((COUNT(DISTINCT DATE(a.tanggal)) / DAY(LAST_DAY('2024-01-01'))) * 100, 2) as persentase_kehadiran
FROM karyawan k
LEFT JOIN absensi a ON k.id_karyawan = a.id_karyawan 
    AND MONTH(a.tanggal) = 1 
    AND YEAR(a.tanggal) = 2024
    AND a.status_validasi = 'valid'
WHERE k.role = 'karyawan'
GROUP BY k.id_karyawan, k.nama;
```

### 2. Hitung Total Penjualan Bulanan (Approved Only)

```sql
SELECT 
    k.id_karyawan,
    k.nama,
    COALESCE(SUM(p.nominal), 0) as total_penjualan
FROM karyawan k
LEFT JOIN penjualan p ON k.id_karyawan = p.id_karyawan
    AND MONTH(p.tanggal) = 1
    AND YEAR(p.tanggal) = 2024
    AND p.status = 'approved'
WHERE k.role = 'karyawan'
GROUP BY k.id_karyawan, k.nama;
```

### 3. Generate Gaji Bulanan (Complete Query)

```sql
-- Query untuk generate gaji bulanan
SELECT 
    k.id_karyawan,
    k.nama,
    k.gaji_pokok,
    -- Hitung persentase kehadiran
    ROUND((COUNT(DISTINCT DATE(a.tanggal)) / DAY(LAST_DAY('2024-01-01'))) * 100, 2) as persentase_kehadiran,
    -- Hitung insentif
    CASE 
        WHEN (COUNT(DISTINCT DATE(a.tanggal)) / DAY(LAST_DAY('2024-01-01'))) * 100 >= 90 THEN 300000
        WHEN (COUNT(DISTINCT DATE(a.tanggal)) / DAY(LAST_DAY('2024-01-01'))) * 100 >= 80 THEN 150000
        ELSE 0
    END as insentif,
    -- Hitung bonus (5% dari total penjualan)
    COALESCE(SUM(p.nominal) * 0.05, 0) as bonus,
    -- Total gaji
    k.gaji_pokok + 
    CASE 
        WHEN (COUNT(DISTINCT DATE(a.tanggal)) / DAY(LAST_DAY('2024-01-01'))) * 100 >= 90 THEN 300000
        WHEN (COUNT(DISTINCT DATE(a.tanggal)) / DAY(LAST_DAY('2024-01-01'))) * 100 >= 80 THEN 150000
        ELSE 0
    END + 
    COALESCE(SUM(p.nominal) * 0.05, 0) as total_gaji
FROM karyawan k
LEFT JOIN absensi a ON k.id_karyawan = a.id_karyawan 
    AND MONTH(a.tanggal) = 1 
    AND YEAR(a.tanggal) = 2024
    AND a.status_validasi = 'valid'
LEFT JOIN penjualan p ON k.id_karyawan = p.id_karyawan
    AND MONTH(p.tanggal) = 1
    AND YEAR(p.tanggal) = 2024
    AND p.status = 'approved'
WHERE k.role = 'karyawan'
GROUP BY k.id_karyawan, k.nama, k.gaji_pokok;
```

### 4. Dashboard Admin - Ringkasan Gaji

```sql
SELECT 
    k.nama,
    g.persentase_kehadiran,
    g.jumlah_hari_hadir,
    g.jumlah_hari_kerja,
    b.total_penjualan,
    g.insentif,
    g.bonus,
    g.total_gaji
FROM gaji g
JOIN karyawan k ON g.id_karyawan = k.id_karyawan
LEFT JOIN bonus b ON g.id_karyawan = b.id_karyawan 
    AND g.bulan = b.bulan
WHERE g.bulan = '2024-01-01'
ORDER BY k.nama;
```

---

## 🔄 Stored Procedures (Opsional)

### Procedure: Generate Gaji Bulanan

```sql
DELIMITER //

CREATE PROCEDURE GenerateGajiBulanan(IN bulan_param DATE)
BEGIN
    DECLARE done INT DEFAULT FALSE;
    DECLARE v_id_karyawan INT;
    DECLARE v_gaji_pokok DECIMAL(15,2);
    DECLARE v_hari_kerja INT;
    DECLARE v_hari_hadir INT;
    DECLARE v_persentase DECIMAL(5,2);
    DECLARE v_insentif DECIMAL(15,2);
    DECLARE v_total_penjualan DECIMAL(15,2);
    DECLARE v_bonus DECIMAL(15,2);
    DECLARE v_total_gaji DECIMAL(15,2);
    
    DECLARE cur CURSOR FOR 
        SELECT id_karyawan, gaji_pokok 
        FROM karyawan 
        WHERE role = 'karyawan';
    
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = TRUE;
    
    SET v_hari_kerja = DAY(LAST_DAY(bulan_param));
    
    OPEN cur;
    
    read_loop: LOOP
        FETCH cur INTO v_id_karyawan, v_gaji_pokok;
        IF done THEN
            LEAVE read_loop;
        END IF;
        
        -- Hitung hari hadir
        SELECT COUNT(DISTINCT tanggal) INTO v_hari_hadir
        FROM absensi
        WHERE id_karyawan = v_id_karyawan
            AND MONTH(tanggal) = MONTH(bulan_param)
            AND YEAR(tanggal) = YEAR(bulan_param)
            AND status_validasi = 'valid';
        
        -- Hitung persentase
        SET v_persentase = (v_hari_hadir / v_hari_kerja) * 100;
        
        -- Hitung insentif
        IF v_persentase >= 90 THEN
            SET v_insentif = 300000;
        ELSEIF v_persentase >= 80 THEN
            SET v_insentif = 150000;
        ELSE
            SET v_insentif = 0;
        END IF;
        
        -- Hitung total penjualan (approved only)
        SELECT COALESCE(SUM(nominal), 0) INTO v_total_penjualan
        FROM penjualan
        WHERE id_karyawan = v_id_karyawan
            AND MONTH(tanggal) = MONTH(bulan_param)
            AND YEAR(tanggal) = YEAR(bulan_param)
            AND status = 'approved';
        
        -- Hitung bonus (5%)
        SET v_bonus = v_total_penjualan * 0.05;
        
        -- Hitung total gaji
        SET v_total_gaji = v_gaji_pokok + v_insentif + v_bonus;
        
        -- Insert/Update gaji
        INSERT INTO gaji (
            id_karyawan, bulan, gaji_pokok, insentif, bonus, 
            total_gaji, persentase_kehadiran, jumlah_hari_kerja, jumlah_hari_hadir
        ) VALUES (
            v_id_karyawan, bulan_param, v_gaji_pokok, v_insentif, v_bonus,
            v_total_gaji, v_persentase, v_hari_kerja, v_hari_hadir
        )
        ON DUPLICATE KEY UPDATE
            gaji_pokok = v_gaji_pokok,
            insentif = v_insentif,
            bonus = v_bonus,
            total_gaji = v_total_gaji,
            persentase_kehadiran = v_persentase,
            jumlah_hari_kerja = v_hari_kerja,
            jumlah_hari_hadir = v_hari_hadir,
            updated_at = CURRENT_TIMESTAMP;
        
        -- Insert/Update bonus
        INSERT INTO bonus (id_karyawan, bulan, total_penjualan, bonus)
        VALUES (v_id_karyawan, bulan_param, v_total_penjualan, v_bonus)
        ON DUPLICATE KEY UPDATE
            total_penjualan = v_total_penjualan,
            bonus = v_bonus,
            updated_at = CURRENT_TIMESTAMP;
    END LOOP;
    
    CLOSE cur;
END //

DELIMITER ;
```

**Cara menggunakan:**
```sql
CALL GenerateGajiBulanan('2024-01-01');
```

---

## 📝 Notes

1. **Timezone**: Pastikan semua timestamp menggunakan timezone yang konsisten (misalnya Asia/Jakarta)

2. **Haversine Formula**: Untuk menghitung jarak antara dua koordinat GPS, gunakan formula Haversine:
   ```sql
   -- Contoh function untuk menghitung jarak (dalam meter)
   -- Implementasi bisa dilakukan di application layer atau sebagai MySQL function
   ```

3. **Backup**: Disarankan untuk backup database secara berkala

4. **Indexing**: Index sudah ditambahkan pada kolom yang sering digunakan untuk query (tanggal, id_karyawan, status)

5. **Soft Delete**: Jika diperlukan, bisa ditambahkan kolom `deleted_at` untuk soft delete

