<?php

use App\Http\Controllers\NeracaController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {

  Route::get('/neraca', [NeracaController::class, 'index'])
    ->name('neraca.index');

  Route::post('/neraca', [NeracaController::class, 'store'])
    ->name('neraca.store');

  Route::get('/neraca/create', [NeracaController::class, 'create'])
    ->name('neraca.create');

  Route::get(
    '/neraca/{koperasi_id}/{periode_id}/edit',
    [NeracaController::class, 'edit']
  )
    ->name('neraca.edit');

  Route::put(
    '/neraca/{koperasi_id}/{periode_id}',
    [NeracaController::class, 'update']
  )
    ->name('neraca.update');

  Route::post('/neraca/import', [NeracaController::class, 'import'])
    ->name('neraca.import');

  Route::get(
    '/export-neraca/{koperasiId}/{periodeId}',
    [NeracaController::class, 'exportNeraca']
  )
    ->name('neraca.export');
});
