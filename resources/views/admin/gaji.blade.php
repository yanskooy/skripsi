@extends('layouts.app')

@section('title', 'Data Gaji')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-wallet2"></i> Data Gaji</h2>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label>Filter Bulan</label>
                        <input type="month" class="form-control" id="filterBulan" value="" onchange="loadGaji()">
                    </div>
                    <div class="col-md-4">
                        <label>Karyawan</label>
                        <select class="form-control" id="filterKaryawan" onchange="loadGaji()">
                            <option value="">Semua Karyawan</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>&nbsp;</label>
                        <button class="btn btn-primary w-100" onclick="loadGaji()">
                            <i class="bi bi-search"></i> Cari
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i> Daftar Gaji</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Karyawan</th>
                                <th>Jabatan</th>
                                <th>Bulan</th>
                                <th>Hari Hadir</th>
                                <th>Gaji Harian</th>
                                <th>Total Gaji Harian</th>
                                <th>Insentif</th>
                                <th>Bonus</th>
                                <th>Total Gaji</th>
                            </tr>
                        </thead>
                        <tbody id="gajiTableBody">
                            <tr>
                                <td colspan="10" class="text-center">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let allGaji = [];

$(document).ready(function() {
    // Set default bulan ke bulan ini
    const now = new Date();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const year = now.getFullYear();
    $('#filterBulan').val(`${year}-${month}`);
    
    loadKaryawan();
    loadGaji();
});

function loadKaryawan() {
    const token = localStorage.getItem('token');
    if (!token) return;
    
    $.ajax({
        url: '/api/admin/karyawan',
        method: 'GET',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        success: function(response) {
            if (response.success && response.data) {
                const select = $('#filterKaryawan');
                response.data.forEach(function(karyawan) {
                    select.append('<option value="' + karyawan.id_karyawan + '">' + karyawan.nama + '</option>');
                });
            }
        }
    });
}

function loadGaji() {
    const token = localStorage.getItem('token');
    if (!token) {
        $('#gajiTableBody').html('<tr><td colspan="10" class="text-center text-danger">Token tidak ditemukan</td></tr>');
        return;
    }
    
    let url = '/api/admin/gaji';
    
    const bulan = $('#filterBulan').val();
    const karyawan = $('#filterKaryawan').val();
    
    if (bulan) {
        const [tahun, bulanVal] = bulan.split('-');
        url += '?bulan=' + bulanVal + '&tahun=' + tahun;
    }
    
    if (karyawan) {
        url += (bulan ? '&' : '?') + 'id_karyawan=' + karyawan;
    }
    
    console.log('Loading gaji:', url);
    
    $.ajax({
        url: url,
        method: 'GET',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        success: function(response) {
            console.log('Gaji response:', response);
            const tbody = $('#gajiTableBody');
            tbody.empty();
            
            if (!response.success || !response.data || !response.data.gaji) {
                tbody.html('<tr><td colspan="10" class="text-center text-danger">Gagal memuat data</td></tr>');
                return;
            }
            
            const gajiList = response.data.gaji;
            
            if (gajiList.length === 0) {
                tbody.html('<tr><td colspan="10" class="text-center">Tidak ada data gaji</td></tr>');
                return;
            }
            
            gajiList.forEach(function(gaji, index) {
                const bulanDate = new Date(gaji.bulan);
                const bulanNama = bulanDate.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
                
                const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td><strong>${gaji.karyawan ? gaji.karyawan.nama : '-'}</strong></td>
                        <td>${gaji.karyawan ? gaji.karyawan.jabatan : '-'}</td>
                        <td>${bulanNama}</td>
                        <td>${gaji.jumlah_hari_hadir || 0} / ${gaji.jumlah_hari_kerja || 0}</td>
                        <td>${formatRupiah(gaji.gaji_harian || 150000)}</td>
                        <td>${formatRupiah(gaji.total_gaji_harian || 0)}</td>
                        <td>${formatRupiah(gaji.insentif || 0)}</td>
                        <td>${formatRupiah(gaji.bonus || 0)}</td>
                        <td><strong>${formatRupiah(gaji.total_gaji || 0)}</strong></td>
                    </tr>
                `;
                tbody.append(row);
            });
        },
        error: function(xhr, status, error) {
            console.error('Error loading gaji:', xhr);
            let errorMsg = 'Gagal memuat data';
            if (xhr.status === 401 || xhr.status === 403) {
                errorMsg = 'Session expired. Silakan login kembali.';
                localStorage.removeItem('token');
                localStorage.removeItem('user');
                window.location.href = '/login';
            }
            $('#gajiTableBody').html('<tr><td colspan="10" class="text-center text-danger">' + errorMsg + '</td></tr>');
        }
    });
}

function formatRupiah(angka) {
    if (!angka || angka === 0) {
        return 'Rp 0';
    }
    const num = typeof angka === 'string' ? parseFloat(angka) : angka;
    if (isNaN(num)) {
        return 'Rp 0';
    }
    return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
</script>
@endpush

