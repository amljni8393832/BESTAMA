<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicComplaintController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ComplaintController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\StatisticsController;

// ─── Public: Redirect root to admin ────────────────────────────────────────
Route::get('/', fn() => redirect()->route('admin.dashboard'));

// ─── Public complaint submission ────────────────────────────────────────────
Route::get('/reclamation/{vehicleCode}', [PublicComplaintController::class, 'show'])
    ->name('complaint.show');

Route::post('/reclamation/{vehicleCode}', [PublicComplaintController::class, 'store'])
    ->name('complaint.store');

Route::get('/reclamation/success/{reference}', [PublicComplaintController::class, 'success'])
    ->name('complaint.success');

// ─── Auth routes (Breeze) ────────────────────────────────────────────────────
require __DIR__ . '/auth.php';

// ─── Admin routes ────────────────────────────────────────────────────────────
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Complaints
    Route::resource('complaints', ComplaintController::class)
        ->only(['index', 'show', 'update', 'destroy']);

    // Vehicles
    Route::get('vehicles/{vehicle}/print-qr', [VehicleController::class, 'printQr'])
        ->name('vehicles.print-qr');
    Route::resource('vehicles', VehicleController::class);

    // Statistics
    Route::get('statistics', [StatisticsController::class, 'index'])->name('statistics');
});
