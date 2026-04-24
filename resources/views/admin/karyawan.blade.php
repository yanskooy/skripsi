@extends('layouts.app')

@section('title', 'Data Karyawan')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-people"></i> Data Karyawan Aktif</h2>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <label>Filter Jabatan</label>
                        <select class="form-control" id="filterJabatan" onchange="loadKaryawan()">
                            <option value="">Semua Jabatan</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Cari Nama</label>
                        <input type="text" class="form-control" id="filterNama" placeholder="Cari nama karyawan..." onkeyup="loadKaryawan()">
                    </div>
                    <div class="col-md-4">
                        <label>&nbsp;</label>
                        <button class="btn btn-primary w-100" onclick="loadKaryawan()">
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
                <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i> Daftar Karyawan Aktif</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>Username</th>
                                <th>Gaji Harian</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="karyawanTableBody">
                            <tr>
                                <td colspan="6" class="text-center">Memuat data...</td>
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
let allKaryawan = [];

$(document).ready(function() {
    loadKaryawan();
});

function loadKaryawan() {
    const token = localStorage.getItem('token');
    if (!token) {
        $('#karyawanTableBody').html('<tr><td colspan="6" class="text-center text-danger">Token tidak ditemukan</td></tr>');
        return;
    }
    
    $.ajax({
        url: '/api/admin/karyawan',
        method: 'GET',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        success: function(response) {
            console.log('Karyawan response:', response);
            const tbody = $('#karyawanTableBody');
            tbody.empty();
            
            if (!response.success || !response.data) {
                tbody.html('<tr><td colspan="6" class="text-center text-danger">Gagal memuat data</td></tr>');
                return;
            }
            
            allKaryawan = response.data;
            
            // Populate jabatan filter
            const jabatanSet = new Set();
            allKaryawan.forEach(function(karyawan) {
                if (karyawan.jabatan) {
                    jabatanSet.add(karyawan.jabatan);
                }
            });
            
            const jabatanSelect = $('#filterJabatan');
            const currentJabatan = jabatanSelect.val();
            jabatanSelect.empty();
            jabatanSelect.append('<option value="">Semua Jabatan</option>');
            jabatanSet.forEach(function(jabatan) {
                jabatanSelect.append('<option value="' + jabatan + '">' + jabatan + '</option>');
            });
            jabatanSelect.val(currentJabatan);
            
            // Filter data
            const filterJabatan = $('#filterJabatan').val();
            const filterNama = $('#filterNama').val().toLowerCase();
            
            let filteredKaryawan = allKaryawan.filter(function(karyawan) {
                const matchJabatan = !filterJabatan || karyawan.jabatan === filterJabatan;
                const matchNama = !filterNama || karyawan.nama.toLowerCase().includes(filterNama);
                return matchJabatan && matchNama;
            });
            
            if (filteredKaryawan.length === 0) {
                tbody.html('<tr><td colspan="6" class="text-center">Tidak ada data karyawan</td></tr>');
                return;
            }
            
            filteredKaryawan.forEach(function(karyawan, index) {
                const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td><strong>${karyawan.nama}</strong></td>
                        <td><span class="badge bg-secondary">${karyawan.jabatan}</span></td>
                        <td>${karyawan.username}</td>
                        <td>Rp 150.000</td>
                        <td><span class="badge bg-success">Aktif</span></td>
                    </tr>
                `;
                tbody.append(row);
            });
        },
        error: function(xhr, status, error) {
            console.error('Error loading karyawan:', xhr);
            let errorMsg = 'Gagal memuat data';
            if (xhr.status === 401 || xhr.status === 403) {
                errorMsg = 'Session expired. Silakan login kembali.';
                localStorage.removeItem('token');
                localStorage.removeItem('user');
                window.location.href = '/login';
            }
            $('#karyawanTableBody').html('<tr><td colspan="6" class="text-center text-danger">' + errorMsg + '</td></tr>');
        }
    });
}

function formatRupiah(angka) {
    return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
</script>
@endpush

