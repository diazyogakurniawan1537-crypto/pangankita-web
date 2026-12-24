<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KomoditasController;
use App\Http\Controllers\PenerimaController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Dashboard Utama
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Master Komoditas
Route::resource('komoditas', KomoditasController::class)
    ->parameters(['komoditas' => 'id_komoditas'])
    ->except(['show']);

// Master Penerima
Route::resource('penerima', PenerimaController::class)
    ->parameters(['penerima' => 'id_penerima'])
    ->except(['show']);

// Transaksi Penebusan
Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::get('/transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
