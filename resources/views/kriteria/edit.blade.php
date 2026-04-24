@extends('layouts.app')

@section('title', 'Edit Kriteria')

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit Kriteria</h1>
    <p class="page-subtitle">Edit kriteria: {{ $kriteria->nama_kriteria }}</p>
</div>

<form method="POST" action="{{ route('kriteria.update', $kriteria->id_kriteria) }}">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label for="kode_kriteria">Kode Kriteria *</label>
        <input type="text" id="kode_kriteria" name="kode_kriteria" value="{{ old('kode_kriteria', $kriteria->kode_kriteria) }}" required>
    </div>

    <div class="form-group">
        <label for="nama_kriteria">Nama Kriteria *</label>
        <input type="text" id="nama_kriteria" name="nama_kriteria" value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}" required>
    </div>

    <div class="form-group">
        <label for="deskripsi">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $kriteria->deskripsi) }}</textarea>
    </div>

    <div class="form-group">
        <label for="bobot">Bobot (0-1) *</label>
        <input type="number" id="bobot" name="bobot" step="0.0001" min="0" max="1" value="{{ old('bobot', $kriteria->bobot) }}" required>
        <small style="color: #6b7280;">Contoh: 0.25 untuk 25%</small>
    </div>

    <div class="form-group">
        <label for="sifat">Sifat *</label>
        <select id="sifat" name="sifat" required>
            <option value="benefit" {{ old('sifat', $kriteria->sifat) === 'benefit' ? 'selected' : '' }}>Benefit (Semakin besar semakin baik)</option>
            <option value="cost" {{ old('sifat', $kriteria->sifat) === 'cost' ? 'selected' : '' }}>Cost (Semakin kecil semakin baik)</option>
        </select>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
        <div class="form-group">
            <label for="skala_min">Skala Minimum *</label>
            <input type="number" id="skala_min" name="skala_min" value="{{ old('skala_min', $kriteria->skala_min) }}" required>
        </div>
        <div class="form-group">
            <label for="skala_max">Skala Maksimum *</label>
            <input type="number" id="skala_max" name="skala_max" value="{{ old('skala_max', $kriteria->skala_max) }}" required>
        </div>
    </div>

    <div class="form-group">
        <label for="is_active">Status *</label>
        <select id="is_active" name="is_active" required>
            <option value="1" {{ old('is_active', $kriteria->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ old('is_active', $kriteria->is_active) == 0 ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>

    <div class="form-group">
        <label for="urutan">Urutan</label>
        <input type="number" id="urutan" name="urutan" value="{{ old('urutan', $kriteria->urutan) }}" min="1">
    </div>

    <div style="display: flex; gap: 1rem;">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection

