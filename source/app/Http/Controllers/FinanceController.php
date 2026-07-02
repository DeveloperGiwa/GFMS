<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpenseCategory;

class FinanceController extends Controller
{
    //expense page
    public function expenses()
{
    return view('finance.expenses', [
        'expenses' => Expense::latest()->get(),
        'categories' => ExpenseCategory::all(),
        'total' => Expense::sum('amount')
    ]);
}

    //Store exepense
    public function storeExpense(Request $request)
{
    $request->validate([
        'expense_date' => 'required',
        'expense_category_id' => 'required',
        'amount' => 'required',
    ]);

    Expense::create([
        'expense_date' => $request->expense_date,
        'expense_category_id' => $request->expense_category_id,
        'description' => $request->description,
        'amount' => $request->amount,
        'payment_method' => $request->payment_method,
    ]);

    return back()->with('success', 'Expense added successfully');
}



}
