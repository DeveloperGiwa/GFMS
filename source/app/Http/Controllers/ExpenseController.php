<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('category')->latest()->get();
        $categories = ExpenseCategory::all();
        $total = Expense::sum('amount');

        return view('finance.expenses', compact(
            'expenses',
            'categories',
            'total'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'expense_date' => 'required',
            'expense_category_id' => 'required',
            'amount' => 'required'
        ]);

        Expense::create($request->all());

        return redirect()->back()->with('success', 'Expense added successfully');
    }
}
