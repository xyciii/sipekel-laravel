<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\MasterDataController;
use Illuminate\Support\Facades\Route;

// Halaman depan (Landing Page)
Route::get('/', function () {
    return view('welcome');
});

// ============================================================
// 1. SEMUA YANG SUDAH LOGIN (Admin & Petugas Bisa Akses)
// ============================================================
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard SIPEKEL
    Route::get('/dashboard', [PenilaianController::class, 'dashboard'])->name('dashboard');

    // Fitur Penilaian (Lihat Riwayat & Input Data)
    Route::resource('penilaian', PenilaianController::class)->except(['show', 'destroy']);
    
    // Fitur Cetak Laporan
    Route::get('/cetak-penilaian', [PenilaianController::class, 'cetak'])->name('penilaian.cetak');

    // Fitur Profile User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ============================================================
// 2. KHUSUS ADMIN SAJA (Hanya Admin yang Bisa Lewat Sini)
// ============================================================
Route::middleware(['auth', 'admin'])->group(function () {
    
    // Admin boleh menghapus data penilaian
    Route::delete('/penilaian/{id}', [PenilaianController::class, 'destroy'])->name('penilaian.destroy');

    // Admin boleh kelola Master Data (Kelas & Kriteria)
    // Sekarang sudah support: Index, Store, Edit, Update, dan Destroy
    Route::resource('kelas', MasterDataController::class);
    
    // Update Kriteria
    Route::post('/kriteria/{id}/update', [MasterDataController::class, 'updateKriteria'])->name('kriteria.update');
});

require __DIR__.'/auth.php';