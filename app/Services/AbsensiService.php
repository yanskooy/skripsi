<?php

namespace App\Services;

use App\Models\Absensi;
use App\Models\Karyawan;
use App\Services\LocationService;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class AbsensiService
{
    /**
     * Create absensi record
     */
    public static function createAbsensi($karyawanId, $fotoSelfie, $lat, $long)
    {
        $karyawan = Karyawan::findOrFail($karyawanId);
        
        // Validate location
        $locationValidation = LocationService::validateLocation(
            $lat,
            $long,
            $karyawan->lokasi_kantor_lat,
            $karyawan->lokasi_kantor_long,
            500
        );

        // Check if already absen today
        $todayAbsensi = Absensi::where('id_karyawan', $karyawanId)
            ->whereDate('tanggal', Carbon::today())
            ->first();

        if ($todayAbsensi) {
            throw new \Exception('Anda sudah melakukan absensi hari ini');
        }

        // Save foto selfie
        $fotoPath = $fotoSelfie->store('selfies', 'public');

        // Determine status kehadiran (terlambat if after 08:00)
        $jamMasuk = Carbon::now();
        $jamMasukStandar = Carbon::today()->setTime(8, 0, 0);
        $statusKehadiran = $jamMasuk->greaterThan($jamMasukStandar) ? 'terlambat' : 'hadir';

        // Create absensi
        // Jika jarak > 500m, set status ke 'pending' agar admin bisa memvalidasi
        $statusValidasi = $locationValidation['valid'] ? 'valid' : 'pending';
        
        $absensi = Absensi::create([
            'id_karyawan' => $karyawanId,
            'tanggal' => Carbon::today(),
            'jam_masuk' => $jamMasuk->format('H:i:s'),
            'foto_selfie' => $fotoPath,
            'lat' => $lat,
            'long' => $long,
            'jarak_dari_kantor' => $locationValidation['distance'],
            'status_kehadiran' => $statusKehadiran,
            'status_validasi' => $statusValidasi,
        ]);

        return $absensi;
    }

    /**
     * Get absensi history for karyawan
     */
    public static function getAbsensiHistory($karyawanId, $bulan = null, $tahun = null, $includeInvalid = false)
    {
        $query = Absensi::where('id_karyawan', $karyawanId);
        
        // Jika tidak include invalid, hanya ambil yang valid
        if (!$includeInvalid) {
            $query->where('status_validasi', 'valid');
        }

        if ($bulan && $tahun) {
            $query->whereYear('tanggal', $tahun)
                  ->whereMonth('tanggal', $bulan);
        }

        return $query->orderBy('tanggal', 'desc')->get();
    }

    /**
     * Calculate persentase kehadiran
     */
    public static function calculatePersentaseKehadiran($karyawanId, $bulan, $tahun)
    {
        // Get jumlah hari kerja dalam bulan
        $jumlahHariKerja = self::getJumlahHariKerja($bulan, $tahun);

        // Get jumlah hari hadir (valid absensi)
        $jumlahHariHadir = Absensi::where('id_karyawan', $karyawanId)
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->where('status_validasi', 'valid')
            ->distinct('tanggal')
            ->count('tanggal');

        $persentase = $jumlahHariKerja > 0 
            ? round(($jumlahHariHadir / $jumlahHariKerja) * 100, 2) 
            : 0;

        return [
            'persentase' => $persentase,
            'jumlah_hari_hadir' => $jumlahHariHadir,
            'jumlah_hari_kerja' => $jumlahHariKerja,
        ];
    }

    /**
     * Get jumlah hari kerja dalam bulan (exclude weekend)
     */
    private static function getJumlahHariKerja($bulan, $tahun)
    {
        $tanggal = Carbon::create($tahun, $bulan, 1);
        $jumlahHari = $tanggal->daysInMonth;
        $hariKerja = 0;

        for ($i = 1; $i <= $jumlahHari; $i++) {
            $tanggal->day($i);
            // Exclude weekend (Saturday = 6, Sunday = 0)
            if ($tanggal->dayOfWeek != Carbon::SATURDAY && $tanggal->dayOfWeek != Carbon::SUNDAY) {
                $hariKerja++;
            }
        }

        return $hariKerja;
    }

    /**
     * Calculate insentif based on persentase kehadiran
     */
    public static function calculateInsentif($persentase)
    {
        if ($persentase >= 90) {
            return 300000;
        } elseif ($persentase >= 80) {
            return 150000;
        } else {
            return 0;
        }
    }
}

