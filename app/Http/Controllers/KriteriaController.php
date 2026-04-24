<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KriteriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kriteriaList = Kriteria::orderBy('nama_kriteria', 'asc')->get();
        $totalBobot = $kriteriaList->sum('bobot');
        
        return view('kriteria.index', compact('kriteriaList', 'totalBobot'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kriteria.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kriteria' => 'required|string|max:100',
            'bobot' => 'required|numeric|min:0|max:1',
            'sifat' => 'required|in:benefit,cost',
            'skala_min' => 'required|numeric',
            'skala_max' => 'required|numeric|gt:skala_min',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Kriteria::create($request->all());

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        return view('kriteria.edit', compact('kriteria'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $kriteria = Kriteria::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nama_kriteria' => 'required|string|max:100',
            'bobot' => 'required|numeric|min:0|max:1',
            'sifat' => 'required|in:benefit,cost',
            'skala_min' => 'required|numeric',
            'skala_max' => 'required|numeric|gt:skala_min',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $kriteria->update($request->all());

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $kriteria = Kriteria::findOrFail($id);
        
        // Cek apakah ada penilaian terkait
        if ($kriteria->penilaian()->count() > 0) {
            return back()->with('error', 'Kriteria tidak dapat dihapus karena memiliki data penilaian');
        }

        $kriteria->delete();

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria berhasil dihapus');
    }
}

