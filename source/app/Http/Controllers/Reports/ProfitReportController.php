<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Expense;
use App\Models\Production;
use App\Services\ReportExportService;

class ProfitReportController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'this_month');

        $salesQuery = Sale::query();
        $expenseQuery = Expense::query();
        $productionQuery = Production::query();

        switch ($filter) {

            case 'today':

                $salesQuery->whereDate('sales_date', today());
                $expenseQuery->whereDate('expense_date', today());
                $productionQuery->whereDate('production_date', today());

            break;

            case 'yesterday':

                $salesQuery->whereDate('sales_date', today()->subDay());
                $expenseQuery->whereDate('expense_date', today()->subDay());
                $productionQuery->whereDate('production_date', today()->subDay());

            break;

            case 'this_week':

                $salesQuery->whereBetween('sales_date', [now()->startOfWeek(), now()->endOfWeek()]);
                $expenseQuery->whereBetween('expense_date', [now()->startOfWeek(), now()->endOfWeek()]);
                $productionQuery->whereBetween('production_date', [now()->startOfWeek(), now()->endOfWeek()]);

            break;

            case 'last_week':

                $salesQuery->whereBetween('sales_date', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()]);
                $expenseQuery->whereBetween('expense_date', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()]);
                $productionQuery->whereBetween('production_date', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()]);

            break;

            case 'last_month':

                $salesQuery->whereMonth('sales_date', now()->subMonth()->month)
                           ->whereYear('sales_date', now()->subMonth()->year);

                $expenseQuery->whereMonth('expense_date', now()->subMonth()->month)
                             ->whereYear('expense_date', now()->subMonth()->year);

                $productionQuery->whereMonth('production_date', now()->subMonth()->month)
                                ->whereYear('production_date', now()->subMonth()->year);

            break;

            case 'this_year':

                $salesQuery->whereYear('sales_date', now()->year);
                $expenseQuery->whereYear('expense_date', now()->year);
                $productionQuery->whereYear('production_date', now()->year);

            break;

            case 'custom':

                if ($request->filled('from') && $request->filled('to')) {

                    $salesQuery->whereBetween('sales_date', [$request->from, $request->to]);

                    $expenseQuery->whereBetween('expense_date', [$request->from, $request->to]);

                    $productionQuery->whereBetween('production_date', [$request->from, $request->to]);
                }

            break;

            default:

                $salesQuery->whereMonth('sales_date', now()->month)
                           ->whereYear('sales_date', now()->year);

                $expenseQuery->whereMonth('expense_date', now()->month)
                             ->whereYear('expense_date', now()->year);

                $productionQuery->whereMonth('production_date', now()->month)
                                ->whereYear('production_date', now()->year);
        }

        /*
        |--------------------------------------------------------------------------
        | FINANCIALS
        |--------------------------------------------------------------------------
        */

        $revenue = $salesQuery->sum('total_amount');

        $productionCost = (clone $expenseQuery)
            ->whereHas('category', function ($q) {
                $q->where('type', 'production');
            })
            ->sum('amount');

        $operatingExpenses = (clone $expenseQuery)
            ->whereHas('category', function ($q) {
                $q->where('type', 'monthly');
            })
            ->sum('amount');

        $totalExpenses = $productionCost + $operatingExpenses;

        $grossProfit = $revenue - $productionCost;

        $netProfit = $grossProfit - $operatingExpenses;

        $bagsProduced = $productionQuery->sum('quantity');

        $bagsSold = $salesQuery->sum('bags_sold');

        $costPerBag = $bagsProduced > 0
            ? $productionCost / $bagsProduced
            : 0;

        $revenuePerBag = $bagsSold > 0
            ? $revenue / $bagsSold
            : 0;

        $grossProfitMargin = $revenue > 0
            ? ($grossProfit / $revenue) * 100
            : 0;

        $netProfitMargin = $revenue > 0
            ? ($netProfit / $revenue) * 100
            : 0;

        return view('reports.profit', compact(

            'filter',

            'revenue',

            'productionCost',

            'operatingExpenses',

            'totalExpenses',

            'grossProfit',

            'netProfit',

            'costPerBag',

            'revenuePerBag',

            'grossProfitMargin',

            'netProfitMargin',

            'bagsProduced',

            'bagsSold'

        ));
    }

public function exportCsv(Request $request)
{
    $filter = $request->get('filter', 'this_month');

    $salesQuery = Sale::query();
    $expenseQuery = Expense::query();
    $productionQuery = Production::query();

    switch ($filter) {

        case 'today':
            $salesQuery->whereDate('sales_date', today());
            $expenseQuery->whereDate('expense_date', today());
            $productionQuery->whereDate('production_date', today());
            break;

        case 'yesterday':
            $salesQuery->whereDate('sales_date', today()->subDay());
            $expenseQuery->whereDate('expense_date', today()->subDay());
            $productionQuery->whereDate('production_date', today()->subDay());
            break;

        case 'this_week':
            $salesQuery->whereBetween('sales_date',[now()->startOfWeek(),now()->endOfWeek()]);
            $expenseQuery->whereBetween('expense_date',[now()->startOfWeek(),now()->endOfWeek()]);
            $productionQuery->whereBetween('production_date',[now()->startOfWeek(),now()->endOfWeek()]);
            break;

        case 'last_week':
            $salesQuery->whereBetween('sales_date',[now()->subWeek()->startOfWeek(),now()->subWeek()->endOfWeek()]);
            $expenseQuery->whereBetween('expense_date',[now()->subWeek()->startOfWeek(),now()->subWeek()->endOfWeek()]);
            $productionQuery->whereBetween('production_date',[now()->subWeek()->startOfWeek(),now()->subWeek()->endOfWeek()]);
            break;

        case 'last_month':
            $salesQuery->whereMonth('sales_date', now()->subMonth()->month)
                       ->whereYear('sales_date', now()->subMonth()->year);

            $expenseQuery->whereMonth('expense_date', now()->subMonth()->month)
                         ->whereYear('expense_date', now()->subMonth()->year);

            $productionQuery->whereMonth('production_date', now()->subMonth()->month)
                            ->whereYear('production_date', now()->subMonth()->year);
            break;

        case 'this_year':
            $salesQuery->whereYear('sales_date', now()->year);
            $expenseQuery->whereYear('expense_date', now()->year);
            $productionQuery->whereYear('production_date', now()->year);
            break;

        case 'custom':
            if ($request->filled('from') && $request->filled('to')) {

                $salesQuery->whereBetween('sales_date', [$request->from,$request->to]);

                $expenseQuery->whereBetween('expense_date', [$request->from,$request->to]);

                $productionQuery->whereBetween('production_date', [$request->from,$request->to]);
            }
            break;

        default:
            $salesQuery->whereMonth('sales_date', now()->month)
                       ->whereYear('sales_date', now()->year);

            $expenseQuery->whereMonth('expense_date', now()->month)
                         ->whereYear('expense_date', now()->year);

            $productionQuery->whereMonth('production_date', now()->month)
                            ->whereYear('production_date', now()->year);
    }

    $revenue = $salesQuery->sum('total_amount');

    $productionCost = (clone $expenseQuery)
        ->whereHas('category', function ($q) {
            $q->where('type', 'production');
        })
        ->sum('amount');

    $operatingExpenses = (clone $expenseQuery)
        ->whereHas('category', function ($q) {
            $q->where('type', 'monthly');
        })
        ->sum('amount');

    $totalExpenses = $productionCost + $operatingExpenses;

    $grossProfit = $revenue - $productionCost;
    $netProfit = $grossProfit - $operatingExpenses;

    return ReportExportService::csv(
        'profit-report',
        [
            'Revenue',
            'Production Cost',
            'Operating Expenses',
            'Total Expenses',
            'Gross Profit',
            'Net Profit'
        ],
        [[
            $revenue,
            $productionCost,
            $operatingExpenses,
            $totalExpenses,
            $grossProfit,
            $netProfit
        ]]
    );
}
}
