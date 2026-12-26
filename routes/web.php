<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArsipController;
use App\Http\Controllers\PengambilanController;
use Illuminate\Support\Facades\Route;

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Authenticated Routes (Petugas Loket Arsip)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    // 4 Menu Utama Sesuai stitch_arsip_akte_cerai_ui
    // Menu 1: Dashboard Statistik Arsip
    Route::get('/dashboard', [ArsipController::class, 'dashboard'])->name('dashboard');

    // Menu 2: Pencarian & Arsip
    Route::get('/arsip', [ArsipController::class, 'index'])->name('arsip.index');
    Route::get('/pencarian-dan-arsip', function () {
        return redirect()->route('arsip.index');
    });

    // Menu 3: Detail Berkas
    Route::get('/detail-berkas/{arsip?}', [ArsipController::class, 'detailBerkas'])->name('arsip.detail-berkas');

    // Menu 4: Verifikasi Pengambilan
    Route::get('/verifikasi-pengambilan/{arsip?}', [PengambilanController::class, 'verifikasiForm'])->name('pengambilan.verifikasi');

    // Arsip CRUD & Import/Export
    Route::get('/arsip/create', [ArsipController::class, 'create'])->name('arsip.create');
    Route::post('/arsip', [ArsipController::class, 'store'])->name('arsip.store');
    Route::get('/arsip/template', [ArsipController::class, 'downloadTemplate'])->name('arsip.template');
    Route::post('/arsip/import', [ArsipController::class, 'import'])->name('arsip.import');
    Route::get('/arsip/terhapus', [ArsipController::class, 'trash'])->name('arsip.trash');
    Route::post('/arsip/{id}/restore', [ArsipController::class, 'restore'])->name('arsip.restore');
    Route::delete('/arsip/{id}/force-delete', [ArsipController::class, 'forceDelete'])->name('arsip.force-delete');
    Route::get('/arsip/{arsip}', [ArsipController::class, 'show'])->name('arsip.show');
    Route::get('/arsip/{arsip}/edit', [ArsipController::class, 'edit'])->name('arsip.edit');
    Route::put('/arsip/{arsip}', [ArsipController::class, 'update'])->name('arsip.update');
    Route::delete('/arsip/{arsip}', [ArsipController::class, 'destroy'])->name('arsip.destroy');
    Route::get('/arsip/{arsip}/pdf', [ArsipController::class, 'previewPdf'])->name('arsip.preview-pdf');

    // Pengambilan & Verifikasi Penyerahan
    Route::post('/arsip/{arsip}/ambil', [PengambilanController::class, 'store'])->name('pengambilan.store');
    Route::get('/arsip/{arsip}/tanda-terima', [PengambilanController::class, 'cetakTandaTerima'])->name('pengambilan.tanda-terima');
});
