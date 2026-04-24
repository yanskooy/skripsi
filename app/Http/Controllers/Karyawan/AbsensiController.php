<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Services\AbsensiService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    /**
     * Create absensi
     */
    public function store(Request $request)
    {
        $request->validate([
            'foto_selfie' => 'required|image|max:2048',
            'lat' => 'required|numeric',
            'long' => 'required|numeric',
        ]);

        try {
            $user = auth('api')->user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }
            $karyawanId = $user->id_karyawan;
            $absensi = AbsensiService::createAbsensi(
                $karyawanId,
                $request->file('foto_selfie'),
                $request->lat,
                $request->long
            );

            // Jika jarak > 500m, beri pesan bahwa perlu validasi admin
            if ($absensi->status_validasi === 'pending') {
                return response()->json([
                    'success' => true,
                    'message' => 'Absensi berhasil direkam. Jarak dari kantor: ' . round($absensi->jarak_dari_kantor, 0) . 'm. Absensi Anda sedang menunggu validasi admin karena jarak melebihi 500m.',
                    'data' => [
                        'id_absensi' => $absensi->id_absensi,
                        'tanggal' => $absensi->tanggal->format('Y-m-d'),
                        'jam_masuk' => $absensi->jam_masuk,
                        'jarak_dari_kantor' => $absensi->jarak_dari_kantor,
                        'status_validasi' => $absensi->status_validasi,
                    ]
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Absensi berhasil',
                'data' => [
                    'id_absensi' => $absensi->id_absensi,
                    'tanggal' => $absensi->tanggal->format('Y-m-d'),
                    'jam_masuk' => $absensi->jam_masuk,
                    'jarak_dari_kantor' => $absensi->jarak_dari_kantor,
                    'status_validasi' => $absensi->status_validasi,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get absensi history
     */
    public function index(Request $request)
    {
        try {
            $user = auth('api')->user();
            if (!$user) {
                \Log::warning('Absensi index: User not authenticated');
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }
            $karyawanId = $user->id_karyawan;
            $bulan = $request->get('bulan', Carbon::now()->month);
            $tahun = $request->get('tahun', Carbon::now()->year);

            \Log::info('Absensi index request', [
                'karyawan_id' => $karyawanId,
                'bulan' => $bulan,
                'tahun' => $tahun
            ]);

            // Untuk riwayat, tampilkan semua absensi (termasuk invalid)
            $absensiList = AbsensiService::getAbsensiHistory($karyawanId, $bulan, $tahun, true);
            // Untuk perhitungan kehadiran, hanya yang valid
            $kehadiran = AbsensiService::calculatePersentaseKehadiran($karyawanId, $bulan, $tahun);

            \Log::info('Absensi data found', [
                'count' => $absensiList->count(),
                'kehadiran' => $kehadiran
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'bulan' => sprintf('%02d', $bulan) . '-' . $tahun,
                    'total_hadir' => $kehadiran['jumlah_hari_hadir'],
                    'total_hari_kerja' => $kehadiran['jumlah_hari_kerja'],
                    'persentase_kehadiran' => $kehadiran['persentase'],
                    'absensi' => $absensiList->map(function ($item) {
                        return [
                            'id_absensi' => $item->id_absensi,
                            'tanggal' => $item->tanggal->format('Y-m-d'),
                            'jam_masuk' => is_string($item->jam_masuk) ? $item->jam_masuk : ($item->jam_masuk instanceof \Carbon\Carbon ? $item->jam_masuk->format('H:i:s') : $item->jam_masuk),
                            'status_kehadiran' => $item->status_kehadiran,
                            'status_validasi' => $item->status_validasi,
                            'jarak_dari_kantor' => $item->jarak_dari_kantor ? (float)$item->jarak_dari_kantor : null,
                        ];
                    })->values()
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Absensi index error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
}

