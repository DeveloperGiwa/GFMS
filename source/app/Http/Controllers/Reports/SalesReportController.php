<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use App\Services\ReportExportService;

class SalesReportController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | FILTER
        |--------------------------------------------------------------------------
        */

        $query = Sale::with('product');

        $filter = $request->get('filter','this_month');

        switch($filter){

            case 'today':

                $query->whereDate('sales_date',today());

            break;

            case 'yesterday':

                $query->whereDate('sales_date',today()->subDay());

            break;

            case 'this_week':

                $query->whereBetween('sales_date',[
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ]);

            break;

            case 'last_week':

                $query->whereBetween('sales_date',[
                    now()->subWeek()->startOfWeek(),
                    now()->subWeek()->endOfWeek()
                ]);

            break;

            case 'this_month':

                $query->whereMonth('sales_date',now()->month)
                      ->whereYear('sales_date',now()->year);

            break;

            case 'last_month':

                $query->whereMonth('sales_date',now()->subMonth()->month)
                      ->whereYear('sales_date',now()->subMonth()->year);

            break;

            case 'this_year':

                $query->whereYear('sales_date',now()->year);

            break;

            case 'custom':

                if($request->filled('from')){
                    $query->whereDate('sales_date','>=',$request->from);
                }

                if($request->filled('to')){
                    $query->whereDate('sales_date','<=',$request->to);
                }

            break;

        }

        $sales = $query
            ->latest('sales_date')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | KPI
        |--------------------------------------------------------------------------
        */

        $todaySales = Sale::whereDate('sales_date',today())
            ->sum('bags_sold');

        $todayRevenue = Sale::whereDate('sales_date',today())
            ->sum('total_amount');

        $monthSales = Sale::whereMonth('sales_date',now()->month)
            ->whereYear('sales_date',now()->year)
            ->sum('bags_sold');

        $monthRevenue = Sale::whereMonth('sales_date',now()->month)
            ->whereYear('sales_date',now()->year)
            ->sum('total_amount');

        $customers = Sale::whereMonth('sales_date',now()->month)
            ->whereYear('sales_date',now()->year)
            ->distinct('customer_name')
            ->count('customer_name');

        $averagePrice = Sale::whereMonth('sales_date',now()->month)
            ->whereYear('sales_date',now()->year)
            ->avg('price_per_bag');

        /*
        |--------------------------------------------------------------------------
        | SUMMARY
        |--------------------------------------------------------------------------
        */

        $summary = Sale::selectRaw('product_id,
                    SUM(bags_sold) as bags,
                    SUM(total_amount) as revenue')
            ->groupBy('product_id')
            ->with('product')
            ->get();

        return view('reports.sales',compact(

            'sales',

            'summary',

            'todaySales',

            'todayRevenue',

            'monthSales',

            'monthRevenue',

            'customers',

            'averagePrice',

            'filter'

        ));
    }
public function exportCsv(Request $request)
{
    $query = Sale::with('product');

    $filter = $request->get('filter', 'this_month');

    switch ($filter) {

        case 'today':
            $query->whereDate('sales_date', today());
            break;

        case 'yesterday':
            $query->whereDate('sales_date', today()->subDay());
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

        case 'this_month':
            $query->whereMonth('sales_date', now()->month)
                  ->whereYear('sales_date', now()->year);
            break;

        case 'last_month':
            $query->whereMonth('sales_date', now()->subMonth()->month)
                  ->whereYear('sales_date', now()->subMonth()->year);
            break;

        case 'this_year':
            $query->whereYear('sales_date', now()->year);
            break;

        case 'custom':

            if ($request->filled('from')) {
                $query->whereDate('sales_date', '>=', $request->from);
            }

            if ($request->filled('to')) {
                $query->whereDate('sales_date', '<=', $request->to);
            }

            break;
    }

    $sales = $query
        ->latest('sales_date')
        ->get();

    $rows = [];

    foreach ($sales as $sale) {

        $rows[] = [

            $sale->sales_date,

            $sale->customer_name,

            $sale->product->name ?? '',

            $sale->bags_sold,

            $sale->price_per_bag,

            $sale->total_amount,

        ];
    }

    return ReportExportService::csv(

        'sales-report',

        [

            'Date',

            'Customer',

            'Product',

            'Bags Sold',

            'Price Per Bag',

            'Total Amount'

        ],

        $rows

    );
}

}
