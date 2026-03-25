<?php

use App\Http\Controllers\BeneficiaryGroupController;
use App\Http\Controllers\CenterDistributionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::get('/reports/daily', [ReportController::class, 'daily'])->name('reports.daily');
    Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');

    Route::get('/dashboard/pdf', [DashboardController::class, 'exportPdf'])->name('dashboard.pdf');
    Route::get('/dashboard/excel', [DashboardController::class, 'exportExcel'])->name('dashboard.excel');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('items', ItemController::class);
    Route::resource('destinations', DestinationController::class);
    Route::resource('beneficiary-groups', BeneficiaryGroupController::class);
    Route::resource('center-distributions', CenterDistributionController::class);

    // Stock In export routes MUST come before resource route
    Route::get('/stock-ins/pdf', [StockInController::class, 'exportPdf'])->name('stock-ins.pdf');
    Route::get('/stock-ins/excel', [StockInController::class, 'exportExcel'])->name('stock-ins.excel');

    // Stock Out export routes MUST come before resource route
    Route::get('/stock-outs/pdf', [StockOutController::class, 'exportPdf'])->name('stock-outs.pdf');
    Route::get('/stock-outs/excel', [StockOutController::class, 'exportExcel'])->name('stock-outs.excel');

    Route::resource('stock-ins', StockInController::class);
    Route::resource('stock-outs', StockOutController::class);
});

require __DIR__.'/auth.php';