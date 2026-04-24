@extends('layouts.app')

@section('title', 'Ranking & Hasil')

@section('content')
<div class="page-header">
    <h1 class="page-title">Ranking & Hasil Perhitungan</h1>
    <p class="page-subtitle">Lihat hasil perhitungan SMART dan ranking pegawai</p>
</div>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <form method="GET" action="{{ route('hasil.ranking') }}" style="display: flex; gap: 1rem; align-items: center;">
        <label>Periode:</label>
        <select name="periode" onchange="this.form.submit()">
            @foreach($periodeList as $p)
            <option value="{{ $p->periode }}" {{ $periode == $p->periode ? 'selected' : '' }}>
                {{ $p->periode }}
            </option>
            @endforeach
        </select>
    </form>
    
    @if(auth()->user()->role !== 'karyawan')
    <div style="display: flex; gap: 0.5rem;">
        <a href="{{ route('hasil.export.pdf', ['periode' => $periode]) }}" class="btn btn-secondary btn-sm">📄 Export PDF</a>
        <a href="{{ route('hasil.export.excel', ['periode' => $periode]) }}" class="btn btn-secondary btn-sm">📊 Export Excel</a>
    </div>
    @endif
</div>

@if($statistik)
<div style="background: #f9fafb; padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem;">
    <h3 style="margin-bottom: 1rem; color: #374151;">Statistik Periode {{ $periode }}</h3>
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
            <div style="color: #6b7280; font-size: 0.875rem;">Nilai Tertinggi</div>
            <div style="font-size: 1.5rem; font-weight: bold; color: #667eea;">{{ number_format($statistik['nilai_tertinggi'], 4) }}</div>
        </div>
        <div>
            <div style="color: #6b7280; font-size: 0.875rem;">Nilai Terendah</div>
            <div style="font-size: 1.5rem; font-weight: bold; color: #667eea;">{{ number_format($statistik['nilai_terendah'], 4) }}</div>
        </div>
        <div>
            <div style="color: #6b7280; font-size: 0.875rem;">Rata-rata</div>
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
                <th>Jabatan</th>
                <th>Divisi</th>
                <th>Nilai Akhir</th>
                <th>Status Bonus</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hasilList as $hasil)
            <tr>
                <td>
                    @if($hasil->ranking <= 3)
                        <span style="font-size: 1.5rem;">🏆</span>
                    @endif
                    <strong>#{{ $hasil->ranking }}</strong>
                </td>
                <td><strong>{{ $hasil->pegawai->nama }}</strong></td>
                <td>{{ $hasil->pegawai->jabatan ?? '-' }}</td>
                <td>{{ $hasil->pegawai->divisi ?? '-' }}</td>
                <td><strong>{{ number_format($hasil->nilai_akhir, 4) }}</strong></td>
                <td>
                    @if($hasil->status_bonus === 'layak')
                        <span class="badge badge-success">✅ Layak</span>
                    @else
                        <span class="badge badge-danger">❌ Tidak Layak</span>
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
@else
<div class="empty-state">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
    </svg>
    <p>Belum ada hasil perhitungan untuk periode {{ $periode }}. Silakan lakukan proses SMART terlebih dahulu.</p>
</div>
@endif
@endsection

