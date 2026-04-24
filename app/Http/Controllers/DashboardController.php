<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\HasilPenilaian;
use App\Services\SmartService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display dashboard
     */
    public function index()
    {
        $user = auth()->user();
        
        // Statistik umum
        $totalPegawai = Pegawai::where('status_kepegawaian', 'aktif')->count();
        $totalKriteria = Kriteria::where('is_active', true)->count();
        // Query penilaian untuk bulan ini (periode disimpan sebagai date Y-m-01)
        $periodeBulanIni = Carbon::now()->format('Y-m-01');
        $totalPenilaian = Penilaian::whereYear('periode', Carbon::now()->year)
            ->whereMonth('periode', Carbon::now()->month)
            ->count();
        
        // Periode terakhir yang sudah dihitung
        $periodeTerakhirRaw = HasilPenilaian::max('periode');
        
        // Convert periode dari date ke Y-m format untuk display
        if ($periodeTerakhirRaw) {
            if ($periodeTerakhirRaw instanceof \Carbon\Carbon) {
                $periodeTerakhir = $periodeTerakhirRaw->format('Y-m');
            } elseif (is_string($periodeTerakhirRaw) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $periodeTerakhirRaw)) {
                $periodeTerakhir = substr($periodeTerakhirRaw, 0, 7);
            } else {
                $periodeTerakhir = $periodeTerakhirRaw;
            }
        } else {
            $periodeTerakhir = null;
        }
        
        $totalHasil = $periodeTerakhirRaw ? HasilPenilaian::where('periode', $periodeTerakhirRaw)->count() : 0;
        
        // Statistik perhitungan terakhir
        $statistik = null;
        if ($periodeTerakhir) {
            try {
                $statistik = SmartService::getStatistik($periodeTerakhir);
            } catch (\Exception $e) {
                // Ignore error
            }
        }

        // Top 5 ranking terakhir
        $topRanking = $periodeTerakhirRaw ? HasilPenilaian::where('periode', $periodeTerakhirRaw)
            ->with('pegawai')
            ->orderBy('ranking', 'asc')
            ->limit(5)
            ->get() : collect();

        return view('dashboard', compact(
            'user',
            'totalPegawai',
            'totalKriteria',
            'totalPenilaian',
            'periodeTerakhir',
            'totalHasil',
            'statistik',
            'topRanking'
        ));
    }
}

