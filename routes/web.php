<?php

use App\Http\Controllers\AnomalyController;
use App\Http\Controllers\CsvImportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForecastController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/{product}', [ProductController::class, 'show'])->name('show');
    Route::post('/{product}/forecast', [ProductController::class, 'generateForecast'])->name('forecast');
});

Route::prefix('import')->name('import.')->group(function () {
    Route::get('/', [CsvImportController::class, 'create'])->name('create');
    Route::post('/', [CsvImportController::class, 'store'])->name('store');
});

Route::prefix('anomalies')->name('anomalies.')->group(function () {
    Route::get('/', [AnomalyController::class, 'index'])->name('index');
    Route::post('/{anomaly}/acknowledge', [AnomalyController::class, 'acknowledge'])->name('acknowledge');
    Route::post('/detect', [AnomalyController::class, 'detect'])->name('detect');
});

Route::prefix('forecasts')->name('forecasts.')->group(function () {
    Route::get('/', [ForecastController::class, 'index'])->name('index');
    Route::post('/regenerate', [ForecastController::class, 'regenerate'])->name('regenerate');
});
