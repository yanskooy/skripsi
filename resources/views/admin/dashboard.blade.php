@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h2 class="mb-1"><i class="bi bi-speedometer2"></i> Dashboard Admin</h2>
                <p class="text-muted mb-0">Selamat datang kembali, <strong id="adminName"></strong></p>
            </div>
            <div class="text-end">
                <small class="text-muted" id="currentDate"></small>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4 g-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-gradient-primary" style="cursor: pointer;" onclick="window.location.href='/admin/karyawan'">
            <div class="card-body position-relative">
                <i class="bi bi-people"></i>
                <h5 class="card-title"><i class="bi bi-people me-2"></i> Total Karyawan</h5>
                <h3 id="totalKaryawan">-</h3>
                <small class="opacity-75">Klik untuk melihat detail</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-gradient-success" style="cursor: pointer;" onclick="window.location.href='/admin/absensi'">
            <div class="card-body position-relative">
                <i class="bi bi-percent"></i>
                <h5 class="card-title"><i class="bi bi-percent me-2"></i> Rata-rata Kehadiran</h5>
                <h3 id="rataRataKehadiran">-</h3>
                <small class="opacity-75">Klik untuk melihat detail</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-gradient-warning" style="cursor: pointer;" onclick="window.location.href='/admin/penjualan'">
            <div class="card-body position-relative">
                <i class="bi bi-cash-stack"></i>
                <h5 class="card-title"><i class="bi bi-cash-stack me-2"></i> Total Penjualan</h5>
                <h3 id="totalPenjualan" style="font-size: 1.4rem; line-height: 1.3; word-break: break-word;">Rp 0</h3>
                <small class="opacity-75">Klik untuk melihat detail</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-gradient-info" style="cursor: pointer;" onclick="window.location.href='/admin/gaji'">
            <div class="card-body position-relative">
                <i class="bi bi-wallet2"></i>
                <h5 class="card-title"><i class="bi bi-wallet2 me-2"></i> Total Gaji</h5>
                <h3 id="totalGaji" style="font-size: 1.4rem; line-height: 1.3; word-break: break-word;">Rp 0</h3>
                <small class="opacity-75">Klik untuk melihat detail</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i> Absensi Hari Ini</h5>
            </div>
            <div class="card-body text-center py-4">
                <h1 class="display-4 mb-3" id="absensiHariIni" style="color: #1a1a1a; font-weight: 700;">-</h1>
                <p class="text-muted mb-3">Karyawan yang sudah absen hari ini</p>
                <a href="/admin/absensi" class="btn btn-primary">
                    <i class="bi bi-arrow-right-circle me-2"></i> Lihat Detail
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-hourglass-split me-2"></i> Penjualan Pending</h5>
            </div>
            <div class="card-body text-center py-4">
                <h1 class="display-4 mb-3" id="penjualanPending" style="color: #1a1a1a; font-weight: 700;">-</h1>
                <p class="text-muted mb-3">Menunggu persetujuan</p>
                <a href="/admin/penjualan" class="btn btn-warning">
                    <i class="bi bi-arrow-right-circle me-2"></i> Lihat Detail
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Set current date
    const now = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    $('#currentDate').text(now.toLocaleDateString('id-ID', options));
    
    // Set admin name
    const userStr = localStorage.getItem('user');
    if (userStr) {
        try {
            const userData = JSON.parse(userStr);
            $('#adminName').text(userData.nama || 'Admin');
        } catch(e) {
            console.error('Error parsing user data:', e);
        }
    }
    
    loadDashboard();
});

function loadDashboard() {
    const token = localStorage.getItem('token');
    const userStr = localStorage.getItem('user');
    
    if (!token || !userStr) {
        console.log('No token or user found, redirecting to login');
        window.location.href = '/login';
        return;
    }
    
    console.log('Loading dashboard with token:', token ? token.substring(0, 20) + '...' : 'NO TOKEN');
    $.ajax({
        url: '/api/admin/dashboard',
        method: 'GET',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        beforeSend: function(xhr) {
            console.log('Sending dashboard request...');
        },
        success: function(response) {
            console.log('Dashboard response:', response);
            if (response.success && response.data) {
                $('#totalKaryawan').text(response.data.total_karyawan || 0);
                $('#rataRataKehadiran').text((response.data.rata_rata_kehadiran || 0) + '%');
                $('#totalPenjualan').text(formatRupiah(response.data.total_penjualan_bulan_ini || 0));
                $('#totalGaji').text(formatRupiah(response.data.total_gaji_bulan_ini || 0));
                
                // Handle absensi hari ini
                const absensiHariIni = response.data.absensi_hari_ini;
                if (absensiHariIni !== undefined && absensiHariIni !== null) {
                    $('#absensiHariIni').text(absensiHariIni);
                } else {
                    console.warn('absensi_hari_ini is missing in response');
                    $('#absensiHariIni').text('0');
                }
                
                // Handle penjualan pending
                const penjualanPending = response.data.penjualan_pending;
                if (penjualanPending !== undefined && penjualanPending !== null) {
                    $('#penjualanPending').text(penjualanPending);
                } else {
                    console.warn('penjualan_pending is missing in response');
                    $('#penjualanPending').text('0');
                }
            } else {
                console.error('Invalid response format:', response);
                $('#absensiHariIni').text('0');
                $('#penjualanPending').text('0');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading dashboard:', xhr);
            console.error('Status:', xhr.status);
            console.error('Status text:', status);
            console.error('Error:', error);
            console.error('Response:', xhr.responseText);
            if (xhr.status === 401 || xhr.status === 403) {
                alert('Session expired. Silakan login kembali.');
                localStorage.removeItem('token');
                localStorage.removeItem('user');
                window.location.href = '/login';
            } else {
                // Show default values if error (not auth error)
                $('#totalKaryawan').text('-');
                $('#rataRataKehadiran').text('-');
                $('#totalPenjualan').text('Rp 0');
                $('#totalGaji').text('Rp 0');
                $('#absensiHariIni').text('-');
                $('#penjualanPending').text('-');
            }
        },
        complete: function(xhr, status) {
            console.log('Dashboard request complete. Status:', status);
        }
    });
}

function formatRupiah(angka) {
    if (!angka || angka === 0) {
        return 'Rp 0';
    }
    // Pastikan angka adalah number
    const num = typeof angka === 'string' ? parseFloat(angka) : angka;
    if (isNaN(num)) {
        return 'Rp 0';
    }
    // Format dengan titik sebagai pemisah ribuan
    return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
</script>
@endpush

