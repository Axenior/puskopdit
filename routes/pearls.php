<?php

use App\Http\Controllers\PearlsController;
use App\Http\Controllers\RekapTahunanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:staf,admin'])->group(function () {
  Route::resource('pearls', PearlsController::class)->except(['edit', 'update', 'show']);

  // routes/web.php
  Route::get('/pearls/{koperasi_id}/{periode_id}/edit', [PearlsController::class, 'edit'])->name('pearls.edit');
  Route::put('/pearls/{koperasi_id}/{periode_id}', [PearlsController::class, 'update'])->name('pearls.update');
  Route::get('/pearls/{koperasiId}/{periodeId}', [PearlsController::class, 'show'])
    ->name('pearls.show');
  // routes/web.php
  Route::get(
    '/pearls/{koperasiId}/tahunan/{tahun}',
    [PearlsController::class, 'tahunan']
  )->name('pearls.tahunan');
  Route::get('/rekap-tahunan', [RekapTahunanController::class, 'index'])
    ->name('rekap.tahunan');
  // Route::get('/download', [PearlsController::class, 'exportNeraca'])
  //   ->name('pearls.export');

  Route::get('/export-pearls/{koperasiId}/{periodeId}', [PearlsController::class, 'exportPearlsPdf'])
    ->name('pearls.export');
  // Route::delete('/pearls', [PearlsController::class, 'destroy'])->name('profile.destroy');
});
