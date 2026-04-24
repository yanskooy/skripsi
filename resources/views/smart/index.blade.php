@extends('layouts.app')

@section('title', 'Proses SMART')

@section('content')
<div class="page-header">
    <h1 class="page-title">Proses Perhitungan SMART</h1>
    <p class="page-subtitle">Lakukan perhitungan nilai akhir menggunakan metode SMART</p>
</div>

<div style="background: #fef3c7; border: 1px solid #fbbf24; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem;">
    <h3 style="color: #92400e; margin-bottom: 0.5rem;">📌 Informasi Proses SMART</h3>
    <ul style="color: #78350f; margin-left: 1.5rem; margin-bottom: 1rem;">
        <li>Sistem akan menghitung nilai akhir untuk semua pegawai aktif</li>
        <li>Perhitungan menggunakan normalisasi bobot dan nilai</li>
        <li>Hasil akan diurutkan berdasarkan ranking</li>
        <li>Top 30% akan mendapatkan status "Layak Bonus"</li>
    </ul>
    
    <div style="background: white; padding: 1rem; border-radius: 5px; margin-top: 1rem;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div>
                <div style="color: #6b7280; font-size: 0.875rem;">Pegawai Aktif</div>
                <div style="font-size: 1.25rem; font-weight: bold; color: #667eea;">{{ $totalPegawaiAktif }} orang</div>
            </div>
            <div>
                <div style="color: #6b7280; font-size: 0.875rem;">Kriteria Aktif</div>
                <div style="font-size: 1.25rem; font-weight: bold; color: #667eea;">{{ $totalKriteriaAktif }} kriteria</div>
            </div>
        </div>
        
        @if($totalPegawaiAktif > 0)
        <details style="margin-top: 1rem;">
            <summary style="cursor: pointer; color: #374151; font-weight: 500;">Lihat Daftar Pegawai yang Akan Diproses ({{ $totalPegawaiAktif }})</summary>
            <div style="margin-top: 0.5rem; max-height: 200px; overflow-y: auto;">
                <ul style="list-style: none; padding: 0;">
                    @foreach($pegawaiAktifList as $pegawai)
                    <li style="padding: 0.5rem; border-bottom: 1px solid #e5e7eb;">
                        <strong>{{ $pegawai->nama }}</strong> ({{ $pegawai->kode_pegawai }})
                    </li>
                    @endforeach
                </ul>
            </div>
        </details>
        @endif
    </div>
</div>

<form method="POST" action="{{ route('smart.process') }}" onsubmit="return confirm('Yakin ingin memproses perhitungan SMART untuk periode ini?');">
    @csrf
    
    <div class="form-group">
        <label for="periode">Periode Perhitungan *</label>
        <input type="month" id="periode" name="periode" value="{{ date('Y-m') }}" required>
        <small style="color: #6b7280;">Pilih periode yang akan dihitung</small>
    </div>

    <button type="submit" class="btn btn-primary" style="font-size: 1.1rem; padding: 1rem 2rem;">
        🧮 Proses Perhitungan SMART
    </button>
</form>

@if($periodeTerakhir)
<div style="margin-top: 3rem;">
    <h2 style="margin-bottom: 1rem; color: #374151;">Riwayat Perhitungan</h2>
    
    @if($statistik)
    <div style="background: #f9fafb; padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem;">
        <h3 style="margin-bottom: 1rem;">Periode: {{ $periodeTerakhir }}</h3>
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
        <div style="margin-top: 1rem;">
            <a href="{{ route('smart.periode', $periodeTerakhir) }}" class="btn btn-secondary">Lihat Detail</a>
        </div>
    </div>
    @endif
</div>
@endif
@endsection

