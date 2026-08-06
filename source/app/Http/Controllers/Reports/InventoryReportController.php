<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Production;
use App\Models\Sale;
use App\Services\StockService;
use App\Services\ReportExportService;

class InventoryReportController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->get('filter', 'this_month');

        /*
        |--------------------------------------------------------------------------
        | FILTERED QUERIES
        |--------------------------------------------------------------------------
        */

        $productionQuery = Production::query();
        $salesQuery = Sale::query();

        switch ($filter) {

            case 'today':

                $productionQuery->whereDate('production_date', today());
                $salesQuery->whereDate('sales_date', today());

            break;

            case 'yesterday':

                $productionQuery->whereDate('production_date', today()->subDay());
                $salesQuery->whereDate('sales_date', today()->subDay());

            break;

            case 'this_week':

                $productionQuery->whereBetween('production_date', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ]);

                $salesQuery->whereBetween('sales_date', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ]);

            break;

            case 'last_week':

                $productionQuery->whereBetween('production_date', [
                    now()->subWeek()->startOfWeek(),
                    now()->subWeek()->endOfWeek()
                ]);

                $salesQuery->whereBetween('sales_date', [
                    now()->subWeek()->startOfWeek(),
                    now()->subWeek()->endOfWeek()
                ]);

            break;

            case 'last_month':

                $productionQuery
                    ->whereMonth('production_date', now()->subMonth()->month)
                    ->whereYear('production_date', now()->subMonth()->year);

                $salesQuery
                    ->whereMonth('sales_date', now()->subMonth()->month)
                    ->whereYear('sales_date', now()->subMonth()->year);

            break;

            case 'this_year':

                $productionQuery->whereYear('production_date', now()->year);
                $salesQuery->whereYear('sales_date', now()->year);

            break;

            case 'custom':

                if ($request->filled('from') && $request->filled('to')) {

                    $productionQuery->whereBetween('production_date', [
                        $request->from,
                        $request->to
                    ]);

                    $salesQuery->whereBetween('sales_date', [
                        $request->from,
                        $request->to
                    ]);
                }

            break;

            default:

                $productionQuery
                    ->whereMonth('production_date', now()->month)
                    ->whereYear('production_date', now()->year);

                $salesQuery
                    ->whereMonth('sales_date', now()->month)
                    ->whereYear('sales_date', now()->year);
        }

        /*
        |--------------------------------------------------------------------------
        | KPI
        |--------------------------------------------------------------------------
        */

        $products = Product::where('is_active', 1)
            ->orderBy('name')
            ->get();

        $totalStock = StockService::totalStock();

        $produced = $productionQuery->sum('quantity');

        $sold = $salesQuery->sum('bags_sold');

        /*
        |--------------------------------------------------------------------------
        | PRODUCT STOCK
        |--------------------------------------------------------------------------
        */

        $productStocks = [];

        foreach ($products as $product) {

            $productStocks[] = [

                'product' => $product,

                'stock' => StockService::stock($product)

            ];

        }

        /*
        |--------------------------------------------------------------------------
        | LOW STOCK
        |--------------------------------------------------------------------------
        */

        $lowStocks = collect($productStocks)
            ->filter(function ($row) {

                return $row['stock'] <= 50;

            });

        return view('reports.inventory', compact(

            'filter',

            'products',

            'productStocks',

            'totalStock',

            'produced',

            'sold',

            'lowStocks'

        ));
    }

    public function exportCsv()
{
    $products = Product::where('is_active',1)->orderBy('name')->get();

    $rows = [];

    foreach ($products as $product){

        $rows[] = [

            $product->name,

            StockService::stock($product),

            $product->unit,

        ];

    }

    return ReportExportService::csv(

        'inventory-report',

        ['Product','Current Stock','Unit'],

        $rows

    );
}
}

