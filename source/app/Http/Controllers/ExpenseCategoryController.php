<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
{
    public function index()
    {
        $categories = ExpenseCategory::latest()->get();
        $total = ExpenseCategory::count();

        $production = ExpenseCategory::where('type', 'production')->count();

        $monthly = ExpenseCategory::where('type', 'monthly')->count();

        $active = ExpenseCategory::where('active', true)->count();

        return view('finance.expense_categories', compact(
            'categories',
            'total',
            'production',
            'monthly',
            'active'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|string|max:255|unique:expense_categories,name',

            'type' => 'required|in:production,monthly',

        ]);

        ExpenseCategory::create([

            'name' => $request->name,

            'type' => $request->type,

            'active' => true,

        ]);

        return back()->with('success', 'Category created successfully.');
    }

    public function edit(ExpenseCategory $expenseCategory)
    {
        return view('finance.edit_category', compact('expenseCategory'));
    }

    public function update(Request $request, ExpenseCategory $expenseCategory)
    {
        $request->validate([

            'name' => 'required|string|max:255|unique:expense_categories,name,' . $expenseCategory->id,

            'type' => 'required|in:production,monthly',

        ]);

        $expenseCategory->update([

            'name' => $request->name,

            'type' => $request->type,

        ]);

        return redirect()
            ->route('expense-categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function toggle(ExpenseCategory $expenseCategory)
    {
        $expenseCategory->active = !$expenseCategory->active;

        $expenseCategory->save();

        return back()->with('success', 'Category status updated.');
    }
}
