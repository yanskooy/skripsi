@extends('layouts.app')

@section('title', 'Data Pegawai')

@section('content')
<div class="page-header">
    <h1 class="page-title">Data Pegawai</h1>
    <p class="page-subtitle">Kelola data pegawai yang akan dinilai</p>
</div>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <a href="{{ route('pegawai.create') }}" class="btn btn-primary">+ Tambah Pegawai</a>
</div>

@if($pegawaiList->count() > 0)
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Divisi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pegawaiList as $pegawai)
            <tr>
                <td>{{ $pegawai->kode_pegawai }}</td>
                <td><strong>{{ $pegawai->nama }}</strong></td>
                <td>{{ $pegawai->jabatan ?? '-' }}</td>
                <td>{{ $pegawai->divisi ?? '-' }}</td>
                <td>
                    @if($pegawai->status_kepegawaian === 'aktif')
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Nonaktif</span>
                    @endif
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('pegawai.edit', $pegawai->id_pegawai) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form action="{{ route('pegawai.destroy', $pegawai->id_pegawai) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="pagination">
    {{ $pegawaiList->links() }}
</div>
@else
<div class="empty-state">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
    </svg>
    <p>Belum ada data pegawai. <a href="{{ route('pegawai.create') }}">Tambah pegawai pertama</a></p>
</div>
@endif
@endsection

