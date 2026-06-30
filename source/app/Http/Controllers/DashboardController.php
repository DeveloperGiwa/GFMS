<?php

namespace App\Http\Controllers;

use App\Models\Production;

class DashboardController extends Controller
{
    public function index()
{
    $today = now()->toDateString();

    $todayProduction = \App\Models\Production::whereDate('production_date', $today)
        ->sum('bags_produced');

    $todaySales = \App\Models\Sale::whereDate('sales_date', $today)
        ->sum('bags_sold');

    $todayRevenue = \App\Models\Sale::whereDate('sales_date', $today)
        ->sum('total_amount');

    $stock = \App\Models\StockMovement::sum('in_qty')
       - \App\Models\StockMovement::sum('out_qty');

    return view('dashboard', [
        'todayProduction' => $todayProduction,
        'todaySales' => $todaySales,
        'todayRevenue' => $todayRevenue,
        'stock' => $stock,
    ]);
}
}
