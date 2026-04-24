@extends('layouts.app')

@section('title', 'Data Absensi')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-clock-history"></i> Data Absensi</h2>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <label>Filter Tanggal</label>
                        <input type="date" class="form-control" id="filterTanggal" onchange="loadAbsensi()">
                    </div>
                    <div class="col-md-3">
                        <label>Filter Bulan</label>
                        <input type="month" class="form-control" id="filterBulan" onchange="loadAbsensi()">
                    </div>
                    <div class="col-md-3">
                        <label>Status Validasi</label>
                        <select class="form-control" id="filterStatus" onchange="loadAbsensi()">
                            <option value="">Semua</option>
                            <option value="valid">Valid</option>
                            <option value="invalid">Invalid</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <button class="btn btn-primary w-100" onclick="loadAbsensi()">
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
                <h5><i class="bi bi-list-ul"></i> Daftar Absensi</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Karyawan</th>
                                <th>Jabatan</th>
                                <th>Jam Masuk</th>
                                <th>Foto</th>
                                <th>Jarak (m)</th>
                                <th>Status</th>
                                <th>Validasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="absensiTableBody">
                            <tr>
                                <td colspan="9" class="text-center">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center" id="pagination">
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk melihat foto -->
<div class="modal fade" id="fotoModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Foto Selfie</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="fotoModalImg" src="" alt="Foto Selfie" class="img-fluid">
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk validasi absensi -->
<div class="modal fade" id="validasiModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="validasiModalTitle">Validasi Absensi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="validasiModalMessage"></p>
                <div class="mb-3">
                    <label for="catatanValidasi" class="form-label">Catatan (Opsional)</label>
                    <textarea class="form-control" id="catatanValidasi" rows="3" placeholder="Masukkan catatan jika diperlukan..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="btnConfirmValidasi" onclick="confirmValidasi()">Konfirmasi</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentPage = 1;

$(document).ready(function() {
    loadAbsensi();
});

function loadAbsensi(page = 1) {
    currentPage = page;
    const token = localStorage.getItem('token');
    if (!token) {
        $('#absensiTableBody').html('<tr><td colspan="8" class="text-center text-danger">Token tidak ditemukan</td></tr>');
        return;
    }
    
    let url = '/api/admin/absensi?per_page=10&page=' + page;
    
    const tanggal = $('#filterTanggal').val();
    const bulan = $('#filterBulan').val();
    const status = $('#filterStatus').val();
    
    if (tanggal) {
        url += '&tanggal=' + tanggal;
    }
    
    if (bulan) {
        const [tahun, bulanVal] = bulan.split('-');
        url += '&bulan=' + bulanVal + '&tahun=' + tahun;
    }
    
    if (status) {
        // Status filter akan di-handle di frontend karena API belum support
    }
    
    console.log('Loading absensi:', url);
    
    $.ajax({
        url: url,
        method: 'GET',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        success: function(response) {
            console.log('Absensi response:', response);
            const tbody = $('#absensiTableBody');
            tbody.empty();
            
            if (!response.success) {
                const errorMsg = response.message || 'Gagal memuat data';
                tbody.html('<tr><td colspan="9" class="text-center text-danger">' + errorMsg + '</td></tr>');
                $('#pagination').empty();
                return;
            }
            
            if (!response.data || !response.data.absensi) {
                tbody.html('<tr><td colspan="9" class="text-center text-danger">Format data tidak valid</td></tr>');
                $('#pagination').empty();
                return;
            }
            
            const absensiList = response.data.absensi;
            
            // Filter by status if selected
            let filteredAbsensi = absensiList;
            if (status) {
                filteredAbsensi = absensiList.filter(a => a.status_validasi === status);
            }
            
            if (filteredAbsensi.length === 0) {
                tbody.html('<tr><td colspan="9" class="text-center">Tidak ada data absensi</td></tr>');
                $('#pagination').empty();
                return;
            }
            
            filteredAbsensi.forEach(function(absen) {
                const statusBadge = absen.status_kehadiran === 'hadir' 
                    ? '<span class="badge bg-success">Hadir</span>'
                    : '<span class="badge bg-warning">Terlambat</span>';
                
                let validasiBadge = '';
                if (absen.status_validasi === 'valid') {
                    validasiBadge = '<span class="badge bg-success">Valid</span>';
                } else if (absen.status_validasi === 'invalid') {
                    validasiBadge = '<span class="badge bg-danger">Invalid</span>';
                } else {
                    validasiBadge = '<span class="badge bg-warning">Pending</span>';
                }
                
                const jarak = absen.jarak_dari_kantor ? absen.jarak_dari_kantor.toFixed(0) + ' m' : '-';
                const fotoBtn = absen.foto_selfie 
                    ? '<button class="btn btn-sm btn-primary" onclick="lihatFoto(\'' + absen.foto_selfie + '\')"><i class="bi bi-image"></i> Lihat</button>'
                    : '-';
                
                // Tombol aksi validasi
                let aksiBtn = '';
                // Escape karakter untuk menghindari error JavaScript
                const namaKaryawan = (absen.karyawan && absen.karyawan.nama) ? absen.karyawan.nama.replace(/'/g, "\\'") : 'Tidak Ditemukan';
                const tanggalAbsen = absen.tanggal || '-';
                
                if (absen.status_validasi !== 'valid') {
                    aksiBtn = `
                        <button class="btn btn-sm btn-success me-1" onclick="showValidasiModal(${absen.id_absensi}, 'valid', '${namaKaryawan}', '${tanggalAbsen}')" title="Setujui Absensi">
                            <i class="bi bi-check-circle"></i> Setujui
                        </button>
                    `;
                }
                if (absen.status_validasi !== 'invalid') {
                    aksiBtn += `
                        <button class="btn btn-sm btn-danger" onclick="showValidasiModal(${absen.id_absensi}, 'invalid', '${namaKaryawan}', '${tanggalAbsen}')" title="Tolak Absensi">
                            <i class="bi bi-x-circle"></i> Tolak
                        </button>
                    `;
                }
                if (!aksiBtn) {
                    aksiBtn = '<span class="text-muted">-</span>';
                }
                
                // Pastikan data karyawan ada
                const nama = (absen.karyawan && absen.karyawan.nama) ? absen.karyawan.nama : 'Tidak Ditemukan';
                const jabatan = (absen.karyawan && absen.karyawan.jabatan) ? absen.karyawan.jabatan : '-';
                
                const row = `
                    <tr>
                        <td>${absen.tanggal || '-'}</td>
                        <td>${nama}</td>
                        <td>${jabatan}</td>
                        <td>${absen.jam_masuk || '-'}</td>
                        <td>${fotoBtn}</td>
                        <td>${jarak}</td>
                        <td>${statusBadge}</td>
                        <td>${validasiBadge}</td>
                        <td>${aksiBtn}</td>
                    </tr>
                `;
                tbody.append(row);
            });
            
            // Pagination
            const pagination = $('#pagination');
            pagination.empty();
            
            if (response.data.last_page > 1) {
                // Previous button
                if (response.data.current_page > 1) {
                    pagination.append('<li class="page-item"><a class="page-link" href="#" onclick="loadAbsensi(' + (response.data.current_page - 1) + ')">Previous</a></li>');
                }
                
                // Page numbers
                for (let i = 1; i <= response.data.last_page; i++) {
                    const active = i === response.data.current_page ? 'active' : '';
                    pagination.append('<li class="page-item ' + active + '"><a class="page-link" href="#" onclick="loadAbsensi(' + i + ')">' + i + '</a></li>');
                }
                
                // Next button
                if (response.data.current_page < response.data.last_page) {
                    pagination.append('<li class="page-item"><a class="page-link" href="#" onclick="loadAbsensi(' + (response.data.current_page + 1) + ')">Next</a></li>');
                }
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading absensi:', xhr);
            console.error('Status:', xhr.status);
            console.error('Response:', xhr.responseText);
            
            const tbody = $('#absensiTableBody');
            tbody.empty();
            
            let errorMessage = 'Gagal memuat data';
            
            if (xhr.status === 401 || xhr.status === 403) {
                errorMessage = 'Session expired. Silakan login kembali.';
                setTimeout(function() {
                    localStorage.removeItem('token');
                    localStorage.removeItem('user');
                    window.location.href = '/login';
                }, 2000);
            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            } else if (xhr.status === 500) {
                errorMessage = 'Terjadi kesalahan server. Silakan coba lagi.';
            } else if (xhr.status === 0) {
                errorMessage = 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.';
            }
            
            tbody.html('<tr><td colspan="9" class="text-center text-danger">' + errorMessage + '</td></tr>');
            $('#pagination').empty();
        }
    });
}

function lihatFoto(url) {
    $('#fotoModalImg').attr('src', url);
    $('#fotoModal').modal('show');
}

let currentAbsensiId = null;
let currentValidasiStatus = null;

function showValidasiModal(id, status, nama, tanggal) {
    currentAbsensiId = id;
    currentValidasiStatus = status;
    
    const title = status === 'valid' ? 'Setujui Absensi' : 'Tolak Absensi';
    const message = status === 'valid' 
        ? `Apakah Anda yakin ingin menyetujui absensi <strong>${nama}</strong> pada tanggal <strong>${tanggal}</strong>?<br><small class="text-muted">Absensi ini akan dihitung sebagai valid dan masuk ke perhitungan gaji.</small>`
        : `Apakah Anda yakin ingin menolak absensi <strong>${nama}</strong> pada tanggal <strong>${tanggal}</strong>?<br><small class="text-muted">Absensi ini tidak akan dihitung dalam perhitungan gaji.</small>`;
    
    $('#validasiModalTitle').text(title);
    $('#validasiModalMessage').html(message);
    $('#catatanValidasi').val('');
    $('#btnConfirmValidasi').removeClass('btn-success btn-danger').addClass(status === 'valid' ? 'btn-success' : 'btn-danger');
    $('#validasiModal').modal('show');
}

function confirmValidasi() {
    if (!currentAbsensiId || !currentValidasiStatus) {
        return;
    }
    
    const token = localStorage.getItem('token');
    if (!token) {
        alert('Token tidak ditemukan. Silakan login kembali.');
        return;
    }
    
    const catatan = $('#catatanValidasi').val();
    
    $.ajax({
        url: '/api/admin/absensi/' + currentAbsensiId + '/validate',
        method: 'PUT',
        headers: {
            'Authorization': 'Bearer ' + token,
            'Content-Type': 'application/json'
        },
        data: JSON.stringify({
            status_validasi: currentValidasiStatus,
            catatan: catatan
        }),
        success: function(response) {
            if (response.success) {
                $('#validasiModal').modal('hide');
                alert(response.message);
                loadAbsensi(currentPage); // Reload data
            } else {
                alert('Gagal memvalidasi absensi: ' + (response.message || 'Terjadi kesalahan'));
            }
        },
        error: function(xhr, status, error) {
            console.error('Error validating absensi:', xhr);
            const message = xhr.responseJSON && xhr.responseJSON.message 
                ? xhr.responseJSON.message 
                : 'Gagal memvalidasi absensi. Silakan coba lagi.';
            alert(message);
        }
    });
}
</script>
@endpush


