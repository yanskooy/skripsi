@extends('layouts.app')

@section('title', 'Detail Periode')

@section('content')
<div class="page-header">
    <h1 class="page-title">Detail Periode {{ $periode }}</h1>
    <p class="page-subtitle">Hasil perhitungan SMART untuk periode ini</p>
</div>

@if($statistik)
<div style="background: #f9fafb; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem;">
    <h3 style="margin-bottom: 1rem; color: #374151;">Statistik</h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <div>
            <div style="color: #6b7280; font-size: 0.875rem;">Total Pegawai</div>
            <div style="font-size: 1.5rem; font-weight: bold;">{{ $statistik['total_pegawai'] }}</div>
        </div>
        <div>
            <div style="color: #6b7280; font-size: 0.875rem;">Layak Bonus</div>
            <div style="font-size: 1.5rem; font-weight: bold; color: #10b981;">{{ $statistik['layak_bonus'] }}</div>
        </div>
        <div>
            <div style="color: #6b7280; font-size: 0.875rem;">Tidak Layak</div>
            <div style="font-size: 1.5rem; font-weight: bold; color: #ef4444;">{{ $statistik['tidak_layak_bonus'] }}</div>
        </div>
        <div>
            <div style="color: #6b7280; font-size: 0.875rem;">Nilai Rata-rata</div>
            <div style="font-size: 1.5rem; font-weight: bold; color: #667eea;">{{ number_format($statistik['nilai_rata_rata'], 4) }}</div>
        </div>
    </div>
</div>
@endif

@if($hasilList->count() > 0)
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Ranking</th>
                <th>Nama Pegawai</th>
                <th>Nilai Akhir</th>
                <th>Status Bonus</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hasilList as $hasil)
            <tr>
                <td><strong>#{{ $hasil->ranking }}</strong></td>
                <td>{{ $hasil->pegawai->nama }}</td>
                <td>{{ number_format($hasil->nilai_akhir, 4) }}</td>
                <td>
                    @if($hasil->status_bonus === 'layak')
                        <span class="badge badge-success">Layak</span>
                    @else
                        <span class="badge badge-danger">Tidak Layak</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('hasil.show', $hasil->id_hasil) }}" class="btn btn-secondary btn-sm">Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<div style="margin-top: 2rem;">
    <a href="{{ route('smart.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection

