<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IndikatorController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Route::get('/', function () {
//     return Inertia::render('Welcome', [
//         'canLogin' => Route::has('login'),
//         'canRegister' => Route::has('register'),
//         'laravelVersion' => Application::VERSION,
//         'phpVersion' => PHP_VERSION,
//     ]);
// });
// arahkan ke login

Route::get('/', function () {
    return redirect()->route('login');
});

// Route::get('/dashboard', function () {})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/admin/indikator/{id}/preview', [IndikatorController::class, 'preview'])
        ->name('indikator.preview');

    // Route::post('admin/indikator/{id}/preview', [IndikatorController::class, 'preview'])->name('indikator.preview');
    // Route::get('/admin/indikator/{id}/edit', [IndikatorController::class, 'edit'])->name('indikator.edit');
    // Route::post('/admin/indikator/{id}/update', [IndikatorController::class, 'update'])->name('indikator.update');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/koperasi.php';
require __DIR__ . '/neraca.php';
require __DIR__ . '/databulanan.php';
require __DIR__ . '/pearls.php';
require __DIR__ . '/indikator.php';
require __DIR__ . '/pengguna.php';
require __DIR__ . '/akun.php';
require __DIR__ . '/periode.php';
require __DIR__ . '/daftarbulanan.php';
