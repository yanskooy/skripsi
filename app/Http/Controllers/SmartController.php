<?php

namespace App\Http\Controllers;

use App\Services\SmartService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SmartController extends Controller
{
    /**
     * Display smart process page
     */
    public function index()
    {
        $periodeList = \App\Models\HasilPenilaian::select('periode')
            ->distinct()
            ->orderBy('periode', 'desc')
            ->get()
            ->map(function($item) {
                // Convert periode dari date ke Y-m format untuk display
                if ($item->periode instanceof \Carbon\Carbon) {
                    $item->periode = $item->periode->format('Y-m');
                } elseif (is_string($item->periode) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $item->periode)) {
                    $item->periode = substr($item->periode, 0, 7);
                }
                return $item;
            });

        $periodeTerakhir = $periodeList->first()->periode ?? null;
        $statistik = null;

        if ($periodeTerakhir) {
            try {
                $statistik = SmartService::getStatistik($periodeTerakhir);
            } catch (\Exception $e) {
                // Ignore
            }
        }

        // Ambil info pegawai aktif dan kriteria aktif
        $totalPegawaiAktif = \App\Models\Pegawai::where('status_kepegawaian', 'aktif')->count();
        $totalKriteriaAktif = \App\Models\Kriteria::where('is_active', true)->count();
        $pegawaiAktifList = \App\Models\Pegawai::where('status_kepegawaian', 'aktif')
            ->orderBy('nama')
            ->get(['id_pegawai', 'nama', 'kode_pegawai']);

        return view('smart.index', compact(
            'periodeList', 
            'periodeTerakhir', 
            'statistik',
            'totalPegawaiAktif',
            'totalKriteriaAktif',
            'pegawaiAktifList'
        ));
    }

    /**
     * Process SMART calculation
     */
    public function process(Request $request)
    {
        $request->validate([
            'periode' => 'required|date_format:Y-m',
        ]);

        try {
            $result = SmartService::processSmart($request->periode);

            return redirect()->route('smart.index')
                ->with('success', "Perhitungan SMART untuk periode {$request->periode} berhasil dilakukan. Total {$result['total_pegawai']} pegawai diproses.");
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show hasil per periode
     */
    public function showPeriode($periode)
    {
        // Convert periode ke format date untuk query (Y-m-01)
        $periodeDate = \Carbon\Carbon::createFromFormat('Y-m', $periode)->format('Y-m-01');
        
        $hasilList = \App\Models\HasilPenilaian::where('periode', $periodeDate)
            ->with('pegawai')
            ->orderBy('ranking', 'asc')
            ->get();

        $statistik = SmartService::getStatistik($periode);

        return view('smart.periode', compact('hasilList', 'periode', 'statistik'));
    }
}

