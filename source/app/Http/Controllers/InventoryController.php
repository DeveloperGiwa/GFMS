<?php

namespace App\Http\Controllers;

use App\Models\Inventory;

class InventoryController extends Controller
{
    public function index()
    {
        $items = Inventory::with('product')
            ->orderBy('product_id')
            ->get();

        $totalProducts = $items->count();

        $totalStock = $items->sum('current_stock');

        $activeProducts = $items->filter(function ($item) {
            return $item->product && $item->product->is_active;
        })->count();

        $lowStock = $items->filter(function ($item) {
            return $item->current_stock <= $item->minimum_stock;
        })->count();

        return view('inventory.index', compact(

            'items',

            'totalProducts',

            'totalStock',

            'activeProducts',

            'lowStock'

        ));
    }
}
