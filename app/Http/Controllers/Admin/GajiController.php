<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gaji;
use App\Services\GajiService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class GajiController extends Controller
{
    /**
     * Get all gaji
     */
    public function index(Request $request)
    {
        $query = Gaji::with('karyawan');

        if ($request->has('bulan') && $request->has('tahun')) {
            $bulanDate = Carbon::create($request->tahun, $request->bulan, 1)->format('Y-m-d');
            $query->where('bulan', $bulanDate);
        }

        if ($request->has('id_karyawan')) {
            $query->where('id_karyawan', $request->id_karyawan);
        }

        $gaji = $query->orderBy('bulan', 'desc')
            ->orderBy('id_karyawan')
            ->get()
            ->map(function ($item) {
                return [
                    'id_gaji' => $item->id_gaji,
                    'id_karyawan' => $item->id_karyawan,
                    'bulan' => $item->bulan->format('Y-m-d'),
                    'gaji_harian' => $item->gaji_harian ?? 150000,
                    'total_gaji_harian' => $item->total_gaji_harian ?? 0,
                    'insentif' => $item->insentif,
                    'bonus' => $item->bonus,
                    'total_gaji' => $item->total_gaji,
                    'persentase_kehadiran' => $item->persentase_kehadiran,
                    'jumlah_hari_kerja' => $item->jumlah_hari_kerja,
                    'jumlah_hari_hadir' => $item->jumlah_hari_hadir,
                    'karyawan' => [
                        'id_karyawan' => $item->karyawan->id_karyawan,
                        'nama' => $item->karyawan->nama,
                        'jabatan' => $item->karyawan->jabatan,
                    ],
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'bulan' => $request->has('bulan') ? sprintf('%02d', $request->bulan) . '-' . $request->tahun : null,
                'gaji' => $gaji,
            ]
        ]);
    }

    /**
     * Generate gaji bulanan
     */
    public function generate(Request $request)
    {
        $request->validate([
            'bulan' => 'required|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2020',
        ]);

        $results = GajiService::generateGajiBulanan($request->bulan, $request->tahun);

        $totalGaji = collect($results)->sum('total_gaji');

        return response()->json([
            'success' => true,
            'message' => 'Gaji bulanan berhasil di-generate',
            'data' => [
                'bulan' => sprintf('%02d', $request->bulan) . '-' . $request->tahun,
                'total_karyawan' => count($results),
                'total_gaji' => $totalGaji,
            ]
        ]);
    }
}

