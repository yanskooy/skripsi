<?php

namespace App\Http\Controllers;

use App\Models\Penilaian;
use App\Models\Pegawai;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PenilaianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $periode = $request->get('periode', Carbon::now()->format('Y-m'));
        
        // Gunakan whereYear dan whereMonth karena periode disimpan sebagai date (Y-m-01)
        // Filter hanya penilaian untuk pegawai aktif
        $penilaianList = Penilaian::whereYear('periode', Carbon::createFromFormat('Y-m', $periode)->year)
            ->whereMonth('periode', Carbon::createFromFormat('Y-m', $periode)->month)
            ->with(['pegawai' => function($query) {
                $query->where('status_kepegawaian', 'aktif');
            }, 'kriteria'])
            ->whereHas('pegawai', function($query) {
                $query->where('status_kepegawaian', 'aktif');
            })
            ->orderBy('pegawai_id')
            ->orderBy('kriteria_id')
            ->get()
            ->groupBy('pegawai_id');

        $pegawaiList = Pegawai::where('status_kepegawaian', 'aktif')->orderBy('nama')->get();
        $kriteriaList = Kriteria::where('is_active', true)->orderBy('nama_kriteria')->get();
        
        // Cari pegawai aktif yang belum dinilai untuk periode ini
        $pegawaiSudahDinilai = $penilaianList->keys()->toArray();
        $pegawaiBelumDinilai = $pegawaiList->whereNotIn('id_pegawai', $pegawaiSudahDinilai)->values();

        return view('penilaian.index', compact('penilaianList', 'pegawaiList', 'kriteriaList', 'periode', 'pegawaiBelumDinilai'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pegawaiList = Pegawai::where('status_kepegawaian', 'aktif')->orderBy('nama')->get();
        $kriteriaList = Kriteria::where('is_active', true)->orderBy('nama_kriteria')->get();
        $periode = request('periode', Carbon::now()->format('Y-m'));

        return view('penilaian.create', compact('pegawaiList', 'kriteriaList', 'periode'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_pegawai' => 'required|exists:pegawai,id_pegawai',
            'periode' => 'required|date_format:Y-m',
            'penilaian' => 'required|array',
            'penilaian.*.id_kriteria' => 'required|exists:kriteria,id_kriteria',
            'penilaian.*.nilai' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $idPegawai = $request->id_pegawai;
        $periode = $request->periode;
        
        // Validasi: Pastikan pegawai yang dinilai adalah pegawai aktif
        $pegawai = Pegawai::find($idPegawai);
        if (!$pegawai) {
            return back()->with('error', 'Pegawai tidak ditemukan.')->withInput();
        }
        
        if ($pegawai->status_kepegawaian !== 'aktif') {
            return back()->with('error', 'Hanya pegawai aktif yang dapat dinilai.')->withInput();
        }
        
        // Convert periode ke format date untuk query (Y-m-01)
        $periodeDate = Carbon::createFromFormat('Y-m', $periode)->format('Y-m-01');

        // Hapus penilaian lama untuk pegawai dan periode ini
        // Gunakan whereYear dan whereMonth untuk memastikan match dengan format database
        Penilaian::where('pegawai_id', $idPegawai)
            ->whereYear('periode', Carbon::createFromFormat('Y-m', $periode)->year)
            ->whereMonth('periode', Carbon::createFromFormat('Y-m', $periode)->month)
            ->delete();

        // Simpan penilaian baru
        foreach ($request->penilaian as $item) {
            $kriteria = Kriteria::find($item['id_kriteria']);
            
            if (!$kriteria) {
                return back()->with('error', 'Kriteria tidak ditemukan.')->withInput();
            }
            
            // Validasi nilai dalam range skala
            if ($item['nilai'] < $kriteria->skala_min || $item['nilai'] > $kriteria->skala_max) {
                return back()->with('error', "Nilai untuk {$kriteria->nama_kriteria} harus antara {$kriteria->skala_min} - {$kriteria->skala_max}")
                    ->withInput();
            }

            // Gunakan updateOrCreate untuk menghindari duplicate
            Penilaian::updateOrCreate(
                [
                    'pegawai_id' => $idPegawai,
                    'kriteria_id' => $item['id_kriteria'],
                    'periode' => $periodeDate,
                ],
                [
                    'nilai' => $item['nilai'],
                ]
            );
        }

        return redirect()->route('penilaian.index', ['periode' => $periode])
            ->with('success', 'Penilaian berhasil disimpan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $penilaian = Penilaian::findOrFail($id);
        $pegawaiList = Pegawai::where('status_kepegawaian', 'aktif')->orderBy('nama')->get();
        $kriteriaList = Kriteria::where('is_active', true)->orderBy('nama_kriteria')->get();

        return view('penilaian.edit', compact('penilaian', 'pegawaiList', 'kriteriaList'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $penilaian = Penilaian::findOrFail($id);
        
        // Validasi: Pastikan pegawai masih aktif
        if ($penilaian->pegawai->status_kepegawaian !== 'aktif') {
            return back()->with('error', 'Tidak dapat mengupdate penilaian untuk pegawai nonaktif.');
        }
        
        $kriteria = $penilaian->kriteria;

        $validator = Validator::make($request->all(), [
            'nilai' => 'required|numeric|min:' . $kriteria->skala_min . '|max:' . $kriteria->skala_max,
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $penilaian->update(['nilai' => $request->nilai]);

        return redirect()->route('penilaian.index', ['periode' => $penilaian->periode])
            ->with('success', 'Penilaian berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $penilaian = Penilaian::findOrFail($id);
        $periode = $penilaian->periode;
        $penilaian->delete();

        return redirect()->route('penilaian.index', ['periode' => $periode])
            ->with('success', 'Penilaian berhasil dihapus');
    }

    /**
     * Get penilaian by pegawai
     */
    public function getByPegawai($idPegawai, $periode = null)
    {
        if (!$periode) {
            $periode = Carbon::now()->format('Y-m');
        }

        // Gunakan whereYear dan whereMonth karena periode disimpan sebagai date (Y-m-01)
        $penilaianList = Penilaian::where('pegawai_id', $idPegawai)
            ->whereYear('periode', Carbon::createFromFormat('Y-m', $periode)->year)
            ->whereMonth('periode', Carbon::createFromFormat('Y-m', $periode)->month)
            ->with('kriteria')
            ->get();

        return response()->json($penilaianList);
    }
}

