<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalysisController;

// Menampilkan halaman utama
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Menampilkan form penilaian barang
Route::get('/analisis', function () {
    return view('analisis');
})->name('analisis.create');

// Mengirim data penilaian ke controller
Route::post('/analisis', [AnalysisController::class, 'store'])
    ->name('analisis.store');

// Menampilkan halaman riwayat analisis
Route::get('/riwayat', function () {
    return view('riwayat');
})->name('riwayat');

// Mengambil data riwayat dari database
Route::get('/riwayat-analisis', [AnalysisController::class, 'index'])
    ->name('analisis.index');