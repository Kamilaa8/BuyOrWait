<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalysisController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/analisis', [AnalysisController::class, 'store'])
    ->name('analisis.store');

Route::get('/riwayat-analisis', [AnalysisController::class, 'index'])
    ->name('analisis.index');
