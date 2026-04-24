<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    /**
     * Get all absensi
     */
    public function index(Request $request)
    {
        try {
            $query = Absensi::with('karyawan');

            if ($request->has('tanggal')) {
                $query->whereDate('tanggal', $request->tanggal);
            }

            if ($request->has('id_karyawan')) {
                $query->where('id_karyawan', $request->id_karyawan);
            }

            if ($request->has('bulan') && $request->has('tahun')) {
                $query->whereYear('tanggal', $request->tahun)
                      ->whereMonth('tanggal', $request->bulan);
            }

            $perPage = $request->get('per_page', 10);
            $absensi = $query->orderBy('tanggal', 'desc')
                ->orderBy('jam_masuk', 'desc')
                ->paginate($perPage);

            $absensiData = $absensi->getCollection()->map(function ($item) {
                // Handle jika karyawan tidak ditemukan (null)
                $karyawanData = $item->karyawan ? [
                    'id_karyawan' => $item->karyawan->id_karyawan,
                    'nama' => $item->karyawan->nama,
                    'jabatan' => $item->karyawan->jabatan,
                ] : [
                    'id_karyawan' => null,
                    'nama' => 'Tidak Ditemukan',
                    'jabatan' => '-',
                ];

                return [
                    'id_absensi' => $item->id_absensi,
                    'tanggal' => $item->tanggal ? $item->tanggal->format('Y-m-d') : '-',
                    'jam_masuk' => is_string($item->jam_masuk) ? $item->jam_masuk : ($item->jam_masuk instanceof \Carbon\Carbon ? $item->jam_masuk->format('H:i:s') : ($item->jam_masuk ? $item->jam_masuk : '-')),
                    'foto_selfie' => $item->foto_selfie ? asset('storage/' . $item->foto_selfie) : null,
                    'jarak_dari_kantor' => $item->jarak_dari_kantor ? (float)$item->jarak_dari_kantor : null,
                    'status_kehadiran' => $item->status_kehadiran ?? 'hadir',
                    'status_validasi' => $item->status_validasi ?? 'pending',
                    'karyawan' => $karyawanData
                ];
            })->values();

            return response()->json([
                'success' => true,
                'data' => [
                    'current_page' => $absensi->currentPage(),
                    'per_page' => $absensi->perPage(),
                    'total' => $absensi->total(),
                    'last_page' => $absensi->lastPage(),
                    'absensi' => $absensiData
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error loading absensi: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal memuat data absensi: ' . $e->getMessage(),
                'data' => [
                    'current_page' => 1,
                    'per_page' => 10,
                    'total' => 0,
                    'last_page' => 1,
                    'absensi' => []
                ]
            ], 500);
        }
    }

    /**
     * Validate absensi (approve/reject)
     */
    public function validateAbsensi(Request $request, $id)
    {
        $request->validate([
            'status_validasi' => 'required|in:valid,invalid',
            'catatan' => 'nullable|string|max:500'
        ]);

        $absensi = Absensi::findOrFail($id);

        $absensi->update([
            'status_validasi' => $request->status_validasi
        ]);

        return response()->json([
            'success' => true,
            'message' => $request->status_validasi === 'valid' 
                ? 'Absensi berhasil divalidasi' 
                : 'Absensi ditolak',
            'data' => [
                'id_absensi' => $absensi->id_absensi,
                'status_validasi' => $absensi->status_validasi
            ]
        ]);
    }
}

