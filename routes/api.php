<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;

// === API Pegawai ===
Route::get('/pegawai', [PegawaiController::class, 'apiIndex']);
Route::get('/pegawai/{id}', [PegawaiController::class, 'apiShow']);
Route::post('/pegawai', [PegawaiController::class, 'apiStore']);
Route::put('/pegawai/{id}', [PegawaiController::class, 'apiUpdate']);
Route::delete('/pegawai/{id}', [PegawaiController::class, 'apiDestroy']);
