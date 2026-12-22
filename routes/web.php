<?php

use App\Http\Controllers\PenerimaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Master Penerima
Route::resource('penerima', PenerimaController::class)
    ->parameters(['penerima' => 'id_penerima'])
    ->except(['show']);
Route::get('/', function () {
    return redirect('/penerima');
});