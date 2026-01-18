<?php

use App\Http\Controllers\DaftarBulananController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:staf'])->group(function () {
  Route::resource('daftar_bulanan', DaftarBulananController::class)->except(['edit', 'update']);
});
