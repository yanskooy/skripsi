<?php

namespace App\Http\Controllers;

use App\Models\HasilPenilaian;
use App\Services\SmartService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HasilController extends Controller
{
    /**
     * Display a listing of hasil
     */
    public function index(Request $request)
    {
        $periode = $request->get('periode', Carbon::now()->format('Y-m'));
        
        // Convert periode ke format date untuk query (Y-m-01)
        $periodeDate = Carbon::createFromFormat('Y-m', $periode)->format('Y-m-01');

        $hasilList = HasilPenilaian::where('periode', $periodeDate)
            ->with('pegawai')
            ->orderBy('ranking', 'asc')
            ->paginate(10);

        $statistik = SmartService::getStatistik($periode);

        $periodeList = HasilPenilaian::select('periode')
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

        return view('hasil.index', compact('hasilList', 'statistik', 'periode', 'periodeList'));
    }

    /**
     * Display ranking page
     */
    public function ranking(Request $request)
    {
        $periode = $request->get('periode', Carbon::now()->format('Y-m'));
        
        // Convert periode ke format date untuk query (Y-m-01)
        $periodeDate = Carbon::createFromFormat('Y-m', $periode)->format('Y-m-01');

        $hasilList = HasilPenilaian::where('periode', $periodeDate)
            ->with('pegawai')
            ->orderBy('ranking', 'asc')
            ->get();

        $statistik = SmartService::getStatistik($periode);

        $periodeList = HasilPenilaian::select('periode')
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

        return view('hasil.ranking', compact('hasilList', 'statistik', 'periode', 'periodeList'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $hasil = HasilPenilaian::with('pegawai')->findOrFail($id);
        $detailPerhitungan = json_decode($hasil->detail_perhitungan, true);

        return view('hasil.show', compact('hasil', 'detailPerhitungan'));
    }

    /**
     * Export to PDF
     */
    public function exportPdf(Request $request)
    {
        $periode = $request->get('periode', Carbon::now()->format('Y-m'));
        
        // Convert periode ke format date untuk query (Y-m-01)
        $periodeDate = Carbon::createFromFormat('Y-m', $periode)->format('Y-m-01');

        $hasilList = HasilPenilaian::where('periode', $periodeDate)
            ->with('pegawai')
            ->orderBy('ranking', 'asc')
            ->get();

        $statistik = SmartService::getStatistik($periode);

        // TODO: Implement PDF export using DomPDF
        // For now, return view
        return view('hasil.export-pdf', compact('hasilList', 'statistik', 'periode'));
    }

    /**
     * Export to Excel
     */
    public function exportExcel(Request $request)
    {
        $periode = $request->get('periode', Carbon::now()->format('Y-m'));
        
        // Convert periode ke format date untuk query (Y-m-01)
        $periodeDate = Carbon::createFromFormat('Y-m', $periode)->format('Y-m-01');

        $hasilList = HasilPenilaian::where('periode', $periodeDate)
            ->with('pegawai')
            ->orderBy('ranking', 'asc')
            ->get();

        $statistik = SmartService::getStatistik($periode);

        // TODO: Implement Excel export using PhpSpreadsheet
        // For now, return view
        return view('hasil.export-excel', compact('hasilList', 'statistik', 'periode'));
    }
}

