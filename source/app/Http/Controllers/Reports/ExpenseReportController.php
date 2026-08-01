<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expense;
use App\Services\ReportExportService;

class ExpenseReportController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'this_month');

        $query = Expense::with('category');

        switch ($filter) {

            case 'today':
                $query->whereDate('expense_date', today());
                break;

            case 'yesterday':
                $query->whereDate('expense_date', today()->subDay());
                break;

            case 'this_week':
                $query->whereBetween('expense_date', [
                    now()->startOfWeek(),
                    now()->endOfWeek(),
                ]);
                break;

            case 'last_week':
                $query->whereBetween('expense_date', [
                    now()->subWeek()->startOfWeek(),
                    now()->subWeek()->endOfWeek(),
                ]);
                break;

            case 'last_month':
                $query->whereMonth('expense_date', now()->subMonth()->month)
                      ->whereYear('expense_date', now()->subMonth()->year);
                break;

            case 'this_year':
                $query->whereYear('expense_date', now()->year);
                break;

            case 'custom':

                if ($request->filled('from')) {
                    $query->whereDate('expense_date', '>=', $request->from);
                }

                if ($request->filled('to')) {
                    $query->whereDate('expense_date', '<=', $request->to);
                }

                break;

            default:

                $query->whereMonth('expense_date', now()->month)
                      ->whereYear('expense_date', now()->year);

        }

        $expenses = $query
            ->latest('expense_date')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | KPIs
        |--------------------------------------------------------------------------
        */

        $todayExpense = Expense::whereDate('expense_date', today())
            ->sum('amount');

        $monthExpense = Expense::whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');

        $productionExpense = Expense::whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->whereHas('category', function ($q) {
                $q->where('type', 'production');
            })
            ->sum('amount');

        $monthlyExpense = Expense::whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->whereHas('category', function ($q) {
                $q->where('type', 'monthly');
            })
            ->sum('amount');

        /*
        |--------------------------------------------------------------------------
        | CATEGORY SUMMARY
        |--------------------------------------------------------------------------
        */

        $categorySummary = $expenses
            ->groupBy('category.name')
            ->map(function ($rows) {

                return [

                    'count' => $rows->count(),

                    'amount' => $rows->sum('amount')

                ];

            });

        return view('reports.expenses', compact(

            'expenses',

            'todayExpense',

            'monthExpense',

            'productionExpense',

            'monthlyExpense',

            'categorySummary',

            'filter'

        ));
    }

    public function exportCsv(Request $request)
{
    $query = Expense::with('category');

    $filter = $request->get('filter', 'this_month');

    switch ($filter) {

        case 'today':
            $query->whereDate('expense_date', today());
            break;

        case 'yesterday':
            $query->whereDate('expense_date', today()->subDay());
            break;

        case 'this_week':
            $query->whereBetween('expense_date', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ]);
            break;

        case 'last_week':
            $query->whereBetween('expense_date', [
                now()->subWeek()->startOfWeek(),
                now()->subWeek()->endOfWeek()
            ]);
            break;

        case 'last_month':
            $query->whereMonth('expense_date', now()->subMonth()->month)
                  ->whereYear('expense_date', now()->subMonth()->year);
            break;

        case 'this_year':
            $query->whereYear('expense_date', now()->year);
            break;

        case 'custom':
            if ($request->filled('from')) {
                $query->whereDate('expense_date', '>=', $request->from);
            }

            if ($request->filled('to')) {
                $query->whereDate('expense_date', '<=', $request->to);
            }
            break;

        default:
            $query->whereMonth('expense_date', now()->month)
                  ->whereYear('expense_date', now()->year);
    }

    $rows = [];

    foreach ($query->latest('expense_date')->get() as $expense) {

        $rows[] = [
            $expense->expense_date,
            $expense->category->name ?? '',
            $expense->amount,
            $expense->description,
        ];
    }

    return ReportExportService::csv(
        'expense-report',
        ['Date','Category','Amount','Description'],
        $rows
    );
}
}
