<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\Absensi;
use App\Models\Penjualan;
use App\Models\Gaji;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard stats
     */
    public function index()
    {
        $bulanIni = Carbon::now();
        $hariKerjaBulanIni = $bulanIni->daysInMonth;
        
        // Total karyawan aktif (hanya role karyawan, tanpa duplikat username)
        $totalKaryawan = Karyawan::where('role', 'karyawan')
            ->get()
            ->unique('username')
            ->count();
        
        // Rata-rata kehadiran bulan ini
        // Hitung persentase kehadiran per karyawan, lalu ambil rata-ratanya
        $karyawanList = Karyawan::where('role', 'karyawan')
            ->get()
            ->unique('username'); // Hapus duplikat berdasarkan username
        $totalPersentase = 0;
        $karyawanDenganAbsensi = 0;
        
        foreach ($karyawanList as $karyawan) {
            $jumlahHariHadir = Absensi::where('id_karyawan', $karyawan->id_karyawan)
                ->whereYear('tanggal', $bulanIni->year)
                ->whereMonth('tanggal', $bulanIni->month)
                ->where('status_validasi', 'valid')
                ->distinct('tanggal')
                ->count('tanggal');
            
            if ($hariKerjaBulanIni > 0) {
                $persentaseKehadiran = ($jumlahHariHadir / $hariKerjaBulanIni) * 100;
                $totalPersentase += $persentaseKehadiran;
                $karyawanDenganAbsensi++;
            }
        }
        
        $rataRataKehadiran = $karyawanDenganAbsensi > 0 
            ? round($totalPersentase / $karyawanDenganAbsensi, 2) 
            : 0;

        // Total penjualan bulan ini (hanya yang approved)
        $totalPenjualan = Penjualan::whereYear('tanggal', $bulanIni->year)
            ->whereMonth('tanggal', $bulanIni->month)
            ->where('status', 'approved')
            ->sum('nominal');

        // Total gaji bulan ini
        // Hitung langsung dari data absensi dan penjualan untuk akurasi
        $bulanDate = $bulanIni->format('Y-m-01');
        $totalGaji = 0;
        
        // Ambil semua karyawan aktif (tanpa duplikat)
        $karyawanAktif = Karyawan::where('role', 'karyawan')
            ->get()
            ->unique('username');
        
        foreach ($karyawanAktif as $karyawan) {
            // Hitung jumlah hari hadir
            $jumlahHariHadir = Absensi::where('id_karyawan', $karyawan->id_karyawan)
                ->whereYear('tanggal', $bulanIni->year)
                ->whereMonth('tanggal', $bulanIni->month)
                ->where('status_validasi', 'valid')
                ->distinct('tanggal')
                ->count('tanggal');
            
            // Gaji harian
            $gajiHarian = 150000;
            $totalGajiHarian = $gajiHarian * $jumlahHariHadir;
            
            // Hitung persentase kehadiran untuk insentif
            $persentaseKehadiran = $hariKerjaBulanIni > 0 
                ? ($jumlahHariHadir / $hariKerjaBulanIni) * 100 
                : 0;
            
            // Hitung insentif
            $insentif = 0;
            if ($persentaseKehadiran >= 90) {
                $insentif = 300000;
            } elseif ($persentaseKehadiran >= 80) {
                $insentif = 150000;
            }
            
            // Hitung bonus (5% dari setiap item penjualan yang diinput karyawan)
            $penjualanList = Penjualan::where('id_karyawan', $karyawan->id_karyawan)
                ->whereYear('tanggal', $bulanIni->year)
                ->whereMonth('tanggal', $bulanIni->month)
                ->where('status', 'approved')
                ->get();
            
            // Hitung bonus: 5% dari setiap item penjualan
            $bonus = 0;
            $totalPenjualanKaryawan = 0;
            foreach ($penjualanList as $penjualan) {
                $bonusPerItem = $penjualan->nominal * 0.05; // 5% dari setiap item
                $bonus += $bonusPerItem;
                $totalPenjualanKaryawan += $penjualan->nominal;
            }
            
            // Total gaji karyawan
            $totalGaji += ($totalGajiHarian + $insentif + $bonus);
        }

        // Absensi hari ini (semua status: valid, pending, invalid)
        try {
            $today = Carbon::today();
            // Gunakan whereDate dengan Carbon instance untuk kompatibilitas dengan date casting
            $absensiHariIni = Absensi::whereDate('tanggal', $today)
                ->count();
        } catch (\Exception $e) {
            \Log::error('Error counting absensi hari ini: ' . $e->getMessage());
            $absensiHariIni = 0;
        }

        // Penjualan pending
        try {
            $penjualanPending = Penjualan::where('status', 'pending')->count();
        } catch (\Exception $e) {
            \Log::error('Error counting penjualan pending: ' . $e->getMessage());
            $penjualanPending = 0;
        }

        return response()->json([
            'success' => true,
            'data' => [
                'total_karyawan' => $totalKaryawan,
                'rata_rata_kehadiran' => $rataRataKehadiran,
                'total_penjualan_bulan_ini' => $totalPenjualan,
                'total_gaji_bulan_ini' => $totalGaji,
                'absensi_hari_ini' => $absensiHariIni,
                'penjualan_pending' => $penjualanPending,
            ]
        ]);
    }
}

