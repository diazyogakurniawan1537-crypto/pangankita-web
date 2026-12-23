<?php

use App\Http\Controllers\KomoditasController;
use App\Http\Controllers\PenerimaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/penerima');
});

// Master Komoditas
Route::resource('komoditas', KomoditasController::class)
    ->parameters(['komoditas' => 'id_komoditas'])
    ->except(['show']);

// Master Penerima
Route::resource('penerima', PenerimaController::class)
    ->parameters(['penerima' => 'id_penerima'])
    ->except(['show']);
