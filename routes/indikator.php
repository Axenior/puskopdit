<?php

use App\Http\Controllers\IndikatorController;
use App\Http\Controllers\PearlsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:staf'])->group(function () {
  Route::resource('indikator', IndikatorController::class);

  // // routes/web.php
  // Route::get('/indikator/{koperasi_id}/{periode_id}/edit', [PearlsController::class, 'edit'])->name('indikator.edit');
  // Route::put('/indikator/{koperasi_id}/{periode_id}', [PearlsController::class, 'update'])->name('indikator.update');


  // // Route::get('/download', [PearlsController::class, 'exportNeraca'])
  // //   ->name('indikator.export');

  // Route::get('/export-indikator/{koperasiId}/{periodeId}', [PearlsController::class, 'exportPearlsPdf'])
  //   ->name('indikator.export');
  // // Route::delete('/indikator', [PearlsController::class, 'destroy'])->name('profile.destroy');
});
