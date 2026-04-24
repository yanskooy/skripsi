@extends('layouts.app')

@section('title', 'Detail Hasil Penilaian')

@section('content')
<div class="page-header">
    <h1 class="page-title">Detail Hasil Penilaian</h1>
    <p class="page-subtitle">{{ $hasil->pegawai->nama }} - Periode {{ $hasil->periode }}</p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
    <div class="card">
        <div class="card-title">Ranking</div>
        <div class="card-value">#{{ $hasil->ranking }}</div>
    </div>
    <div class="card">
        <div class="card-title">Nilai Akhir</div>
        <div class="card-value">{{ number_format($hasil->nilai_akhir, 4) }}</div>
    </div>
    <div class="card">
        <div class="card-title">Status Bonus</div>
        <div class="card-value">
            @if($hasil->status_bonus === 'layak')
                <span class="badge badge-success">✅ Layak</span>
            @else
                <span class="badge badge-danger">❌ Tidak Layak</span>
            @endif
        </div>
    </div>
</div>

<h2 style="margin-bottom: 1rem; color: #374151;">Detail Perhitungan per Kriteria</h2>
@if($detailPerhitungan)
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Kriteria</th>
                <th>Bobot</th>
                <th>Bobot Normalized</th>
                <th>Nilai</th>
                <th>Nilai Normalized</th>
                <th>Kontribusi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detailPerhitungan as $detail)
            <tr>
                <td><strong>{{ $detail['kriteria'] }}</strong></td>
                <td>{{ number_format($detail['bobot'], 4) }}</td>
                <td>{{ number_format($detail['bobot_normalized'] ?? $detail['bobot_normalisasi'] ?? 0, 4) }}</td>
                <td>{{ number_format($detail['nilai'], 2) }}</td>
                <td>{{ number_format($detail['nilai_normalized'] ?? $detail['nilai_normalisasi'] ?? 0, 4) }}</td>
                <td><strong>{{ number_format($detail['kontribusi'], 4) }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<div style="margin-top: 2rem;">
    <a href="{{ route('hasil.ranking', ['periode' => $hasil->periode]) }}" class="btn btn-secondary">Kembali ke Ranking</a>
</div>
@endsection

