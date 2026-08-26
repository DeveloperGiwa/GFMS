<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('period', 'this_month');

        $query = Sale::with('product');

        switch ($filter) {

            case 'today':
                $query->whereDate('sales_date', today());
                break;

            case 'yesterday':
                $query->whereDate(
                    'sales_date',
                    today()->subDay()
                );
                break;

            case 'this_week':
                $query->whereBetween('sales_date', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ]);
                break;

            case 'last_week':
                $query->whereBetween('sales_date', [
                    now()->subWeek()->startOfWeek(),
                    now()->subWeek()->endOfWeek()
                ]);
                break;

            case 'last_month':
                $query->whereMonth(
                    'sales_date',
                    now()->subMonth()->month
                )
                ->whereYear(
                    'sales_date',
                    now()->subMonth()->year
                );
                break;

            case 'this_year':
                $query->whereYear(
                    'sales_date',
                    now()->year
                );
                break;

            case 'custom':

                if ($request->filled('from') && $request->filled('to')) {

                    $query->whereBetween('sales_date', [
                        $request->from,
                        $request->to
                    ]);

                }

                break;

            default:
                $query->whereMonth(
                    'sales_date',
                    now()->month
                )
                ->whereYear(
                    'sales_date',
                    now()->year
                );
                break;
        }

        $sales = $query
            ->latest('sales_date')
            ->get();

        $products = Product::where('is_active', 1)
            ->orderBy('name')
            ->get();

        $salesToday = Sale::whereDate(
            'sales_date',
            today()
        )->sum('bags_sold');

        $revenueToday = Sale::whereDate(
            'sales_date',
            today()
        )->sum('total_amount');

        $salesMonth = Sale::whereMonth(
            'sales_date',
            now()->month
        )
        ->whereYear(
            'sales_date',
            now()->year
        )
        ->sum('bags_sold');

        $revenueMonth = Sale::whereMonth(
            'sales_date',
            now()->month
        )
        ->whereYear(
            'sales_date',
            now()->year
        )
        ->sum('total_amount');

        $customersToday = Sale::whereDate(
            'sales_date',
            today()
        )
        ->whereNotNull('customer_name')
        ->distinct('customer_name')
        ->count();

        $averagePrice = Sale::whereMonth(
            'sales_date',
            now()->month
        )
        ->whereYear(
            'sales_date',
            now()->year
        )
        ->avg('price_per_bag') ?? 0;

        /*
        |--------------------------------------------------------------------------
        | PRODUCT SUMMARY
        |--------------------------------------------------------------------------
        */

        $productSummary = $sales
            ->groupBy('product_id')
            ->map(function ($rows) {

                return [

                    'product' => $rows->first()->product->name,

                    'bags' => $rows->sum('bags_sold'),

                    'revenue' => $rows->sum('total_amount')

                ];

            });

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER SUMMARY
        |--------------------------------------------------------------------------
        */

        $customerSummary = $sales
            ->groupBy('customer_name')
            ->map(function ($rows) {

                return [

                    'bags' => $rows->sum('bags_sold'),

                    'revenue' => $rows->sum('total_amount')

                ];

            });

        return view(
            'sales.index',
            compact(
                'sales',
                'products',
                'salesToday',
                'revenueToday',
                'salesMonth',
                'revenueMonth',
                'customersToday',
                'averagePrice',
                'filter',
                'productSummary',
                'customerSummary'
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

            'sales_date' => 'required|date',

            'product_id' => 'required|exists:products,id',

            'bags_sold' => 'required|numeric|min:1',

            'price_per_bag' => 'required|numeric|min:0',

            'customer_name' => 'nullable|string|max:255',

            'payment_method' => 'nullable|string|max:100',

            'invoice_no' => 'nullable|string|max:100',

            'notes' => 'nullable|string',

        ]);

        /*
        |--------------------------------------------------------------------------
        | Calculate Available Stock
        |--------------------------------------------------------------------------
        |
        | Stock is now calculated from StockMovement.
        |
        */

        $product = Product::findOrFail(
            $request->product_id
        );

        $availableStock = StockService::stock($product);

        if ($availableStock < $request->bags_sold) {

            return back()->with(
                'error',
                'Insufficient stock. Available stock: ' .
                number_format($availableStock, 2)
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Create Sale
        |--------------------------------------------------------------------------
        */

        $sale = Sale::create([

            'sales_date' => $request->sales_date,

            'product_id' => $request->product_id,

            'bags_sold' => $request->bags_sold,

            'price_per_bag' => $request->price_per_bag,

            'total_amount' =>
                $request->bags_sold *
                $request->price_per_bag,

            'customer_name' => $request->customer_name,

            'payment_method' => $request->payment_method,

            'invoice_no' => $request->invoice_no,

            'notes' => $request->notes,

        ]);

        /*
        |--------------------------------------------------------------------------
        | Create Stock Movement
        |--------------------------------------------------------------------------
        |
        | Sale removes stock.
        |
        */

        StockMovement::create([

            'type' => 'sale',

            'reference' => 'SALE-' . $sale->id,

            'sale_id' => $sale->id,

            'product_id' => $sale->product_id,

            'in_qty' => 0,

            'out_qty' => $sale->bags_sold,

        ]);

        return back()->with(
            'success',
            'Sale recorded successfully.'
        );
    }
}
