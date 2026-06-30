<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\SaleController;


Route::get('/', [DashboardController::class, 'index']);

Route::get('/production', [ProductionController::class, 'index']);
Route::post('/production', [ProductionController::class, 'store']);

Route::get('/sales', [SaleController::class, 'index']);
Route::post('/sales', [SaleController::class, 'store']);
