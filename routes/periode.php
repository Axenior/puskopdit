<?php

use App\Http\Controllers\PeriodeController;
use Illuminate\Support\Facades\Route;

// routes/web.php
Route::middleware(['auth', 'role:staf'])->group(function () {
  Route::get('/periode', [PeriodeController::class, 'index'])->name('periode.index');
  Route::get('/periode/{periode}/edit', [PeriodeController::class, 'edit'])->name('periode.edit');
  Route::put('/periode/{periode}', [PeriodeController::class, 'update'])->name('periode.update');
});
