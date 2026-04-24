@extends('layouts.app')

@section('title', 'Edit Pegawai')

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit Pegawai</h1>
    <p class="page-subtitle">Edit data pegawai: {{ $pegawai->nama }}</p>
</div>

<form method="POST" action="{{ route('pegawai.update', $pegawai->id_pegawai) }}">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label for="kode_pegawai">Kode Pegawai *</label>
        <input type="text" id="kode_pegawai" name="kode_pegawai" value="{{ old('kode_pegawai', $pegawai->kode_pegawai) }}" required>
    </div>

    <div class="form-group">
        <label for="nama">Nama Lengkap *</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama', $pegawai->nama) }}" required>
    </div>

    <div class="form-group">
        <label for="jabatan">Jabatan *</label>
        <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}" required>
    </div>

    <div class="form-group">
        <label for="divisi">Divisi *</label>
        <input type="text" id="divisi" name="divisi" value="{{ old('divisi', $pegawai->divisi) }}" required>
    </div>

    <div class="form-group">
        <label for="tanggal_masuk">Tanggal Masuk</label>
        <input type="date" id="tanggal_masuk" name="tanggal_masuk" value="{{ old('tanggal_masuk', $pegawai->tanggal_masuk ? $pegawai->tanggal_masuk->format('Y-m-d') : '') }}">
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $pegawai->email) }}">
    </div>

    <div class="form-group">
        <label for="no_hp">No. HP</label>
        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $pegawai->no_hp) }}">
    </div>

    <div class="form-group">
        <label for="status_kepegawaian">Status *</label>
        <select id="status_kepegawaian" name="status_kepegawaian" required>
            <option value="aktif" {{ old('status_kepegawaian', $pegawai->status_kepegawaian) === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="nonaktif" {{ old('status_kepegawaian', $pegawai->status_kepegawaian) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
    </div>

    <div class="form-group">
        <label for="catatan">Catatan</label>
        <textarea id="catatan" name="catatan" rows="3">{{ old('catatan', $pegawai->catatan) }}</textarea>
    </div>

    <div style="display: flex; gap: 1rem;">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
@endsection

