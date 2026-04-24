<?php

namespace App\Services;

use App\Models\Gaji;
use App\Models\Bonus;
use App\Models\Karyawan;
use App\Models\Penjualan;
use App\Services\AbsensiService;
use App\Services\PenjualanService;
use Carbon\Carbon;

class GajiService
{
    /**
     * Generate gaji bulanan for all karyawan
     */
    public static function generateGajiBulanan($bulan, $tahun)
    {
        $karyawanList = Karyawan::where('role', 'karyawan')->get();
        $results = [];

        foreach ($karyawanList as $karyawan) {
            $gaji = self::calculateGaji($karyawan->id_karyawan, $bulan, $tahun);
            $results[] = $gaji;
        }

        return $results;
    }

    /**
     * Calculate gaji for a karyawan
     */
    public static function calculateGaji($karyawanId, $bulan, $tahun)
    {
        $karyawan = Karyawan::findOrFail($karyawanId);

        // Calculate persentase kehadiran
        $kehadiran = AbsensiService::calculatePersentaseKehadiran($karyawanId, $bulan, $tahun);
        $persentase = $kehadiran['persentase'];

        // Calculate insentif
        $insentif = AbsensiService::calculateInsentif($persentase);

        // Calculate bonus (5% dari setiap item penjualan yang diinput karyawan)
        // Bonus dihitung dari setiap item penjualan dengan status approved
        $penjualanList = Penjualan::where('id_karyawan', $karyawanId)
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->where('status', 'approved')
            ->get();
        
        // Hitung bonus: 5% dari setiap item penjualan
        $bonus = 0;
        $totalPenjualan = 0;
        foreach ($penjualanList as $penjualan) {
            $bonusPerItem = $penjualan->nominal * 0.05; // 5% dari setiap item
            $bonus += $bonusPerItem;
            $totalPenjualan += $penjualan->nominal;
        }

        // Gaji harian per hari
        $gajiHarian = 150000;
        
        // Calculate total gaji harian (gaji harian * jumlah hari hadir)
        $totalGajiHarian = $gajiHarian * $kehadiran['jumlah_hari_hadir'];

        // Calculate total gaji (gaji harian + insentif + bonus)
        $totalGaji = $totalGajiHarian + $insentif + $bonus;

        // Create bulan date (first day of month)
        $bulanDate = Carbon::create($tahun, $bulan, 1)->format('Y-m-d');

        // Save or update gaji
        $gaji = Gaji::updateOrCreate(
            [
                'id_karyawan' => $karyawanId,
                'bulan' => $bulanDate,
            ],
            [
                'gaji_pokok' => 0, // Tidak digunakan lagi, tetap 0 untuk kompatibilitas
                'gaji_harian' => $gajiHarian,
                'total_gaji_harian' => $totalGajiHarian,
                'insentif' => $insentif,
                'bonus' => $bonus,
                'total_gaji' => $totalGaji,
                'persentase_kehadiran' => $persentase,
                'jumlah_hari_kerja' => $kehadiran['jumlah_hari_kerja'],
                'jumlah_hari_hadir' => $kehadiran['jumlah_hari_hadir'],
            ]
        );

        // Save or update bonus
        Bonus::updateOrCreate(
            [
                'id_karyawan' => $karyawanId,
                'bulan' => $bulanDate,
            ],
            [
                'total_penjualan' => $totalPenjualan,
                'bonus' => $bonus,
            ]
        );

        return $gaji;
    }

    /**
     * Get gaji bulanan for karyawan
     */
    public static function getGajiBulanan($karyawanId, $bulan = null, $tahun = null)
    {
        if (!$bulan) {
            $bulan = Carbon::now()->month;
        }
        if (!$tahun) {
            $tahun = Carbon::now()->year;
        }

        $bulanDate = Carbon::create($tahun, $bulan, 1)->format('Y-m-d');

        $gaji = Gaji::where('id_karyawan', $karyawanId)
            ->where('bulan', $bulanDate)
            ->first();

        // If gaji not exists, calculate it
        if (!$gaji) {
            $gaji = self::calculateGaji($karyawanId, $bulan, $tahun);
        }

        return $gaji;
    }
}

