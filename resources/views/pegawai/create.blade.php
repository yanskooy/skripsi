@extends('layouts.app')

@section('title', 'Tambah Pegawai')

@section('content')
<div class="page-header">
    <h1 class="page-title">Tambah Pegawai</h1>
    <p class="page-subtitle">Tambah data pegawai baru</p>
</div>

<form method="POST" action="{{ route('pegawai.store') }}">
    @csrf
    
    <div class="form-group">
        <label for="kode_pegawai">Kode Pegawai *</label>
        <input type="text" id="kode_pegawai" name="kode_pegawai" value="{{ old('kode_pegawai') }}" required>
    </div>

    <div class="form-group">
        <label for="nama">Nama Lengkap *</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
    </div>

    <div class="form-group">
        <label for="jabatan">Jabatan *</label>
        <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan') }}" required>
    </div>

    <div class="form-group">
        <label for="divisi">Divisi *</label>
        <input type="text" id="divisi" name="divisi" value="{{ old('divisi') }}" required>
    </div>

    <div class="form-group">
        <label for="tanggal_masuk">Tanggal Masuk</label>
        <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk') }}">
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}">
    </div>

    <div class="form-group">
        <label for="no_hp">No. HP</label>
        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}">
    </div>

    <div class="form-group">
        <label for="status_kepegawaian">Status *</label>
        <select id="status_kepegawaian" name="status_kepegawaian" required>
            <option value="aktif" {{ old('status_kepegawaian', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="nonaktif" {{ old('status_kepegawaian') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>

    <div class="form-group">
        <label for="catatan">Catatan</label>
        <textarea id="catatan" name="catatan" rows="3">{{ old('catatan') }}</textarea>
    </div>

    <div style="display: flex; gap: 1rem;">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection

