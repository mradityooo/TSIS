<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalesDataController;

Route::get('/', function () {
    return redirect('/dashboard');
});

// dashboard
Route::get('/dashboard', [SalesDataController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// sales + summary
Route::middleware(['auth'])->group(function () {

    // route spesifik HARUS didaftarkan sebelum resource
    Route::delete('/sales/bulk-delete', [SalesDataController::class, 'bulkDelete']);
    Route::put('/sales/bulk-color', [SalesDataController::class, 'bulkColor']);
    Route::put('/sales/{id}/inline-update', [SalesDataController::class, 'inlineUpdate']);

    Route::resource('sales', SalesDataController::class);

    Route::get('/summary', [SalesDataController::class, 'summary']);
});

Route::get('/export', [SalesDataController::class, 'export'])->name('export');
Route::post('/import-excel', [SalesDataController::class, 'import'])->name('import.excel');

require __DIR__.'/auth.php';