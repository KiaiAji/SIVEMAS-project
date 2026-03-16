<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MediaMassaController;
use App\Http\Controllers\DokumenVerifikasiController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StatistikController; 
use App\Http\Controllers\SearchController; 
use App\Http\Controllers\NotificationController; // Tambahan Baru untuk Notifikasi
use App\Http\Controllers\DashboardController; // Tambahan Baru untuk Dashboard
use App\Models\MediaMassa;

// --- HALAMAN PUBLIK ---
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/panduan', function () {
    return view('panduan');
})->name('panduan');

// Menggunakan Controller untuk data real-time
Route::get('/statistik', [StatistikController::class, 'index'])->name('statistik');


// --- HALAMAN AUTH & DASHBOARD ---
Route::middleware(['auth', 'verified'])->group(function () {

    // DASHBOARD - DIUPDATE UNTUK MENGGUNAKAN DASHBOARDCONTROLLER
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // DATA MEDIA MASSA
    Route::resource('media', MediaMassaController::class)->parameters([
        'media' => 'media'
    ]);

    // --- VERIFIKASI ---
    Route::get('/verifikasi', [DokumenVerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi/{media}', [DokumenVerifikasiController::class, 'show'])->name('verifikasi.show');

    // --- FITUR LOCKING & UNLOCKING ---
    // Mengunci data (Siap Verifikasi)
    Route::post('/verifikasi/{media}/lock', [DokumenVerifikasiController::class, 'lockMedia'])->name('verifikasi.lock');
    
    // MELEPAS KUNCI (Bukan Tugas Saya) - BARU TAMBAHAN
    Route::post('/verifikasi/{media}/unlock', [DokumenVerifikasiController::class, 'unlockMedia'])->name('verifikasi.unlock');

    // UPDATE CHECKLIST DOKUMEN
    Route::post('/media/{media}/dokumen/update', [DokumenVerifikasiController::class, 'updateStatuses'])->name('media.dokumen.update');
    Route::post('/verifikasi/{media}/update', [DokumenVerifikasiController::class, 'updateStatuses'])->name('verifikasi.updateStatuses');

    // --- STATISTIK & LAPORAN ---
    Route::get('/statistik-laporan', [ReportController::class, 'index'])->name('laporan.index');

    // PROFILE & REPORT
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // LAPORAN PDF
    Route::get('/media/{media}/laporan', [ReportController::class, 'cetakLaporan'])->name('media.laporan.pdf');

    // --- GLOBAL SEARCH ---
    Route::get('/search-media', [SearchController::class, 'index'])->name('api.search.media');

    // --- NOTIFICATIONS ---
    Route::get('/api/notifications', [NotificationController::class, 'getNotifications'])->name('api.notifications');
});

require __DIR__.'/auth.php';