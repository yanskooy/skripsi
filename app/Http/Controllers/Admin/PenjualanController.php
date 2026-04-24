<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penjualan;
use App\Services\PenjualanService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PenjualanController extends Controller
{
    /**
     * Get all penjualan
     */
    public function index(Request $request)
    {
        $query = Penjualan::with('karyawan');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('id_karyawan')) {
            $query->where('id_karyawan', $request->id_karyawan);
        }

        if ($request->has('bulan') && $request->has('tahun')) {
            $query->whereYear('tanggal', $request->tahun)
                  ->whereMonth('tanggal', $request->bulan);
        }

        $perPage = $request->get('per_page', 10);
        $penjualan = $query->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        // Format tanggal untuk response
        $penjualanData = $penjualan->items();
        foreach ($penjualanData as $item) {
            if ($item->tanggal) {
                $item->tanggal = $item->tanggal->format('Y-m-d');
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'current_page' => $penjualan->currentPage(),
                'per_page' => $penjualan->perPage(),
                'total' => $penjualan->total(),
                'last_page' => $penjualan->lastPage(),
                'penjualan' => $penjualanData,
            ]
        ]);
    }

    /**
     * Approve or reject penjualan
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'action' => 'required|in:approve,reject',
            'catatan' => 'nullable|string',
        ]);

        $user = auth('api')->user();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }
        $adminId = $user->id_karyawan;

        $penjualan = PenjualanService::approvePenjualan(
            $id,
            $request->action,
            $adminId,
            $request->catatan
        );

        return response()->json([
            'success' => true,
            'message' => 'Penjualan berhasil di-' . ($request->action === 'approve' ? 'approve' : 'reject'),
            'data' => [
                'id_penjualan' => $penjualan->id_penjualan,
                'status' => $penjualan->status,
                'catatan_admin' => $penjualan->catatan_admin,
            ]
        ]);
    }
}

