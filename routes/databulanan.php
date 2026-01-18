<?php

use App\Http\Controllers\DataBulananController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:staf,anggota'])->group(function () {
  Route::resource('data_bulanan', DataBulananController::class)->except(['edit', 'update']);

  // routes/web.php
  Route::get('/data_bulanan/{koperasi_id}/{periode_id}/edit', [DataBulananController::class, 'edit'])->name('data_bulanan.edit');
  Route::put('/data_bulanan/{koperasi_id}/{periode_id}', [DataBulananController::class, 'update'])->name('data_bulanan.update');

  // Route::get('/download', [DataBulananController::class, 'exportNeraca'])
  //   ->name('data_bulanan.export');

  // Route::get('/export-data_bulanan/{koperasiId}/{periodeId}', [DataBulananController::class, 'exportNeraca'])
  //   ->name('data_bulanan.export');
  // Route::delete('/data_bulanan', [DataBulananController::class, 'destroy'])->name('profile.destroy');
});
