<?php

use App\Models\Production;
use App\Models\Sale;
use App\Models\Expense;
use App\Models\Stock;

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
