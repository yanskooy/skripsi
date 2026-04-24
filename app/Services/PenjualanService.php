<?php

namespace App\Services;

use App\Models\Penjualan;
use Carbon\Carbon;

class PenjualanService
{
    /**
     * Create penjualan record
     */
    public static function createPenjualan($karyawanId, $data)
    {
        return Penjualan::create([
            'id_karyawan' => $karyawanId,
            'tanggal' => $data['tanggal'],
            'produk' => $data['produk'],
            'jumlah' => $data['jumlah'] ?? 1,
            'nominal' => $data['nominal'],
            'status' => 'pending',
        ]);
    }

    /**
     * Get penjualan history for karyawan
     */
    public static function getPenjualanHistory($karyawanId, $bulan = null, $tahun = null)
    {
        $query = Penjualan::where('id_karyawan', $karyawanId);

        if ($bulan && $tahun) {
            $query->whereYear('tanggal', $tahun)
                  ->whereMonth('tanggal', $bulan);
        }

        return $query->orderBy('tanggal', 'desc')->get();
    }

    /**
     * Calculate total penjualan bulanan (approved only)
     */
    public static function calculateTotalPenjualanBulanan($karyawanId, $bulan, $tahun)
    {
        return Penjualan::where('id_karyawan', $karyawanId)
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->where('status', 'approved')
            ->sum('nominal');
    }

    /**
     * Approve or reject penjualan
     */
    public static function approvePenjualan($penjualanId, $action, $adminId, $catatan = null)
    {
        $penjualan = Penjualan::findOrFail($penjualanId);

        $penjualan->update([
            'status' => $action === 'approve' ? 'approved' : 'rejected',
            'id_admin_approve' => $adminId,
            'catatan_admin' => $catatan,
        ]);

        return $penjualan;
    }
}

