@extends('layouts.app')

@section('title', 'Hasil Penilaian')

@section('content')
<div class="page-header">
    <h1 class="page-title">Hasil Penilaian</h1>
    <p class="page-subtitle">Lihat semua hasil perhitungan SMART</p>
</div>

<div style="margin-bottom: 1.5rem;">
    <form method="GET" action="{{ route('hasil.index') }}" style="display: flex; gap: 1rem; align-items: center;">
        <label>Periode:</label>
        <select name="periode" onchange="this.form.submit()">
            @foreach($periodeList as $p)
            <option value="{{ $p->periode }}" {{ $periode == $p->periode ? 'selected' : '' }}>
                {{ $p->periode }}
            </option>
            @endforeach
        </select>
    </form>
</div>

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

<div class="pagination">
    {{ $hasilList->links() }}
</div>
@else
<div class="empty-state">
    <p>Belum ada hasil perhitungan untuk periode {{ $periode }}.</p>
</div>
@endif
@endsection

