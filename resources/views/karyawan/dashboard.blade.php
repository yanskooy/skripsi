@extends('layouts.app')

@section('title', 'Dashboard Karyawan')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h2 class="mb-1"><i class="bi bi-speedometer2"></i> Dashboard Karyawan</h2>
                <p class="text-muted mb-0">Selamat datang, <strong id="namaKaryawan"></strong></p>
            </div>
            <div class="text-end">
                <small class="text-muted" id="currentDate"></small>
                <button class="btn btn-sm btn-outline-secondary ms-2" onclick="loadDashboard()" title="Refresh Data">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </button>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4 g-4">
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-gradient-primary">
            <div class="card-body position-relative">
                <i class="bi bi-calendar-check"></i>
                <h5 class="card-title"><i class="bi bi-calendar-check me-2"></i> Kehadiran</h5>
                <h3 id="persentaseKehadiran">-</h3>
                <small class="opacity-75">Bulan ini</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-gradient-success">
            <div class="card-body position-relative">
                <i class="bi bi-cash-stack"></i>
                <h5 class="card-title"><i class="bi bi-cash-stack me-2"></i> Total Penjualan</h5>
                <h3 id="totalPenjualan" style="font-size: 1.5rem;">Rp 0</h3>
                <small class="opacity-75">Bulan ini</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-gradient-warning">
            <div class="card-body position-relative">
                <i class="bi bi-gift"></i>
                <h5 class="card-title"><i class="bi bi-gift me-2"></i> Bonus</h5>
                <h3 id="bonus" style="font-size: 1.5rem;">Rp 0</h3>
                <small class="opacity-75">Bulan ini</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="stat-card bg-gradient-info">
            <div class="card-body position-relative">
                <i class="bi bi-wallet2"></i>
                <h5 class="card-title"><i class="bi bi-wallet2 me-2"></i> Total Gaji</h5>
                <h3 id="totalGaji" style="font-size: 1.5rem;">Rp 0</h3>
                <small class="opacity-75">Bulan ini</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-camera me-2"></i> Absensi Masuk</h5>
            </div>
            <div class="card-body text-center py-4">
                <div class="mb-3">
                    <i class="bi bi-camera-fill" style="font-size: 3rem; color: #1a1a1a; opacity: 0.2;"></i>
                </div>
                <button class="btn btn-primary btn-lg w-100" id="btnAbsen" onclick="showAbsenModal()">
                    <i class="bi bi-camera-fill me-2"></i> Absen Masuk
                </button>
                <div class="alert alert-info mt-3 d-none" id="infoAbsen">
                    <i class="bi bi-info-circle me-2"></i> Anda sudah absen hari ini
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i> Input Penjualan</h5>
            </div>
            <div class="card-body">
                <form id="formPenjualan">
                    <div class="mb-3">
                        <label class="form-label">Tanggal</label>
                        <input type="date" class="form-control" id="tanggalPenjualan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="produkPenjualan" placeholder="Masukkan nama produk" required>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Jumlah</label>
                                <input type="number" class="form-control" id="jumlahPenjualan" placeholder="Jumlah" value="1" min="1">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-3">
                                <label class="form-label">Nominal</label>
                                <input type="number" class="form-control" id="nominalPenjualan" placeholder="Rp" required>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-save me-2"></i> Simpan Penjualan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4 g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i> Riwayat Absensi Bulan Ini</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jam Masuk</th>
                                <th>Status</th>
                                <th>Validasi</th>
                                <th>Jarak</th>
                            </tr>
                        </thead>
                        <tbody id="riwayatAbsensi">
                            <tr>
                                <td colspan="5" class="text-center">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-cart-check me-2"></i> Riwayat Penjualan Bulan Ini</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                                <th>Nominal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="riwayatPenjualan">
                            <tr>
                                <td colspan="5" class="text-center">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pilih Sumber Foto -->
<div class="modal fade" id="modalPilihFoto" tabindex="-1" aria-labelledby="modalPilihFotoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPilihFotoLabel">
                    <i class="bi bi-camera"></i> Pilih Sumber Foto
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <p class="mb-4">Pilih cara untuk mengambil foto absensi:</p>
                <div class="row g-3">
                    <div class="col-6">
                        <button type="button" class="btn btn-primary w-100 h-100 py-4" onclick="ambilFotoKamera()">
                            <i class="bi bi-camera-fill" style="font-size: 2rem;"></i>
                            <br><br>
                            <strong>Kamera</strong>
                        </button>
                    </div>
                    <div class="col-6">
                        <button type="button" class="btn btn-success w-100 h-100 py-4" onclick="pilihDariGaleri()">
                            <i class="bi bi-images" style="font-size: 2rem;"></i>
                            <br><br>
                            <strong>Galeri</strong>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Preview Foto -->
<div class="modal fade" id="modalPreviewFoto" tabindex="-1" aria-labelledby="modalPreviewFotoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalPreviewFotoLabel">
                    <i class="bi bi-image"></i> Preview Foto
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="previewFoto" src="" alt="Preview" class="img-fluid rounded mb-3" style="max-height: 400px;">
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-primary" onclick="submitAbsensi()">
                        <i class="bi bi-check-circle"></i> Gunakan Foto Ini
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="batalPreview()">
                        <i class="bi bi-x-circle"></i> Batal
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden file input -->
<input type="file" id="inputFoto" accept="image/*" style="display: none;" onchange="handleFileSelect(event)">

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Set current date
    const now = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    $('#currentDate').text(now.toLocaleDateString('id-ID', options));
    
    loadDashboard();
    checkAbsenToday();
    loadRiwayatAbsensi();
    loadRiwayatPenjualan();
    
    // Auto-refresh dashboard setiap 30 detik untuk data real-time
    setInterval(function() {
        console.log('Auto-refreshing dashboard...');
        loadDashboard();
        loadRiwayatAbsensi();
        loadRiwayatPenjualan();
    }, 30000); // 30 detik
});

function loadDashboard() {
    const userStr = localStorage.getItem('user');
    const token = localStorage.getItem('token');
    
    if (!userStr || !token) {
        console.log('No user or token found, redirecting to login');
        window.location.href = '/login';
        return;
    }
    
    try {
        const user = JSON.parse(userStr);
        $('#namaKaryawan').text(user.nama || 'Karyawan');
    } catch(e) {
        console.error('Error parsing user data:', e);
        window.location.href = '/login';
        return;
    }
    
    // Load gaji bulan ini
    console.log('Loading gaji with token:', token ? token.substring(0, 20) + '...' : 'NO TOKEN');
    $.ajax({
        url: '/api/karyawan/gaji',
        method: 'GET',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        beforeSend: function(xhr) {
            console.log('Sending gaji request...');
        },
        success: function(response) {
            console.log('Gaji response:', response);
            console.log('Response success:', response.success);
            console.log('Response data:', response.data);
            
            if (response.success && response.data) {
                // Pastikan semua nilai ada, jika tidak gunakan 0
                const persentase = parseFloat(response.data.persentase_kehadiran) || 0;
                const totalPenjualan = parseFloat(response.data.total_penjualan) || 0;
                const bonus = parseFloat(response.data.bonus) || 0;
                const totalGaji = parseFloat(response.data.total_gaji) || 0;
                
                console.log('Parsed values:', {
                    persentase: persentase,
                    totalPenjualan: totalPenjualan,
                    bonus: bonus,
                    totalGaji: totalGaji
                });
                
                $('#persentaseKehadiran').text(persentase.toFixed(2) + '%');
                $('#totalPenjualan').text(formatRupiah(totalPenjualan));
                $('#bonus').text(formatRupiah(bonus));
                $('#totalGaji').text(formatRupiah(totalGaji));
                
                console.log('Dashboard updated successfully');
            } else {
                console.warn('Invalid response format:', response);
                $('#persentaseKehadiran').text('0%');
                $('#totalPenjualan').text('Rp 0');
                $('#bonus').text('Rp 0');
                $('#totalGaji').text('Rp 0');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading gaji:', xhr);
            console.error('Status:', xhr.status);
            console.error('Response:', xhr.responseText);
            
            if (xhr.status === 401 || xhr.status === 403) {
                alert('Session expired. Silakan login kembali.');
                localStorage.removeItem('token');
                localStorage.removeItem('user');
                window.location.href = '/login';
            } else {
                // Show default values if error (not auth error)
                $('#persentaseKehadiran').text('0%');
                $('#totalPenjualan').text('Rp 0');
                $('#bonus').text('Rp 0');
                $('#totalGaji').text('Rp 0');
                
                // Tampilkan pesan error jika ada
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    console.error('Error message:', xhr.responseJSON.message);
                }
            }
        }
    });
}

function checkAbsenToday() {
    const token = localStorage.getItem('token');
    if (!token) return;
    
    $.ajax({
        url: '/api/karyawan/absensi?bulan=' + (new Date().getMonth() + 1) + '&tahun=' + new Date().getFullYear(),
        method: 'GET',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        success: function(response) {
            if (response.success && response.data && response.data.absensi) {
                const today = new Date().toISOString().split('T')[0];
                const absenToday = response.data.absensi.find(a => a.tanggal === today);
                if (absenToday) {
                    $('#btnAbsen').prop('disabled', true).text('Sudah Absen Hari Ini');
                    $('#infoAbsen').removeClass('d-none').html('Anda sudah absen hari ini pada jam ' + absenToday.jam_masuk);
                }
            }
        },
        error: function(xhr) {
            console.error('Error checking absensi:', xhr);
            // Don't redirect on error, just log it
        }
    });
}

function loadRiwayatAbsensi() {
    const token = localStorage.getItem('token');
    if (!token) {
        $('#riwayatAbsensi').html('<tr><td colspan="5" class="text-center text-danger">Token tidak ditemukan</td></tr>');
        return;
    }
    
    const bulan = new Date().getMonth() + 1;
    const tahun = new Date().getFullYear();
    const url = '/api/karyawan/absensi?bulan=' + bulan + '&tahun=' + tahun;
    
    console.log('Loading absensi:', url);
    console.log('Token:', token ? token.substring(0, 20) + '...' : 'NO TOKEN');
    
    $.ajax({
        url: url,
        method: 'GET',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        beforeSend: function() {
            console.log('Sending absensi request...');
        },
        success: function(response) {
            console.log('Absensi response:', response);
            console.log('Response type:', typeof response);
            console.log('Response success:', response.success);
            console.log('Response data:', response.data);
            const tbody = $('#riwayatAbsensi');
            tbody.empty();
            
            if (!response || !response.success) {
                const errorMsg = (response && response.message) ? response.message : 'Gagal memuat data';
                tbody.html('<tr><td colspan="5" class="text-center text-danger">' + errorMsg + '</td></tr>');
                return;
            }
            
            if (!response.data) {
                tbody.html('<tr><td colspan="5" class="text-center text-warning">Response data kosong</td></tr>');
                return;
            }
            
            if (!response.data.absensi) {
                tbody.html('<tr><td colspan="5" class="text-center">Belum ada data absensi</td></tr>');
                return;
            }
            
            if (!Array.isArray(response.data.absensi)) {
                console.error('absensi is not an array:', response.data.absensi);
                tbody.html('<tr><td colspan="5" class="text-center text-danger">Format data tidak valid</td></tr>');
                return;
            }
            
            if (response.data.absensi.length === 0) {
                tbody.html('<tr><td colspan="5" class="text-center">Belum ada data absensi</td></tr>');
            } else {
                response.data.absensi.forEach(function(absen) {
                    const statusBadge = absen.status_kehadiran === 'hadir' 
                        ? '<span class="badge bg-success">Hadir</span>'
                        : '<span class="badge bg-warning">Terlambat</span>';
                    
                    const validasiBadge = absen.status_validasi === 'valid'
                        ? '<span class="badge bg-success">Valid</span>'
                        : absen.status_validasi === 'invalid'
                        ? '<span class="badge bg-danger">Invalid</span>'
                        : '<span class="badge bg-secondary">Pending</span>';
                    
                    const jarak = absen.jarak_dari_kantor ? absen.jarak_dari_kantor.toFixed(0) + ' m' : '-';
                    const row = `
                        <tr>
                            <td>${absen.tanggal}</td>
                            <td>${absen.jam_masuk}</td>
                            <td>${statusBadge}</td>
                            <td>${validasiBadge}</td>
                            <td>${jarak}</td>
                        </tr>
                    `;
                    tbody.append(row);
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading riwayat absensi:', xhr);
            console.error('Status:', xhr.status);
            console.error('Status text:', status);
            console.error('Error:', error);
            console.error('Response:', xhr.responseText);
            let errorMsg = 'Gagal memuat data';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            } else if (xhr.status === 401 || xhr.status === 403) {
                errorMsg = 'Session expired. Silakan login kembali.';
            } else if (xhr.status === 0) {
                errorMsg = 'Tidak dapat terhubung ke server';
            }
            $('#riwayatAbsensi').html('<tr><td colspan="5" class="text-center text-danger">' + errorMsg + '</td></tr>');
        },
        complete: function(xhr, status) {
            console.log('Absensi request complete. Status:', status);
        }
    });
}

function loadRiwayatPenjualan() {
    const token = localStorage.getItem('token');
    if (!token) {
        $('#riwayatPenjualan').html('<tr><td colspan="5" class="text-center text-danger">Token tidak ditemukan</td></tr>');
        return;
    }
    
    const bulan = new Date().getMonth() + 1;
    const tahun = new Date().getFullYear();
    const url = '/api/karyawan/penjualan?bulan=' + bulan + '&tahun=' + tahun;
    
    console.log('Loading penjualan:', url);
    console.log('Token:', token ? token.substring(0, 20) + '...' : 'NO TOKEN');
    
    $.ajax({
        url: url,
        method: 'GET',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        beforeSend: function() {
            console.log('Sending penjualan request...');
        },
        success: function(response) {
            console.log('Penjualan response:', response);
            console.log('Response type:', typeof response);
            console.log('Response success:', response.success);
            console.log('Response data:', response.data);
            const tbody = $('#riwayatPenjualan');
            tbody.empty();
            
            if (!response || !response.success) {
                const errorMsg = (response && response.message) ? response.message : 'Gagal memuat data';
                tbody.html('<tr><td colspan="5" class="text-center text-danger">' + errorMsg + '</td></tr>');
                return;
            }
            
            if (!response.data) {
                tbody.html('<tr><td colspan="5" class="text-center text-warning">Response data kosong</td></tr>');
                return;
            }
            
            if (!response.data.penjualan) {
                tbody.html('<tr><td colspan="5" class="text-center">Belum ada data penjualan</td></tr>');
                return;
            }
            
            if (!Array.isArray(response.data.penjualan)) {
                console.error('penjualan is not an array:', response.data.penjualan);
                tbody.html('<tr><td colspan="5" class="text-center text-danger">Format data tidak valid</td></tr>');
                return;
            }
            
            if (response.data.penjualan.length === 0) {
                tbody.html('<tr><td colspan="5" class="text-center">Belum ada data penjualan</td></tr>');
            } else {
                response.data.penjualan.forEach(function(penjualan) {
                    const statusBadge = penjualan.status === 'approved'
                        ? '<span class="badge bg-success">Disetujui</span>'
                        : penjualan.status === 'rejected'
                        ? '<span class="badge bg-danger">Ditolak</span>'
                        : '<span class="badge bg-warning">Pending</span>';
                    
                    const row = `
                        <tr>
                            <td>${penjualan.tanggal}</td>
                            <td>${penjualan.produk}</td>
                            <td>${penjualan.jumlah || 1}</td>
                            <td>${formatRupiah(penjualan.nominal)}</td>
                            <td>${statusBadge}</td>
                        </tr>
                    `;
                    tbody.append(row);
                });
            }
        },
        error: function(xhr, status, error) {
            console.error('Error loading riwayat penjualan:', xhr);
            console.error('Status:', xhr.status);
            console.error('Status text:', status);
            console.error('Error:', error);
            console.error('Response:', xhr.responseText);
            let errorMsg = 'Gagal memuat data';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMsg = xhr.responseJSON.message;
            } else if (xhr.status === 401 || xhr.status === 403) {
                errorMsg = 'Session expired. Silakan login kembali.';
            } else if (xhr.status === 0) {
                errorMsg = 'Tidak dapat terhubung ke server';
            }
            $('#riwayatPenjualan').html('<tr><td colspan="5" class="text-center text-danger">' + errorMsg + '</td></tr>');
        },
        complete: function(xhr, status) {
            console.log('Penjualan request complete. Status:', status);
        }
    });
}

// Variabel global untuk menyimpan data
let currentLat = null;
let currentLong = null;
let selectedFile = null;

// Tampilkan modal pilih sumber foto
function showAbsenModal() {
    // Ambil lokasi terlebih dahulu
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            currentLat = position.coords.latitude;
            currentLong = position.coords.longitude;
            
            // Tampilkan modal pilih foto
            const modal = new bootstrap.Modal(document.getElementById('modalPilihFoto'));
            modal.show();
        }, function() {
            alert('Tidak dapat mendapatkan lokasi. Pastikan GPS aktif.');
        });
    } else {
        alert('Browser tidak mendukung geolocation');
    }
}

// Ambil foto dari kamera
function ambilFotoKamera() {
    // Tutup modal pilih foto
    const modalPilih = bootstrap.Modal.getInstance(document.getElementById('modalPilihFoto'));
    modalPilih.hide();
    
    // Set input file untuk kamera
    const input = document.getElementById('inputFoto');
    input.setAttribute('capture', 'user');
    input.setAttribute('accept', 'image/*');
    input.click();
}

// Pilih foto dari galeri
function pilihDariGaleri() {
    // Tutup modal pilih foto
    const modalPilih = bootstrap.Modal.getInstance(document.getElementById('modalPilihFoto'));
    modalPilih.hide();
    
    // Set input file untuk galeri (tanpa capture)
    const input = document.getElementById('inputFoto');
    input.removeAttribute('capture');
    input.setAttribute('accept', 'image/*');
    input.click();
}

// Handle file yang dipilih
function handleFileSelect(event) {
    const file = event.target.files[0];
    if (file) {
        selectedFile = file;
        
        // Tampilkan preview
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewFoto').src = e.target.result;
            const modalPreview = new bootstrap.Modal(document.getElementById('modalPreviewFoto'));
            modalPreview.show();
        };
        reader.readAsDataURL(file);
    }
}

// Batal preview dan reset
function batalPreview() {
    const modalPreview = bootstrap.Modal.getInstance(document.getElementById('modalPreviewFoto'));
    modalPreview.hide();
    selectedFile = null;
    document.getElementById('inputFoto').value = '';
}

// Submit absensi
function submitAbsensi() {
    if (!selectedFile || !currentLat || !currentLong) {
        alert('Data tidak lengkap. Silakan coba lagi.');
        return;
    }
    
    // Tutup modal preview
    const modalPreview = bootstrap.Modal.getInstance(document.getElementById('modalPreviewFoto'));
    modalPreview.hide();
    
    // Tampilkan loading
    const btnAbsen = $('#btnAbsen');
    const originalText = btnAbsen.html();
    btnAbsen.prop('disabled', true).html('<i class="spinner-border spinner-border-sm"></i> Mengirim...');
    
    const formData = new FormData();
    formData.append('foto_selfie', selectedFile);
    formData.append('lat', currentLat);
    formData.append('long', currentLong);
    
    const token = localStorage.getItem('token');
    $.ajax({
        url: '/api/karyawan/absensi',
        method: 'POST',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
            if (response.success) {
                alert('Absensi berhasil! Jam masuk: ' + response.data.jam_masuk);
                // Update UI tanpa reload
                $('#btnAbsen').prop('disabled', true).text('Sudah Absen Hari Ini');
                $('#infoAbsen').removeClass('d-none');
                // Reload riwayat absensi
                loadRiwayatAbsensi();
                // Reload dashboard untuk update persentase
                loadDashboard();
                // Reset
                selectedFile = null;
                document.getElementById('inputFoto').value = '';
            }
        },
        error: function(xhr) {
            const error = xhr.responseJSON;
            alert(error.message || 'Absensi gagal');
            btnAbsen.prop('disabled', false).html(originalText);
        }
    });
}

$('#formPenjualan').on('submit', function(e) {
    e.preventDefault();
    
    const data = {
        tanggal: $('#tanggalPenjualan').val(),
        produk: $('#produkPenjualan').val(),
        jumlah: $('#jumlahPenjualan').val(),
        nominal: $('#nominalPenjualan').val()
    };
    
    const token = localStorage.getItem('token');
    $.ajax({
        url: '/api/karyawan/penjualan',
        method: 'POST',
        headers: {
            'Authorization': 'Bearer ' + token
        },
        data: data,
        success: function(response) {
            if (response.success) {
                alert('Penjualan berhasil disimpan');
                $('#formPenjualan')[0].reset();
                loadDashboard();
                loadRiwayatPenjualan();
            }
        },
        error: function(xhr) {
            console.error('Error saving penjualan:', xhr);
            console.error('Status:', xhr.status);
            console.error('Response:', xhr.responseText);
            let errorMsg = 'Gagal menyimpan penjualan';
            if (xhr.responseJSON) {
                if (xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON.errors) {
                    const errors = Object.values(xhr.responseJSON.errors).flat();
                    errorMsg = errors.join(', ');
                }
            } else if (xhr.status === 401 || xhr.status === 403) {
                errorMsg = 'Session expired. Silakan login kembali.';
            } else if (xhr.status === 0) {
                errorMsg = 'Tidak dapat terhubung ke server';
            }
            alert(errorMsg);
        }
    });
});

function formatRupiah(angka) {
    return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}
</script>
@endpush

