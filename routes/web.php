<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KeluarController;
use App\Http\Controllers\MasukController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/masuk', [MasukController::class, 'create'])->name('masuk');
Route::post('/masuk', [MasukController::class, 'store'])->name('masuk.simpan');

Route::get('/keluar', [KeluarController::class, 'index'])->name('keluar');
Route::post('/keluar/{parkir}', [KeluarController::class, 'proses'])->name('keluar.proses');
Route::get('/struk/{parkir}', [KeluarController::class, 'struk'])->name('struk');

Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
