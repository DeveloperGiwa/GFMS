<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Product;

class ExpenseController extends Controller
{
public function index(Request $request)
{
    $products = Product::orderBy('name')->get();

    $filter = $request->get('period', 'this_month');

    $query = Expense::with('category');

    // ==========================
    // CUSTOM DATE FILTER
    // ==========================

    if ($request->filled('from') && $request->filled('to')) {

        $filter = 'custom';

        $query->whereBetween('expense_date', [
            $request->from,
            $request->to
        ]);

    } else {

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

                $query->whereYear('expense_date', now()->subMonth()->year)
                      ->whereMonth('expense_date', now()->subMonth()->month);

                break;

            case 'this_year':

                $query->whereYear('expense_date', now()->year);

                break;

            default:

                $query->whereYear('expense_date', now()->year)
                      ->whereMonth('expense_date', now()->month);

        }

    }

    $expenses = $query
        ->orderByDesc('expense_date')
        ->get();

    $categories = ExpenseCategory::where('active', true)
    ->orderBy('name')
    ->get();

    // ==========================
    // SUMMARY (Filtered Period)
    // ==========================

    $total = $expenses->sum('amount');

    $today = Expense::whereDate('expense_date', today())
        ->sum('amount');

    $month = Expense::whereYear('expense_date', now()->year)
        ->whereMonth('expense_date', now()->month)
        ->sum('amount');

    $year = Expense::whereYear('expense_date', now()->year)
        ->sum('amount');

    // ==========================
    // CATEGORY TOTALS
    // ==========================

    $categoryTotals = $categories->map(function ($category) use ($expenses) {

        $category->total = $expenses
            ->where('expense_category_id', $category->id)
            ->sum('amount');

        return $category;

    });

    return view('finance.expenses', compact(
        'expenses',
        'categories',
        'products',
        'total',
        'today',
        'month',
        'year',
        'categoryTotals',
        'filter'
));
}

    public function store(Request $request)
    {
        $request->validate([

            'expense_date' => 'required|date',

            'expense_category_id' => 'required|exists:expense_categories,id',

            'product_id' => 'nullable|exists:products,id',

            'amount' => 'required|numeric|min:0',

            'description' => 'nullable|string',

            'payment_method' => 'nullable|string',

            'production_equivalent' => 'nullable|numeric',

        ]);

        Expense::create($request->all());

        return redirect()
            ->back()
            ->with('success', 'Expense added successfully.');
    }
}
