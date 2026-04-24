<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Services\GajiService;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Bonus;

class GajiController extends Controller
{
    /**
     * Get gaji bulanan
     */
    public function index(Request $request)
    {
        try {
            $user = auth('api')->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }
            
            $karyawanId = $user->id_karyawan;
            $bulan = $request->get('bulan', Carbon::now()->month);
            $tahun = $request->get('tahun', Carbon::now()->year);

            // Hitung data secara real-time dari absensi dan penjualan
            $gaji = GajiService::calculateGaji($karyawanId, $bulan, $tahun);

            // Hitung total penjualan real-time (hanya approved untuk bonus, tapi tampilkan semua untuk info)
            $totalPenjualanApproved = \App\Models\Penjualan::where('id_karyawan', $karyawanId)
                ->whereYear('tanggal', $tahun)
                ->whereMonth('tanggal', $bulan)
                ->where('status', 'approved')
                ->sum('nominal');

            // Pastikan semua nilai di-convert ke float/int untuk menghindari masalah casting
            $data = [
                'bulan' => sprintf('%02d', $bulan) . '-' . $tahun,
                'gaji_harian' => (float)($gaji->gaji_harian ?? 150000),
                'total_gaji_harian' => (float)($gaji->total_gaji_harian ?? 0),
                'insentif' => (float)($gaji->insentif ?? 0),
                'bonus' => (float)($gaji->bonus ?? 0),
                'total_gaji' => (float)($gaji->total_gaji ?? 0),
                'persentase_kehadiran' => (float)($gaji->persentase_kehadiran ?? 0),
                'jumlah_hari_hadir' => (int)($gaji->jumlah_hari_hadir ?? 0),
                'jumlah_hari_kerja' => (int)($gaji->jumlah_hari_kerja ?? 0),
                'total_penjualan' => (float)($totalPenjualanApproved ?? 0),
            ];

            \Log::info('Gaji data for karyawan', [
                'karyawan_id' => $karyawanId,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'data' => $data
            ]);

            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            \Log::error('Error loading gaji karyawan: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data gaji: ' . $e->getMessage(),
                'data' => [
                    'bulan' => sprintf('%02d', Carbon::now()->month) . '-' . Carbon::now()->year,
                    'gaji_harian' => 150000,
                    'total_gaji_harian' => 0,
                    'insentif' => 0,
                    'bonus' => 0,
                    'total_gaji' => 0,
                    'persentase_kehadiran' => 0,
                    'jumlah_hari_hadir' => 0,
                    'jumlah_hari_kerja' => 0,
                    'total_penjualan' => 0,
                ]
            ], 500);
        }
    }
}

