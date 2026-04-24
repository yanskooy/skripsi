@extends('layouts.app')

@section('title', 'Tambah Penilaian')

@section('content')
<div class="page-header">
    <h1 class="page-title">Tambah Penilaian</h1>
    <p class="page-subtitle">Input penilaian pegawai untuk periode tertentu</p>
</div>

<form method="POST" action="{{ route('penilaian.store') }}" id="penilaianForm">
    @csrf
    
    <div class="form-group">
        <label for="id_pegawai">Pegawai *</label>
        <select id="id_pegawai" name="id_pegawai" required>
            <option value="">Pilih Pegawai</option>
            @foreach($pegawaiList as $p)
            <option value="{{ $p->id_pegawai }}" {{ (old('id_pegawai', request('pegawai')) == $p->id_pegawai) ? 'selected' : '' }}>
                {{ $p->nama }} - {{ $p->kode_pegawai }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label for="periode">Periode *</label>
        <input type="month" id="periode" name="periode" value="{{ old('periode', request('periode', $periode)) }}" required>
    </div>

    <div style="background: #f9fafb; padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem;">
        <h3 style="margin-bottom: 1rem; color: #374151;">Nilai per Kriteria</h3>
        
        @foreach($kriteriaList as $index => $kriteria)
        <div class="form-group" style="margin-bottom: 1rem;">
            <label for="penilaian_{{ $kriteria->id_kriteria }}">
                {{ $kriteria->nama_kriteria }} 
                <span style="color: #6b7280; font-size: 0.875rem;">
                    (Skala: {{ $kriteria->skala_min }} - {{ $kriteria->skala_max }}, 
                    {{ $kriteria->sifat === 'benefit' ? 'Benefit' : 'Cost' }})
                </span>
            </label>
            <input 
                type="number" 
                id="penilaian_{{ $kriteria->id_kriteria }}" 
                name="penilaian[{{ $index }}][nilai]" 
                step="0.01"
                min="{{ $kriteria->skala_min }}" 
                max="{{ $kriteria->skala_max }}"
                value="{{ old('penilaian.' . $index . '.nilai') }}"
                required
            >
            <input type="hidden" name="penilaian[{{ $index }}][id_kriteria]" value="{{ $kriteria->id_kriteria }}">
        </div>
        @endforeach
    </div>

    <div style="display: flex; gap: 1rem;">
        <button type="submit" class="btn btn-primary">Simpan Penilaian</button>
        <a href="{{ route('penilaian.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection

