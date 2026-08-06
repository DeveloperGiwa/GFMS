<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;

class InventoryHistoryController extends Controller
{
    public function index()
    {
        /*
        |--------------------------------------------------------------------------
        | Current Inventory
        |--------------------------------------------------------------------------
        */

        $products = Product::where('is_active',1)
            ->orderBy('name')
            ->get();

        foreach ($products as $product) {

            $product->stock = StockService::stock($product);

        }

        /*
        |--------------------------------------------------------------------------
        | Inventory Summary
        |--------------------------------------------------------------------------
        */

        $totalStock = StockService::totalStock();

        $totalProducts = $products->count();

        $lowStock = StockService::lowStock()->count();

        /*
        |--------------------------------------------------------------------------
        | Inventory Movement History
        |--------------------------------------------------------------------------
        */

        $movements = StockMovement::with('product')
            ->latest()
            ->paginate(20);

        /*
        |--------------------------------------------------------------------------
        | Running Balance
        |--------------------------------------------------------------------------
        */

        $running = StockMovement::sum('in_qty')
                 - StockMovement::sum('out_qty');

        foreach($movements as $movement){

            $movement->balance = $running;

            $running += $movement->out_qty;

            $running -= $movement->in_qty;
        }

        return view(
            'inventory.history',
            compact(
                'products',
                'movements',
                'totalStock',
                'totalProducts',
                'lowStock'
            )
        );
    }
}
