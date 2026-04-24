<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Penilaian - {{ $periode }}</title>
</head>
<body>
    <h1>Laporan Hasil Penilaian SMART</h1>
    <h2>Periode: {{ $periode }}</h2>
    
    <table border="1">
        <thead>
            <tr>
                <th>Ranking</th>
                <th>Nama Pegawai</th>
                <th>Jabatan</th>
                <th>Nilai Akhir</th>
                <th>Status Bonus</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hasilList as $hasil)
            <tr>
                <td>{{ $hasil->ranking }}</td>
                <td>{{ $hasil->pegawai->nama }}</td>
                <td>{{ $hasil->pegawai->jabatan ?? '-' }}</td>
                <td>{{ number_format($hasil->nilai_akhir, 4) }}</td>
                <td>{{ $hasil->status_bonus === 'layak' ? 'Layak' : 'Tidak Layak' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

