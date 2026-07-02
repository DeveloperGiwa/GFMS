<?php

use App\Models\Production;
use App\Models\Sale;
use App\Models\Expense;
use App\Models\Stock;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ExpenseController;

Route::get('/production', [ProductionController::class, 'index']);
Route::get('/sales', [SaleController::class, 'index']);
Route::get('/expenses', [ExpenseController::class, 'index']);
Route::post('/expenses', [ExpenseController::class, 'store']);

Route::get('/', function () {

    $productionToday = Production::whereDate('created_at', today())
        ->sum('bags_produced');

    $revenueToday = Sale::whereDate('sales_date', today())
        ->sum('total_amount');

    $expensesToday = Expense::whereDate('expense_date', today())
        ->sum('amount');

    $stock = Stock::first();

    $profitToday = $revenueToday - $expensesToday;

    return view('dashboard', [
        'productionToday' => $productionToday,
        'revenueToday' => $revenueToday,
        'expensesToday' => $expensesToday,
        'profitToday' => $profitToday,
        'stock' => $stock?->quantity ?? 0,
    ]);
});
