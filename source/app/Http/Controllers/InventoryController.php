<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Services\StockService;

class InventoryController extends Controller
{
    public function index()
    {
        $items = Inventory::with('product')
            ->orderBy('product_id')
            ->get();

        foreach ($items as $item) {
            if ($item->product) {
                $item->current_stock = StockService::stock($item->product);
            }
        }

        $totalProducts = $items->count();

        $totalStock = StockService::totalStock();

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
