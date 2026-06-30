<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::latest()->get();
        return view('sales.index', compact('sales'));
    }

    public function store(Request $request)
    {
        \App\Models\StockMovement::create([
    'type' => 'sale',
    'reference' => 'SALE-' . time(),
    'in_qty' => 0,
    'out_qty' => $request->bags_sold,
]);
        $request->validate([
            'sales_date' => 'required|date',
            'bags_sold' => 'required|integer',
            'price_per_bag' => 'required|numeric',
        ]);

        $total = $request->bags_sold * $request->price_per_bag;

        Sale::create([
            'sales_date' => $request->sales_date,
            'bags_sold' => $request->bags_sold,
            'price_per_bag' => $request->price_per_bag,
            'total_amount' => $total,
        ]);

        $stock = \App\Models\Stock::first();

if ($stock->quantity < $request->bags_sold) {
    return redirect()->back()->with('error', 'Not enough stock available');
}

$stock->quantity -= $request->bags_sold;
$stock->save();

        return redirect()->back()->with('success', 'Sale recorded');
    }
}
