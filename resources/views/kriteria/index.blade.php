@extends('layouts.app')

@section('title', 'Data Kriteria')

@section('content')
<div class="page-header">
    <h1 class="page-title">Data Kriteria</h1>
    <p class="page-subtitle">Kelola kriteria penilaian SMART</p>
</div>

@if($totalBobot != 1)
<div class="alert alert-info">
    <strong>Perhatian:</strong> Total bobot saat ini adalah <strong>{{ number_format($totalBobot, 4) }}</strong>. 
    Idealnya total bobot harus sama dengan 1.0 untuk hasil perhitungan yang optimal.
</div>
@endif

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <a href="{{ route('kriteria.create') }}" class="btn btn-primary">+ Tambah Kriteria</a>
</div>

@if($kriteriaList->count() > 0)
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Kriteria</th>
                <th>Bobot</th>
                <th>Sifat</th>
                <th>Skala</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kriteriaList as $kriteria)
            <tr>
                <td>{{ $kriteria->kode_kriteria }}</td>
                <td><strong>{{ $kriteria->nama_kriteria }}</strong></td>
                <td>{{ number_format($kriteria->bobot, 4) }}</td>
                <td>
                    @if($kriteria->sifat === 'benefit')
                        <span class="badge badge-success">Benefit</span>
                    @else
                        <span class="badge badge-danger">Cost</span>
                    @endif
                </td>
                <td>{{ $kriteria->skala_min }} - {{ $kriteria->skala_max }}</td>
                <td>
                    @if($kriteria->is_active)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Nonaktif</span>
                    @endif
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('kriteria.edit', $kriteria->id_kriteria) }}" class="btn btn-secondary btn-sm">Edit</a>
                        <form action="{{ route('kriteria.destroy', $kriteria->id_kriteria) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus?');">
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
@else
<div class="empty-state">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
    </svg>
    <p>Belum ada data kriteria. <a href="{{ route('kriteria.create') }}">Tambah kriteria pertama</a></p>
</div>
@endif
@endsection

