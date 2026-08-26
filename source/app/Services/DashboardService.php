<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Expense;
use App\Services\StockService;
use Carbon\Carbon;

class DashboardService
{
    public function data(): array
    {
        $today = Carbon::today();

        $products = Product::with([
            'inventory',
            'productions',
            'sales',
            'expenses.category',
        ])->get();

        $dashboardProducts = [];

        foreach ($products as $product) {

            $todayData = $this->getTodayData($product, $today);

            $monthData = $this->getMonthData($product, $today);

            $yearData = $this->getYearData($product, $today);

            $dashboardProducts[] = array_merge(
                $todayData,
                $monthData,
                $yearData
            );

        }

        return [

            'dashboardProducts' => $dashboardProducts,

        ];
    }

    private function getTodayData($product, $today): array
    {
        $yesterday = $today->copy()->subDay();
        $productionToday = $product->productions
            ->where('production_date', $today->toDateString())
            ->sum('quantity');

        $productionYesterday = $product->productions
            ->where('production_date', $yesterday->toDateString())
            ->sum('quantity');

        $salesToday = $product->sales
            ->where('sales_date', $today->toDateString())
            ->sum('bags_sold');

        $salesYesterday = $product->sales
            ->where('sales_date', $yesterday->toDateString())
            ->sum('bags_sold');

        $revenueToday = $product->sales
            ->where('sales_date', $today->toDateString())
            ->sum('total_amount');

        $revenueYesterday = $product->sales
            ->where('sales_date', $yesterday->toDateString())
            ->sum('total_amount');

        $productionCostToday = $product->expenses
            ->filter(function ($expense) use ($today) {

                return $expense->expense_date == $today->toDateString()
                    && optional($expense->category)->type == 'production';

            })
            ->sum('amount');

        $productionCostYesterday = $product->expenses
             ->filter(function ($expense) use ($yesterday) {

                 return $expense->expense_date == $yesterday->toDateString()
                      && optional($expense->category)->type == 'production';

             })
             ->sum('amount');

        $grossProfitToday =
            $revenueToday - $productionCostToday;

        $grossProfitYesterday =
            $revenueYesterday - $productionCostYesterday;

                /*
        |--------------------------------------------------------------------------
        | FACTORY DAILY TARGETS (GFMS V1)
        |--------------------------------------------------------------------------
        */

        $dailyProductionTarget = 5000;

        $dailySalesTarget = $dailyProductionTarget;

        /*
        |--------------------------------------------------------------------------
        | Estimate today's revenue target
        |--------------------------------------------------------------------------
        */

        $dailyRevenueTarget =
            $dailySalesTarget * $product->selling_price;

        /*
        |--------------------------------------------------------------------------
        | Estimate today's profit target
        |--------------------------------------------------------------------------
        |
        | We estimate production cost per bag from today's production.
        | If no production yet, use zero.
        |
        */

        $estimatedCostPerBag =
            $productionToday > 0
                ? $productionCostToday / $productionToday
                : 0;

        $dailyProfitTarget =
            $dailyRevenueTarget
            - ($estimatedCostPerBag * $dailySalesTarget);


        return [

            'product' => $product,

            'stock' => StockService::stock($product),

            'today' => [

                'production' => $productionToday,

                'sales' => $salesToday,

                'revenue' => $revenueToday,

                'cost' => $productionCostToday,

                'cost_trend' => $this->trend(
                    $productionCostToday,
                    $productionCostYesterday
                ),

                'gross_profit' => $grossProfitToday,

                'targets' => [

                    'production' => $dailyProductionTarget,

                    'sales' => $dailySalesTarget,

                    'revenue' => $dailyRevenueTarget,

                    'profit' => $dailyProfitTarget,

                ],

                'gross_profit_trend' => $this->trend(
                    $grossProfitToday,
                    $grossProfitYesterday
                ),

                'production_trend' => $this->trend(
                    $productionToday,
                    $productionYesterday
                ),

                'sales_trend' => $this->trend(
                    $salesToday,
                    $salesYesterday
                ),

                'revenue_trend' => $this->trend(
                    $revenueToday,
                    $revenueYesterday
                ),

            ],

        ];
    }

    private function getMonthData($product, $today): array
{
    $lastMonth = $today->copy()->subMonth();

    $productionMonth = $product->productions
        ->filter(function ($production) use ($today) {

            return Carbon::parse($production->production_date)->month == $today->month
                && Carbon::parse($production->production_date)->year == $today->year;

        })
        ->sum('quantity');

    $productionLastMonth = $product->productions
        ->filter(function ($production) use ($lastMonth) {

            return Carbon::parse($production->production_date)->month == $lastMonth->month
                && Carbon::parse($production->production_date)->year == $lastMonth->year;

        })
        ->sum('quantity');

    $salesMonth = $product->sales
        ->filter(function ($sale) use ($today) {

            return Carbon::parse($sale->sales_date)->month == $today->month
                && Carbon::parse($sale->sales_date)->year == $today->year;

        })
        ->sum('bags_sold');

    $salesLastMonth = $product->sales
        ->filter(function ($sale) use ($lastMonth) {

            return Carbon::parse($sale->sales_date)->month == $lastMonth->month
                && Carbon::parse($sale->sales_date)->year == $lastMonth->year;

        })
        ->sum('bags_sold');

    $revenueMonth = $product->sales
        ->filter(function ($sale) use ($today) {

            return Carbon::parse($sale->sales_date)->month == $today->month
                && Carbon::parse($sale->sales_date)->year == $today->year;

        })
        ->sum('total_amount');

    $revenueLastMonth = $product->sales
        ->filter(function ($sale) use ($lastMonth) {

            return Carbon::parse($sale->sales_date)->month == $lastMonth->month
                && Carbon::parse($sale->sales_date)->year == $lastMonth->year;

        })
        ->sum('total_amount');

    $productionCostMonth = $product->expenses
        ->filter(function ($expense) use ($today) {

            return Carbon::parse($expense->expense_date)->month == $today->month
                && Carbon::parse($expense->expense_date)->year == $today->year
                && optional($expense->category)->type == 'production';

        })
        ->sum('amount');

    $productionCostLastMonth = $product->expenses
        ->filter(function ($expense) use ($lastMonth) {

            return Carbon::parse($expense->expense_date)->month == $lastMonth->month
                && Carbon::parse($expense->expense_date)->year == $lastMonth->year
                && optional($expense->category)->type == 'production';

        })
        ->sum('amount');

    $grossProfitMonth =
        $revenueMonth - $productionCostMonth;

                    /*
    |--------------------------------------------------------------------------
    | MONTHLY FACTORY EXPENSES
    |--------------------------------------------------------------------------
    */

    $monthlyExpenseMonth = Expense::whereYear('expense_date', $today->year)
        ->whereMonth('expense_date', $today->month)
        ->whereHas('category', function ($q) {
            $q->where('type', 'monthly');
        })
        ->sum('amount');

    $netProfitMonth =
        $grossProfitMonth - $monthlyExpenseMonth;

    $grossProfitLastMonth =
        $revenueLastMonth - $productionCostLastMonth;

    $monthlyExpenseLastMonth = Expense::whereYear('expense_date', $lastMonth->year)
        ->whereMonth('expense_date', $lastMonth->month)
        ->whereHas('category', function ($q) {
            $q->where('type', 'monthly');
        })
        ->sum('amount');

    $netProfitLastMonth =
        $grossProfitLastMonth - $monthlyExpenseLastMonth;

    /*
    |--------------------------------------------------------------------------
    | FACTORY MONTH TARGETS (GFMS V1)
    |--------------------------------------------------------------------------
    */

    $workingDays = 30;

    $monthProductionTarget =
        5000 * $workingDays;

    $monthSalesTarget =
        $monthProductionTarget;

    $monthRevenueTarget =
        $monthSalesTarget * $product->selling_price;

    $estimatedCostPerBag =
        $productionMonth > 0
            ? $productionCostMonth / $productionMonth
            : 0;

    $monthProfitTarget =
        $monthRevenueTarget
        - ($estimatedCostPerBag * $monthSalesTarget);

    return [

        'month' => [

            'production' => $productionMonth,

            'sales' => $salesMonth,

            'revenue' => $revenueMonth,

            'cost' => $productionCostMonth,

            'gross_profit' => $grossProfitMonth,

            'net_profit' => $netProfitMonth,

            'targets' => [

                'production' => $monthProductionTarget,

                'sales' => $monthSalesTarget,

                'revenue' => $monthRevenueTarget,

                'profit' => $monthProfitTarget,

            ],

            'production_trend' => $this->trend(
                $productionMonth,
                $productionLastMonth
            ),

            'sales_trend' => $this->trend(
                $salesMonth,
                $salesLastMonth
            ),

            'revenue_trend' => $this->trend(
                $revenueMonth,
                $revenueLastMonth
            ),

            'cost_trend' => $this->trend(
                $productionCostMonth,
                $productionCostLastMonth
            ),

            'gross_profit_trend' => $this->trend(
                $grossProfitMonth,
                $grossProfitLastMonth
            ),

            'net_profit_trend' => $this->trend(
                $netProfitMonth,
                $netProfitLastMonth
            ),

        ],

    ];
}

private function getYearData($product, $today): array
{
    $lastYear = $today->copy()->subYear();

    $productionYear = $product->productions
        ->filter(function ($production) use ($today) {

            return Carbon::parse($production->production_date)->year == $today->year;

        })
        ->sum('quantity');

    $productionLastYear = $product->productions
        ->filter(function ($production) use ($lastYear) {

            return Carbon::parse($production->production_date)->year == $lastYear->year;

        })
        ->sum('quantity');

    $salesYear = $product->sales
        ->filter(function ($sale) use ($today) {

            return Carbon::parse($sale->sales_date)->year == $today->year;

        })
        ->sum('bags_sold');

    $salesLastYear = $product->sales
        ->filter(function ($sale) use ($lastYear) {

            return Carbon::parse($sale->sales_date)->year == $lastYear->year;

        })
        ->sum('bags_sold');

    $revenueYear = $product->sales
        ->filter(function ($sale) use ($today) {

            return Carbon::parse($sale->sales_date)->year == $today->year;

        })
        ->sum('total_amount');

    $revenueLastYear = $product->sales
        ->filter(function ($sale) use ($lastYear) {

            return Carbon::parse($sale->sales_date)->year == $lastYear->year;

        })
        ->sum('total_amount');

    $productionCostYear = $product->expenses
        ->filter(function ($expense) use ($today) {

            return Carbon::parse($expense->expense_date)->year == $today->year
                && optional($expense->category)->type == 'production';

        })
        ->sum('amount');

    $productionCostLastYear = $product->expenses
        ->filter(function ($expense) use ($lastYear) {

            return Carbon::parse($expense->expense_date)->year == $lastYear->year
                && optional($expense->category)->type == 'production';

        })
        ->sum('amount');

    $grossProfitYear =
        $revenueYear - $productionCostYear;

    /*
    |--------------------------------------------------------------------------
    | YEARLY FACTORY EXPENSES
    |--------------------------------------------------------------------------
    */

    $monthlyExpenseYear = Expense::whereYear('expense_date', $today->year)
        ->whereHas('category', function ($q) {
            $q->where('type', 'monthly');
        })
        ->sum('amount');

    $netProfitYear =
        $grossProfitYear - $monthlyExpenseYear;

    $grossProfitLastYear =
        $revenueLastYear - $productionCostLastYear;

    $monthlyExpenseLastYear = Expense::whereYear('expense_date', $lastYear->year)
        ->whereHas('category', function ($q) {
            $q->where('type', 'monthly');
        })
        ->sum('amount');

    $netProfitLastYear =
        $grossProfitLastYear - $monthlyExpenseLastYear;

    /*
    |--------------------------------------------------------------------------
    | FACTORY YEAR TARGETS (GFMS V1)
    |--------------------------------------------------------------------------
    */

    $workingDays = 30 * 12;

    $yearProductionTarget =
        5000 * $workingDays;

    $yearSalesTarget =
        $yearProductionTarget;

    $yearRevenueTarget =
        $yearSalesTarget * $product->selling_price;

    $estimatedCostPerBag =
        $productionYear > 0
            ? $productionCostYear / $productionYear
            : 0;

    $yearProfitTarget =
        $yearRevenueTarget
        - ($estimatedCostPerBag * $yearSalesTarget);

    return [

        'year' => [

            'production' => $productionYear,

            'sales' => $salesYear,

            'revenue' => $revenueYear,

            'cost' => $productionCostYear,

            'gross_profit' => $grossProfitYear,

            'net_profit' => $netProfitYear,

            'targets' => [

                'production' => $yearProductionTarget,

                'sales' => $yearSalesTarget,

                'revenue' => $yearRevenueTarget,

                'profit' => $yearProfitTarget,

            ],

            'production_trend' => $this->trend(
                $productionYear,
                $productionLastYear
            ),

            'sales_trend' => $this->trend(
                $salesYear,
                $salesLastYear
            ),

            'revenue_trend' => $this->trend(
                $revenueYear,
                $revenueLastYear
            ),

            'cost_trend' => $this->trend(
                $productionCostYear,
                $productionCostLastYear
            ),

            'gross_profit_trend' => $this->trend(
                $grossProfitYear,
                $grossProfitLastYear
            ),

            'net_profit_trend' => $this->trend(
                $netProfitYear,
                $netProfitLastYear
            ),

        ],

    ];
}
    private function trend($current, $previous): array
    {
        $change = $current - $previous;

        $percent = $previous > 0
            ? ($change / $previous) * 100
            : ($current > 0 ? 100 : 0);

        $arrow =
            $percent > 0 ? '▲'
            : ($percent < 0 ? '▼' : '➡');

        $color =
            $percent > 0 ? '#16a34a'
            : ($percent < 0 ? '#dc2626' : '#64748b');

        $rating =
            $percent >= 20
                ? '🟢 Excellent'
                : ($percent >= 0
                    ? '🟡 Normal'
                    : '🔴 Needs Attention');

        return [

            'change' => round($change),

            'percent' => round($percent,1),

            'arrow' => $arrow,

            'color' => $color,

            'rating' => $rating,

        ];
    }
}
