@extends('layouts.app')

@section('title', 'Data Penjualan')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-cart-check"></i> Data Penjualan</h2>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <label>Filter Bulan</label>
                        <input type="month" class="form-control" id="filterBulan" onchange="loadPenjualan()">
                    </div>
                    <div class="col-md-3">
                        <label>Status</label>
                        <select class="form-control" id="filterStatus" onchange="loadPenjualan()">
                            <option value="">Semua</option>
                            <option value="pending" selected>Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Karyawan</label>
                        <select class="form-control" id="filterKaryawan" onchange="loadPenjualan()">
                            <option value="">Semua Karyawan</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <button class="btn btn-primary w-100" onclick="loadPenjualan()">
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
                <h5><i class="bi bi-list-ul"></i> Daftar Penjualan</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Karyawan</th>
                                <th>Jabatan</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="penjualanTableBody">
                            <tr>
                                <td colspan="8" class="text-center">Memuat data...</td>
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

<!-- Modal Approve/Reject -->
<div class="modal fade" id="approveModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="approveModalTitle">Approve/Reject Penjualan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="approveForm">
                    <input type="hidden" id="penjualanId">
                    <div class="mb-3">
                        <label class="form-label">Aksi</label>
                        <select class="form-control" id="approveAction" required>
                            <option value="approve">Approve</option>
                            <option value="reject">Reject</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan (Opsional)</label>
                        <textarea class="form-control" id="approveCatatan" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="submitApprove()">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentPage = 1;

$(document).ready(function() {
    loadKaryawan();
    loadPenjualan();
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

function loadPenjualan(page = 1) {
    currentPage = page;
    const token = localStorage.getItem('token');
    if (!token) {
        $('#penjualanTableBody').html('<tr><td colspan="8" class="text-center text-danger">Token tidak ditemukan</td></tr>');
        return;
    }
    
    let url = '/api/admin/penjualan?per_page=10&page=' + page;
    
    const bulan = $('#filterBulan').val();
    const status = $('#filterStatus').val();
    const karyawan = $('#filterKaryawan').val();
    
    if (bulan) {
        const [tahun, bulanVal] = bulan.split('-');
        url += '&bulan=' + bulanVal + '&tahun=' + tahun;
    }
    
    if (status) {
        url += '&status=' + status;
    }
    
    if (karyawan) {
        url += '&id_karyawan=' + karyawan;
    }
    
    console.log('Loading penjualan:', url);
    
    $.ajax({
        url: url,
        method: 'GET',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        success: function(response) {
            console.log('Penjualan response:', response);
            const tbody = $('#penjualanTableBody');
            tbody.empty();
            
            if (!response.success || !response.data || !response.data.penjualan) {
                tbody.html('<tr><td colspan="8" class="text-center text-danger">Gagal memuat data</td></tr>');
                return;
            }
            
            const penjualanList = response.data.penjualan;
            
            if (penjualanList.length === 0) {
                tbody.html('<tr><td colspan="8" class="text-center">Tidak ada data penjualan</td></tr>');
                $('#pagination').empty();
                return;
            }
            
            penjualanList.forEach(function(penjualan) {
                let statusBadge = '';
                if (penjualan.status === 'pending') {
                    statusBadge = '<span class="badge bg-warning">Pending</span>';
                } else if (penjualan.status === 'approved') {
                    statusBadge = '<span class="badge bg-success">Approved</span>';
                } else {
                    statusBadge = '<span class="badge bg-danger">Rejected</span>';
                }
                
                let actionBtn = '';
                if (penjualan.status === 'pending') {
                    actionBtn = '<button class="btn btn-sm btn-success" onclick="openApproveModal(' + penjualan.id_penjualan + ', \'approve\')"><i class="bi bi-check-circle"></i> Approve</button> ' +
                               '<button class="btn btn-sm btn-danger" onclick="openApproveModal(' + penjualan.id_penjualan + ', \'reject\')"><i class="bi bi-x-circle"></i> Reject</button>';
                } else {
                    actionBtn = '<small class="text-muted">Sudah diproses</small>';
                }
                
                const row = `
                    <tr>
                        <td>${penjualan.tanggal}</td>
                        <td>${penjualan.karyawan ? penjualan.karyawan.nama : '-'}</td>
                        <td>${penjualan.karyawan ? penjualan.karyawan.jabatan : '-'}</td>
                        <td>${penjualan.produk}</td>
                        <td>${penjualan.jumlah}</td>
                        <td>${formatRupiah(penjualan.nominal)}</td>
                        <td>${statusBadge}</td>
                        <td>${actionBtn}</td>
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
                    pagination.append('<li class="page-item"><a class="page-link" href="#" onclick="loadPenjualan(' + (response.data.current_page - 1) + ')">Previous</a></li>');
                }
                
                // Page numbers
                for (let i = 1; i <= response.data.last_page; i++) {
                    const active = i === response.data.current_page ? 'active' : '';
                    pagination.append('<li class="page-item ' + active + '"><a class="page-link" href="#" onclick="loadPenjualan(' + i + ')">' + i + '</a></li>');
                }
                
                // Next button
                if (response.data.current_page < response.data.last_page) {
                    pagination.append('<li class="page-item"><a class="page-link" href="#" onclick="loadPenjualan(' + (response.data.current_page + 1) + ')">Next</a></li>');
                }
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading penjualan:', xhr);
            let errorMsg = 'Gagal memuat data';
            if (xhr.status === 401 || xhr.status === 403) {
                errorMsg = 'Session expired. Silakan login kembali.';
                localStorage.removeItem('token');
                localStorage.removeItem('user');
                window.location.href = '/login';
            }
            $('#penjualanTableBody').html('<tr><td colspan="8" class="text-center text-danger">' + errorMsg + '</td></tr>');
        }
    });
}

function openApproveModal(id, action) {
    $('#penjualanId').val(id);
    $('#approveAction').val(action);
    $('#approveCatatan').val('');
    $('#approveModalTitle').text(action === 'approve' ? 'Approve Penjualan' : 'Reject Penjualan');
    $('#approveModal').modal('show');
}

function submitApprove() {
    const token = localStorage.getItem('token');
    if (!token) {
        alert('Token tidak ditemukan');
        return;
    }
    
    const id = $('#penjualanId').val();
    const action = $('#approveAction').val();
    const catatan = $('#approveCatatan').val();
    
    $.ajax({
        url: '/api/admin/penjualan/' + id + '/approve',
        method: 'PUT',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        data: {
            action: action,
            catatan: catatan
        },
        success: function(response) {
            if (response.success) {
                alert(response.message);
                $('#approveModal').modal('hide');
                loadPenjualan(currentPage);
            }
        },
        error: function(xhr) {
            const error = xhr.responseJSON;
            alert(error.message || 'Gagal memproses penjualan');
        }
    });
}

function formatRupiah(angka) {
    return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
</script>
@endpush

