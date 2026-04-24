<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\SmartController;
use App\Http\Controllers\HasilController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Analisa Kelayakan Bonus Pegawai (SMART)
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes - Admin & Manager
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Admin only routes
    Route::middleware(['role:admin'])->group(function () {
        
        // Pegawai Management
        Route::prefix('pegawai')->name('pegawai.')->group(function () {
            Route::get('/', [PegawaiController::class, 'index'])->name('index');
            Route::get('/create', [PegawaiController::class, 'create'])->name('create');
            Route::post('/', [PegawaiController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [PegawaiController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PegawaiController::class, 'update'])->name('update');
            Route::delete('/{id}', [PegawaiController::class, 'destroy'])->name('destroy');
        });
        
        // Kriteria Management
        Route::prefix('kriteria')->name('kriteria.')->group(function () {
            Route::get('/', [KriteriaController::class, 'index'])->name('index');
            Route::get('/create', [KriteriaController::class, 'create'])->name('create');
            Route::post('/', [KriteriaController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [KriteriaController::class, 'edit'])->name('edit');
            Route::put('/{id}', [KriteriaController::class, 'update'])->name('update');
            Route::delete('/{id}', [KriteriaController::class, 'destroy'])->name('destroy');
        });
        
        // Proses SMART
        Route::prefix('smart')->name('smart.')->group(function () {
            Route::get('/', [SmartController::class, 'index'])->name('index');
            Route::post('/process', [SmartController::class, 'process'])->name('process');
            Route::get('/periode/{periode}', [SmartController::class, 'showPeriode'])->name('periode');
        });
    });

    // Admin & Manager routes
    Route::middleware(['role:admin,manager'])->group(function () {
        // Penilaian Management
        Route::prefix('penilaian')->name('penilaian.')->group(function () {
            Route::get('/', [PenilaianController::class, 'index'])->name('index');
            Route::get('/create', [PenilaianController::class, 'create'])->name('create');
            Route::post('/', [PenilaianController::class, 'store'])->name('store');
            Route::get('/{id}/edit', [PenilaianController::class, 'edit'])->name('edit');
            Route::put('/{id}', [PenilaianController::class, 'update'])->name('update');
            Route::delete('/{id}', [PenilaianController::class, 'destroy'])->name('destroy');
            Route::get('/pegawai/{id_pegawai}', [PenilaianController::class, 'getByPegawai'])->name('by-pegawai');
        });
    });
    
    // Admin, Manager & Karyawan routes
    Route::middleware(['role:admin,manager,karyawan'])->group(function () {
        
        // Hasil & Ranking
        Route::prefix('hasil')->name('hasil.')->group(function () {
            Route::get('/', [HasilController::class, 'index'])->name('index');
            Route::get('/ranking', [HasilController::class, 'ranking'])->name('ranking');
            Route::get('/{id}', [HasilController::class, 'show'])->name('show');
            Route::get('/export/pdf', [HasilController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/export/excel', [HasilController::class, 'exportExcel'])->name('export.excel');
        });
    });
});
