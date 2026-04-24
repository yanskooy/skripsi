<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pegawaiList = Pegawai::orderBy('nama', 'asc')->paginate(10);
        return view('pegawai.index', compact('pegawaiList'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pegawai.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_pegawai' => 'required|string|max:20|unique:pegawai,kode_pegawai',
            'nama' => 'required|string|max:100',
            'jabatan' => 'required|string|max:50',
            'divisi' => 'required|string|max:50',
            'status_kepegawaian' => 'required|in:aktif,nonaktif',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Pastikan status default aktif jika tidak diisi
        $data = $request->all();
        if (empty($data['status_kepegawaian'])) {
            $data['status_kepegawaian'] = 'aktif';
        }

        $pegawai = Pegawai::create($data);
        
        \Log::info('Pegawai created', [
            'id' => $pegawai->id_pegawai,
            'nama' => $pegawai->nama,
            'status' => $pegawai->status_kepegawaian,
        ]);

        return redirect()->route('pegawai.index')
            ->with('success', 'Pegawai berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        return view('pegawai.edit', compact('pegawai'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_pegawai' => 'required|string|max:20|unique:pegawai,kode_pegawai,' . $id . ',id_pegawai',
            'nama' => 'required|string|max:100',
            'jabatan' => 'required|string|max:50',
            'divisi' => 'required|string|max:50',
            'status_kepegawaian' => 'required|in:aktif,nonaktif',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Jika status berubah dari aktif ke nonaktif, beri peringatan
        $statusLama = $pegawai->status_kepegawaian;
        $statusBaru = $request->status_kepegawaian;
        
        if ($statusLama === 'aktif' && $statusBaru === 'nonaktif') {
            $totalPenilaian = $pegawai->penilaian()->count();
            if ($totalPenilaian > 0) {
                // Penilaian tetap disimpan, tapi tidak akan muncul di proses SMART
                \Log::info('Pegawai diubah menjadi nonaktif', [
                    'id' => $pegawai->id_pegawai,
                    'nama' => $pegawai->nama,
                    'total_penilaian' => $totalPenilaian,
                ]);
            }
        }

        $pegawai->update($request->all());

        $message = 'Data pegawai berhasil diupdate';
        if ($statusLama === 'aktif' && $statusBaru === 'nonaktif') {
            $message .= '. Catatan: Penilaian pegawai ini tidak akan muncul di proses SMART.';
        }

        return redirect()->route('pegawai.index')
            ->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        
        // Cek apakah ada penilaian terkait
        if ($pegawai->penilaian()->count() > 0) {
            return back()->with('error', 'Pegawai tidak dapat dihapus karena memiliki data penilaian');
        }

        $pegawai->delete();

        return redirect()->route('pegawai.index')
            ->with('success', 'Pegawai berhasil dihapus');
    }
}

