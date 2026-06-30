<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Production;

class ProductionController extends Controller
{
    // Show form + list
    public function index()
    {
        $productions = Production::orderBy('production_date', 'desc')->get();

        return view('production.index', compact('productions'));
    }

    // Save production
    public function store(Request $request)
    {
        \App\Models\StockMovement::create([
    'type' => 'production',
    'reference' => 'PROD-' . time(),
    'in_qty' => $request->bags_produced,
    'out_qty' => 0,
]);
        $request->validate([
            'production_date' => 'required|date',
            'bags_produced' => 'required|integer',
            'damaged_bags' => 'nullable|integer',
            'machine' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        Production::create($request->all());

        return redirect()->back()->with('success', 'Production saved successfully');
    }
}
