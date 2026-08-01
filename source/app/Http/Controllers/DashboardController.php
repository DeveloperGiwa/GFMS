<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Production;
use App\Models\Sale;
use App\Models\Expense;
use App\Services\StockService;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now();

        /*
        |--------------------------------------------------------------------------
        | TODAY
        |--------------------------------------------------------------------------
        */

        $productionToday = Production::whereDate('production_date', $today)
            ->sum('quantity');

        $salesToday = Sale::whereDate('sales_date', $today)
            ->sum('bags_sold');

        $revenueToday = Sale::whereDate('sales_date', $today)
            ->sum('total_amount');

        $productionCostToday = Expense::whereDate('expense_date', $today)
            ->whereHas('category', function ($q) {
                $q->where('type', 'production');
            })
            ->sum('amount');

        $monthlyExpenseToday = Expense::whereDate('expense_date', $today)
            ->whereHas('category', function ($q) {
                $q->where('type', 'monthly');
            })
            ->sum('amount');

        $grossProfitToday = $revenueToday - $productionCostToday;

        /*
        |--------------------------------------------------------------------------
        | MONTH
        |--------------------------------------------------------------------------
        */

        $productionMonth = Production::whereMonth('production_date', $today->month)
            ->whereYear('production_date', $today->year)
            ->sum('quantity');

        $salesMonth = Sale::whereMonth('sales_date', $today->month)
            ->whereYear('sales_date', $today->year)
            ->sum('bags_sold');

        $revenueMonth = Sale::whereMonth('sales_date', $today->month)
            ->whereYear('sales_date', $today->year)
            ->sum('total_amount');

        $productionCostMonth = Expense::whereMonth('expense_date', $today->month)
            ->whereYear('expense_date', $today->year)
            ->whereHas('category', function ($q) {
                $q->where('type', 'production');
            })
            ->sum('amount');

        $monthlyExpenseMonth = Expense::whereMonth('expense_date', $today->month)
            ->whereYear('expense_date', $today->year)
            ->whereHas('category', function ($q) {
                $q->where('type', 'monthly');
            })
            ->sum('amount');

        $grossProfitMonth = $revenueMonth - $productionCostMonth;

        $netProfitMonth = $grossProfitMonth - $monthlyExpenseMonth;

        /*
        |--------------------------------------------------------------------------
        | YEAR
        |--------------------------------------------------------------------------
        */

        $revenueYear = Sale::whereYear('sales_date', $today->year)
            ->sum('total_amount');

        $productionCostYear = Expense::whereYear('expense_date', $today->year)
            ->whereHas('category', function ($q) {
                $q->where('type', 'production');
            })
            ->sum('amount');

        $monthlyExpenseYear = Expense::whereYear('expense_date', $today->year)
            ->whereHas('category', function ($q) {
                $q->where('type', 'monthly');
            })
            ->sum('amount');

        $grossProfitYear = $revenueYear - $productionCostYear;

        $netProfitYear = $grossProfitYear - $monthlyExpenseYear;

        /*
        |--------------------------------------------------------------------------
        | STOCK
        |--------------------------------------------------------------------------
        */

        $stock = StockService::totalStock();

        $products = Product::all();

        $productStocks = [];

        foreach ($products as $product) {
            $productStocks[$product->id] = StockService::stock($product);
        }

        /*
|--------------------------------------------------------------------------
| FINANCIAL INTELLIGENCE
|--------------------------------------------------------------------------
*/

/*
| Average production cost for every bag produced
*/

$costPerBag = $productionMonth > 0
    ? $productionCostMonth / $productionMonth
    : 0;

/*
| Average selling price
*/

$revenuePerBag = $salesMonth > 0
    ? $revenueMonth / $salesMonth
    : 0;

/*
| Profit earned on every bag sold
*/

$grossProfitPerBag = $revenuePerBag - $costPerBag;

/*
| Net profit after monthly overhead
*/

$netProfitPerBag = $salesMonth > 0
    ? $netProfitMonth / $salesMonth
    : 0;

/*
| Margins
*/

$grossProfitMargin = $revenueMonth > 0
    ? ($grossProfitMonth / $revenueMonth) * 100
    : 0;

$netProfitMargin = $revenueMonth > 0
    ? ($netProfitMonth / $revenueMonth) * 100
    : 0;

/*
|--------------------------------------------------------------------------
| EXTRA DASHBOARD METRICS
|--------------------------------------------------------------------------
*/

$averageDailySales = now()->day > 0
    ? $salesMonth / now()->day
    : 0;

$stockCoverageDays = $averageDailySales > 0
    ? $stock / $averageDailySales
    : 0;

        return view('dashboard', compact(

            'productionToday',
            'salesToday',
            'revenueToday',
            'productionCostToday',
            'monthlyExpenseToday',
            'grossProfitToday',

            'productionMonth',
            'salesMonth',
            'revenueMonth',
            'productionCostMonth',
            'monthlyExpenseMonth',
            'grossProfitMonth',
            'netProfitMonth',

            'revenueYear',
            'productionCostYear',
            'monthlyExpenseYear',
            'grossProfitYear',
            'netProfitYear',

            'costPerBag',
            'revenuePerBag',
            'grossProfitPerBag',
            'netProfitPerBag',
            'grossProfitMargin',
            'netProfitMargin',

            'stock',
            'products',
            'productStocks',
            'averageDailySales',
            'stockCoverageDays'
        ));
    }
}
