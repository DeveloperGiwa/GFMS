<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Production;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;

class ProductionController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | FILTER
        |--------------------------------------------------------------------------
        */

        $query = Production::with('product');

        $filter = $request->get('filter', 'this_month');

        switch ($filter) {

            case 'today':
                $query->whereDate('production_date', today());
                break;

            case 'yesterday':
                $query->whereDate('production_date', today()->subDay());
                break;

            case 'this_week':
                $query->whereBetween('production_date', [
                    now()->startOfWeek(),
                    now()->endOfWeek(),
                ]);
                break;

            case 'last_week':
                $query->whereBetween('production_date', [
                    now()->subWeek()->startOfWeek(),
                    now()->subWeek()->endOfWeek(),
                ]);
                break;

            case 'this_month':
                $query->whereMonth('production_date', now()->month)
                      ->whereYear('production_date', now()->year);
                break;

            case 'last_month':
                $query->whereMonth('production_date', now()->subMonth()->month)
                      ->whereYear('production_date', now()->subMonth()->year);
                break;

            case 'this_year':
                $query->whereYear('production_date', now()->year);
                break;

            case 'custom':

                if ($request->filled('from')) {
                    $query->whereDate(
                        'production_date',
                        '>=',
                        $request->from
                    );
                }

                if ($request->filled('to')) {
                    $query->whereDate(
                        'production_date',
                        '<=',
                        $request->to
                    );
                }

                break;
        }

        $productions = $query
            ->latest('production_date')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | KPI
        |--------------------------------------------------------------------------
        */

        $todayProduction = Production::whereDate(
            'production_date',
            today()
        )->sum('quantity');

        $monthProduction = Production::whereMonth(
            'production_date',
            now()->month
        )
        ->whereYear(
            'production_date',
            now()->year
        )
        ->sum('quantity');

        $productsProduced = Production::whereMonth(
            'production_date',
            now()->month
        )
        ->whereYear(
            'production_date',
            now()->year
        )
        ->distinct('product_id')
        ->count('product_id');

        /*
        |--------------------------------------------------------------------------
        | STOCK
        |--------------------------------------------------------------------------
        |
        | StockMovement is the single source of truth.
        |
        */

        $stock = StockService::totalStock();

        /*
        |--------------------------------------------------------------------------
        | SUMMARY
        |--------------------------------------------------------------------------
        */

        $summaryQuery = clone $query;
        $summary = $summaryQuery
            ->selectRaw('product_id, SUM(quantity) as total')
            ->groupBy('product_id')
            ->with('product')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | PRODUCTS
        |--------------------------------------------------------------------------
        */

        $products = Product::where('is_active', 1)
            ->orderBy('name')
            ->get();

        return view(
            'production.index',
            compact(
                'productions',
                'products',
                'summary',
                'todayProduction',
                'monthProduction',
                'productsProduced',
                'stock',
                'filter'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([

            'production_date' => 'required|date',

            'product_id' => 'required|exists:products,id',

            'quantity' => 'required|integer|min:1',

            'notes' => 'nullable|string',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Create Production
        |--------------------------------------------------------------------------
        */

        $production = Production::create([

            'production_date' => $request->production_date,

            'product_id' => $request->product_id,

            'quantity' => $request->quantity,

            'bags_produced' => $request->quantity,

            'notes' => $request->notes,

        ]);

        /*
        |--------------------------------------------------------------------------
        | Create Stock Movement
        |--------------------------------------------------------------------------
        |
        | Production adds stock.
        |
        */

        StockMovement::create([

            'type' => 'production',

            'reference' => 'PROD-' . $production->id,

            'production_id' => $production->id,

            'product_id' => $production->product_id,

            'in_qty' => $production->quantity,

            'out_qty' => 0,

        ]);

        return back()->with(
            'success',
            'Production recorded successfully.'
        );
    }
}
