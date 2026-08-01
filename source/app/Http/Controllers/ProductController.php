<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        $total = Product::count();

        $units = Product::distinct('unit')->count('unit');

        $active = Product::where('active', true)->count();

        $inactive = Product::where('active', false)->count();

        return view('products.index', compact(
            'products',
            'total',
            'units',
            'active',
            'inactive'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([

            'name' => 'required|string|max:255|unique:products,name',

            'unit' => 'required|string|max:50',

            'selling_price' => 'required|numeric|min:0',

        ]);

        $product = Product::create([

            'name' => $request->name,

            'unit' => $request->unit,

            'selling_price' => $request->selling_price,

            'active' => true,

        ]);

        $product->inventory()->create([

            'current_stock' => 0,

            'minimum_stock' => 0,

        ]);

        return back()->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([

            'name' => 'required|string|max:255|unique:products,name,' . $product->id,

            'unit' => 'required|string|max:50',

            'selling_price' => 'required|numeric|min:0',

        ]);

        $product->update([

            'name' => $request->name,

            'unit' => $request->unit,

            'selling_price' => $request->selling_price,

        ]);

        return back()->with('success', 'Product updated successfully.');
    }

    public function toggle(Product $product)
    {
        $product->active = !$product->active;

        $product->save();

        return back()->with(
            'success',
            'Product status updated successfully.'
        );
    }
}
