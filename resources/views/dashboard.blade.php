@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard</h1>
    <p class="page-subtitle">Selamat datang, {{ auth()->user()->name }}! Berikut ringkasan sistem.</p>
</div>

<div class="card-grid">
    <div class="card">
        <div class="card-title">Total Pegawai</div>
        <div class="card-value">{{ $totalPegawai }}</div>
    </div>
    <div class="card">
        <div class="card-title">Total Kriteria</div>
        <div class="card-value">{{ $totalKriteria }}</div>
    </div>
    <div class="card">
        <div class="card-title">Penilaian Bulan Ini</div>
        <div class="card-value">{{ $totalPenilaian }}</div>
    </div>
    <div class="card">
        <div class="card-title">Hasil Perhitungan</div>
        <div class="card-value">{{ $totalHasil }}</div>
    </div>
</div>

@if($periodeTerakhir)
<div style="background: #f9fafb; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem;">
    <h2 style="margin-bottom: 1rem; color: #374151;">Statistik Periode {{ $periodeTerakhir }}</h2>
    @if($statistik)
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <div>
            <div style="color: #6b7280; font-size: 0.875rem;">Layak Bonus</div>
            <div style="font-size: 1.5rem; font-weight: bold; color: #10b981;">{{ $statistik['layak_bonus'] }}</div>
        </div>
        <div>
            <div style="color: #6b7280; font-size: 0.875rem;">Tidak Layak</div>
            <div style="font-size: 1.5rem; font-weight: bold; color: #ef4444;">{{ $statistik['tidak_layak_bonus'] }}</div>
        </div>
        <div>
            <div style="color: #6b7280; font-size: 0.875rem;">Nilai Tertinggi</div>
            <div style="font-size: 1.5rem; font-weight: bold; color: #667eea;">{{ number_format($statistik['nilai_tertinggi'], 4) }}</div>
        </div>
        <div>
            <div style="color: #6b7280; font-size: 0.875rem;">Rata-rata</div>
            <div style="font-size: 1.5rem; font-weight: bold; color: #667eea;">{{ number_format($statistik['nilai_rata_rata'], 4) }}</div>
        </div>
    </div>
    @endif
</div>
@endif

@if($topRanking && $topRanking->count() > 0)
<div>
    <h2 style="margin-bottom: 1rem; color: #374151;">Top 5 Ranking Terakhir</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Ranking</th>
                    <th>Nama Pegawai</th>
                    <th>Nilai Akhir</th>
                    <th>Status Bonus</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topRanking as $hasil)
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
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@if(auth()->user()->role === 'admin')
<div style="margin-top: 2rem; text-align: center;">
    <a href="{{ route('smart.index') }}" class="btn btn-primary">Proses Perhitungan SMART</a>
</div>
@endif
@endsection

