<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalysisController;

// Menampilkan dashboard sebagai halaman utama website
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Menampilkan halaman form penilaian barang
Route::get('/analisis', function () {
    return view('analisis');
})->name('analisis.create');

// Mengirim data penilaian ke controller untuk diproses
Route::post('/analisis', [AnalysisController::class, 'store'])
    ->name('analisis.store');

// Mengambil dan menampilkan riwayat hasil analisis
Route::get('/riwayat-analisis', [AnalysisController::class, 'index'])
    ->name('analisis.index');