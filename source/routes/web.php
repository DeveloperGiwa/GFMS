<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductionController;

Route::get('/', [DashboardController::class, 'index']);

Route::get('/production', [ProductionController::class, 'index']);
Route::post('/production', [ProductionController::class, 'store']);
