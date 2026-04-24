<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Services\PenjualanService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PenjualanController extends Controller
{
    /**
     * Create penjualan
     */
    public function store(Request $request)
    {
        try {
            \Log::info('Penjualan store request', [
                'data' => $request->all()
            ]);

            $request->validate([
                'tanggal' => 'required|date',
                'produk' => 'required|string|max:100',
                'jumlah' => 'nullable|integer|min:1',
                'nominal' => 'required|numeric|min:0',
            ]);

            $user = auth('api')->user();
            if (!$user) {
                \Log::warning('Penjualan store: User not authenticated');
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }
            $karyawanId = $user->id_karyawan;

            \Log::info('Creating penjualan', [
                'karyawan_id' => $karyawanId,
                'data' => $request->all()
            ]);

            $penjualan = PenjualanService::createPenjualan($karyawanId, $request->all());

            \Log::info('Penjualan created', [
                'id_penjualan' => $penjualan->id_penjualan
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Data penjualan berhasil disimpan',
                'data' => [
                    'id_penjualan' => $penjualan->id_penjualan,
                    'tanggal' => $penjualan->tanggal->format('Y-m-d'),
                    'produk' => $penjualan->produk,
                    'jumlah' => $penjualan->jumlah,
                    'nominal' => $penjualan->nominal,
                    'status' => $penjualan->status,
                ]
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Penjualan store validation error', [
                'errors' => $e->errors()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Penjualan store error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get penjualan history
     */
    public function index(Request $request)
    {
        try {
            $user = auth('api')->user();
            if (!$user) {
                \Log::warning('Penjualan index: User not authenticated');
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }
            $karyawanId = $user->id_karyawan;
            $bulan = $request->get('bulan', Carbon::now()->month);
            $tahun = $request->get('tahun', Carbon::now()->year);

            \Log::info('Penjualan index request', [
                'karyawan_id' => $karyawanId,
                'bulan' => $bulan,
                'tahun' => $tahun
            ]);

            $penjualanList = PenjualanService::getPenjualanHistory($karyawanId, $bulan, $tahun);
            $totalPenjualan = PenjualanService::calculateTotalPenjualanBulanan($karyawanId, $bulan, $tahun);

            \Log::info('Penjualan data found', [
                'count' => $penjualanList->count(),
                'total' => $totalPenjualan
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'bulan' => sprintf('%02d', $bulan) . '-' . $tahun,
                    'total_penjualan' => $totalPenjualan,
                    'penjualan' => $penjualanList->map(function ($item) {
                        return [
                            'id_penjualan' => $item->id_penjualan,
                            'tanggal' => $item->tanggal->format('Y-m-d'),
                            'produk' => $item->produk,
                            'jumlah' => $item->jumlah,
                            'nominal' => (float)$item->nominal,
                            'status' => $item->status,
                        ];
                    })->values()
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Penjualan index error', [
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

