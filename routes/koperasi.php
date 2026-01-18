<?php

use App\Http\Controllers\KoperasiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
  Route::resource('koperasi', KoperasiController::class);

  Route::get('/koperasi/{koperasi}/akun', [KoperasiController::class, 'editAkun'])
    ->name('koperasi.editAkun');

  Route::post('/koperasi/{koperasi}/akun', [KoperasiController::class, 'updateAkun'])
    ->name('koperasi.updateAkun');
});
