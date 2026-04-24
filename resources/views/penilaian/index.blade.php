@extends('layouts.app')

@section('title', 'Data Penilaian')

@section('content')
<div class="page-header">
    <h1 class="page-title">Data Penilaian</h1>
    <p class="page-subtitle">Kelola penilaian pegawai per periode</p>
</div>

@php
    $totalPegawaiAktif = $pegawaiList->count();
    $totalSudahDinilai = $penilaianList->count();
    $persentase = $totalPegawaiAktif > 0 ? round(($totalSudahDinilai / $totalPegawaiAktif) * 100, 1) : 0;
@endphp

<div style="background: #f9fafb; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem;">
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <div>
            <div style="color: #6b7280; font-size: 0.875rem;">Total Pegawai Aktif</div>
            <div style="font-size: 1.25rem; font-weight: bold; color: #374151;">{{ $totalPegawaiAktif }} orang</div>
        </div>
        <div>
            <div style="color: #6b7280; font-size: 0.875rem;">Sudah Dinilai</div>
            <div style="font-size: 1.25rem; font-weight: bold; color: #10b981;">{{ $totalSudahDinilai }} orang</div>
        </div>
        <div>
            <div style="color: #6b7280; font-size: 0.875rem;">Belum Dinilai</div>
            <div style="font-size: 1.25rem; font-weight: bold; color: #ef4444;">{{ $totalPegawaiAktif - $totalSudahDinilai }} orang</div>
        </div>
        <div>
            <div style="color: #6b7280; font-size: 0.875rem;">Progress</div>
            <div style="font-size: 1.25rem; font-weight: bold; color: #667eea;">{{ $persentase }}%</div>
        </div>
    </div>
</div>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <div>
        <form method="GET" action="{{ route('penilaian.index') }}" style="display: flex; gap: 1rem; align-items: center;">
            <label>Periode:</label>
            <input type="month" name="periode" value="{{ $periode }}" onchange="this.form.submit()">
        </form>
    </div>
    <a href="{{ route('penilaian.create') }}" class="btn btn-primary">+ Tambah Penilaian</a>
</div>

@if(isset($pegawaiBelumDinilai) && $pegawaiBelumDinilai->count() > 0)
<div style="background: #fef3c7; border: 1px solid #fbbf24; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem;">
    <strong style="color: #92400e;">⚠️ Pegawai Aktif yang Belum Dinilai ({{ $pegawaiBelumDinilai->count() }}):</strong>
    <div style="margin-top: 0.5rem; color: #78350f;">
        @foreach($pegawaiBelumDinilai as $pegawai)
        <a href="{{ route('penilaian.create') }}?pegawai={{ $pegawai->id_pegawai }}&periode={{ $periode }}" 
           style="display: inline-block; margin: 0.25rem 0.5rem 0.25rem 0; padding: 0.25rem 0.75rem; background: white; border-radius: 5px; text-decoration: none; color: #374151;">
            {{ $pegawai->nama }}
        </a>
        @endforeach
    </div>
</div>
@endif

@if($penilaianList->count() > 0)
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Pegawai</th>
                @foreach($kriteriaList as $kriteria)
                <th>{{ $kriteria->nama_kriteria }}</th>
                @endforeach
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penilaianList as $pegawaiId => $penilaianPegawai)
            @php
                $pegawai = $penilaianPegawai->first()->pegawai;
                $penilaianByKriteria = $penilaianPegawai->keyBy('kriteria_id');
            @endphp
            <tr>
                <td><strong>{{ $pegawai->nama }}</strong></td>
                @foreach($kriteriaList as $kriteria)
                <td>
                    @if(isset($penilaianByKriteria[$kriteria->id_kriteria]))
                        {{ $penilaianByKriteria[$kriteria->id_kriteria]->nilai }}
                    @else
                        <span style="color: #9ca3af;">-</span>
                    @endif
                </td>
                @endforeach
                <td>
                    <a href="{{ route('penilaian.create') }}?pegawai={{ $pegawaiId }}&periode={{ $periode }}" class="btn btn-secondary btn-sm">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
<div class="empty-state">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
    </svg>
    <p>Belum ada data penilaian untuk periode {{ $periode }}. <a href="{{ route('penilaian.create') }}">Tambah penilaian pertama</a></p>
</div>
@endif
@endsection

