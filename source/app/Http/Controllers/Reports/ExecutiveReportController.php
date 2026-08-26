<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Production;
use App\Models\Sale;
use App\Models\Expense;
use App\Models\Inventory;
use App\Models\Product;
use App\Services\ReportExportService;
use App\Services\StockService;

class ExecutiveReportController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter','today');

        /*
        |--------------------------------------------------------------------------
        | DAILY PRODUCTION
        |--------------------------------------------------------------------------
        */

        $productionToday = Production::whereDate(
            'production_date',
            today()
        )->sum('quantity');

        $productionYesterday = Production::whereDate(
            'production_date',
            today()->subDay()
        )->sum('quantity');

        /*
        |--------------------------------------------------------------------------
        | DAILY SALES
        |--------------------------------------------------------------------------
        */

        $salesToday = Sale::whereDate(
            'sales_date',
            today()
        )->sum('bags_sold');

        $salesYesterday = Sale::whereDate(
            'sales_date',
            today()->subDay()
        )->sum('bags_sold');

        /*
        |--------------------------------------------------------------------------
        | DAILY REVENUE
        |--------------------------------------------------------------------------
        */

        $revenueToday = Sale::whereDate(
            'sales_date',
            today()
        )->sum('total_amount');

        $revenueYesterday = Sale::whereDate(
            'sales_date',
            today()->subDay()
        )->sum('total_amount');

        /*
        |--------------------------------------------------------------------------
        | DAILY EXPENSES
        |--------------------------------------------------------------------------
        */

        $expenseToday = Expense::whereDate(
            'expense_date',
            today()
        )->sum('amount');

        $expenseYesterday = Expense::whereDate(
            'expense_date',
            today()->subDay()
        )->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | DAILY PROFIT
        |--------------------------------------------------------------------------
        */

        $grossProfitToday = $revenueToday - $expenseToday;

        $grossProfitYesterday = $revenueYesterday - $expenseYesterday;

        $netProfitToday = $grossProfitToday;

        $netProfitYesterday = $grossProfitYesterday;

        /*
        |--------------------------------------------------------------------------
        | MONTHLY KPI
        |--------------------------------------------------------------------------
        */

        $productionMonth = Production::whereMonth('production_date', now()->month)
            ->whereYear('production_date', now()->year)
            ->sum('quantity');

        $productionLastMonth = Production::whereMonth('production_date', now()->subMonth()->month)
            ->whereYear('production_date', now()->subMonth()->year)
            ->sum('quantity');

        $salesMonth = Sale::whereMonth('sales_date', now()->month)
            ->whereYear('sales_date', now()->year)
            ->sum('bags_sold');

        $salesLastMonth = Sale::whereMonth('sales_date', now()->subMonth()->month)
            ->whereYear('sales_date', now()->subMonth()->year)
            ->sum('bags_sold');

        $revenueMonth = Sale::whereMonth('sales_date', now()->month)
            ->whereYear('sales_date', now()->year)
            ->sum('total_amount');

        $revenueLastMonth = Sale::whereMonth('sales_date', now()->subMonth()->month)
            ->whereYear('sales_date', now()->subMonth()->year)
            ->sum('total_amount');

        $expenseMonth = Expense::whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');

        $expenseLastMonth = Expense::whereMonth('expense_date', now()->subMonth()->month)
            ->whereYear('expense_date', now()->subMonth()->year)
            ->sum('amount');

        $netProfitMonth = $revenueMonth - $expenseMonth;

        $netProfitLastMonth = $revenueLastMonth - $expenseLastMonth;

        /*
        |--------------------------------------------------------------------------
        | INVENTORY HEALTH
        |--------------------------------------------------------------------------
        */

        $totalStock = StockService::totalStock();

        $inventoryItems = Inventory::with('product')->get();

        foreach ($inventoryItems as $item) {
            if ($item->product) {
                $item->current_stock = StockService::stock($item->product);
            }
        }

        $lowStock = $inventoryItems->filter(function ($item) {
            return $item->current_stock <= 50;
        })->count();

        $outOfStock = $inventoryItems->filter(function ($item) {
            return $item->current_stock <= 0;
        })->count();

        /*
        |--------------------------------------------------------------------------
        | TOP PRODUCTS
        |--------------------------------------------------------------------------
        */

        $topProducts = Sale::selectRaw('
                product_id,
                SUM(bags_sold) as bags_sold,
                SUM(total_amount) as revenue
            ')
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('bags_sold')
            ->take(5)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | TREND CALCULATOR
        |--------------------------------------------------------------------------
        */

        $trend = function ($current, $previous) {

            if ($previous <= 0) {

                return [
                    'percent' => 100,
                    'direction' => 'up',
                    'icon' => '▲',
                    'color' => 'green'
                ];

            }

            $change = (($current - $previous) / $previous) * 100;

            return [

                'percent' => round(abs($change),1),

                'direction' => $change >= 0 ? 'up' : 'down',

                'icon' => $change >= 0 ? '▲' : '▼',

                'color' => $change >= 0 ? 'green' : 'red'

            ];

        };

        /*
        |--------------------------------------------------------------------------
        | BUSINESS HEALTH SCORE
        |--------------------------------------------------------------------------
        */

        $score = 100;

        if ($netProfitToday <= 0) $score -= 30;

        if ($lowStock > 3) $score -= 15;

        if ($outOfStock > 0) $score -= 20;

        if ($expenseToday > $revenueToday) $score -= 20;

        if ($salesToday < $productionToday) $score -= 10;

        if ($score >= 90){

            $factoryHealth = "🟢 Excellent";

        }elseif($score >= 75){

            $factoryHealth = "🟢 Healthy";

        }elseif($score >= 60){

            $factoryHealth = "🟡 Needs Attention";

        }else{

            $factoryHealth = "🔴 Critical";

        }

        /*
        |--------------------------------------------------------------------------
        | SMART INSIGHTS
        |--------------------------------------------------------------------------
        */

        $insights = [];

        if($salesToday > $salesYesterday){

            $insights[]="✅ Sales increased Compared with yesterday.";

        }

        if($productionToday > $salesToday){

            $insights[]="⚠ Production is higher than sales. Inventory may increase.";

        }

        if($lowStock > 0){

            $insights[]="⚠ {$lowStock} product(s) are running low.";

        }

        if($netProfitToday > 0){

            $insights[]="✅ Factory is operating profitably today.";

        }elseif ($netProfitToday == 0) {

	        $insights[]="⚠ Factory did'nt make any profit today.";
   
        }else{

            $insights[]="⚠ Factory recorded a loss today.";

        }

        if($expenseToday > $expenseYesterday){

            $insights[]="⚠ Expenses increased Compared with yesterday.";

        }

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view('reports.executive', compact(

            'productionToday',
            'productionYesterday',

            'salesToday',
            'salesYesterday',

            'revenueToday',
            'revenueYesterday',

            'expenseToday',
            'expenseYesterday',

            'grossProfitToday',
            'grossProfitYesterday',

            'netProfitToday',
            'netProfitYesterday',

            'productionMonth',
            'productionLastMonth',

            'salesMonth',
            'salesLastMonth',

            'revenueMonth',
            'revenueLastMonth',

            'expenseMonth',
            'expenseLastMonth',

            'netProfitMonth',
            'netProfitLastMonth',

            'totalStock',
            'lowStock',
            'outOfStock',

            'topProducts',

            'factoryHealth',

            'score',

            'insights',

            'trend'

        ));

    }

    public function exportCsv()
{
    $rows = [

        ["Today's Production", Production::whereDate('production_date',today())->sum('quantity')],
        ["Today's Sales", Sale::whereDate('sales_date',today())->sum('bags_sold')],
        ["Today's Revenue", Sale::whereDate('sales_date',today())->sum('total_amount')],
        ["Today's Expenses", Expense::whereDate('expense_date',today())->sum('amount')],
        ["Current Stock", Inventory::sum('current_stock')],
        ["Low Stock Items", Inventory::where('current_stock','<=',50)->count()],

    ];

    return ReportExportService::csv(

        'executive-dashboard',

        ['Metric','Value'],

        $rows

    );
}

}

