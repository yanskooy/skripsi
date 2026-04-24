<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Penilaian - {{ $periode }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        h1 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Laporan Hasil Penilaian SMART</h1>
    <h2>Periode: {{ $periode }}</h2>
    
    <table>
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

