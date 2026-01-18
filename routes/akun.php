<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\DataBulananController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:staf'])->group(function () {
  // Route::resource('data_bulanan', DataBulananController::class)->except(['edit', 'update']);

  // routes/web.php
  Route::get('/akun', [AkunController::class, 'index'])->name('akun.index');
  Route::get('/akun/create', [AkunController::class, 'create'])
    ->name('akun.create');

  Route::post('/akun/storeAkun', [AkunController::class, 'storeAkun'])
    ->name('akun.storeAkun');

  // SUB AKUN
  Route::post('/akun/storeSubAkun', [AkunController::class, 'storeSubAkun'])
    ->name('akun.storeSubAkun');
});
