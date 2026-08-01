<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Production;
use App\Services\ReportExportService;

class ProductionReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Production::with('product');

        $filter = $request->get('filter','this_month');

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
                    now()->endOfWeek()
                ]);

                break;

            case 'last_week':

                $query->whereBetween('production_date', [
                    now()->subWeek()->startOfWeek(),
                    now()->subWeek()->endOfWeek()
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

                if($request->filled('from')){
                    $query->whereDate('production_date','>=',$request->from);
                }

                if($request->filled('to')){
                    $query->whereDate('production_date','<=',$request->to);
                }

                break;
        }

        $productions = $query
            ->latest('production_date')
            ->get();

        $todayProduction = Production::whereDate('production_date',today())->sum('quantity');

        $weekProduction = Production::whereBetween('production_date',[
            now()->startOfWeek(),
            now()->endOfWeek()
        ])->sum('quantity');

        $monthProduction = Production::whereMonth('production_date',now()->month)
            ->whereYear('production_date',now()->year)
            ->sum('quantity');

        $yearProduction = Production::whereYear('production_date',now()->year)
            ->sum('quantity');

        $totalProduction = Production::sum('quantity');

        $summary = Production::selectRaw('product_id,SUM(quantity) total')
            ->groupBy('product_id')
            ->with('product')
            ->orderByDesc('total')
            ->get();

        return view('reports.production',compact(

            'productions',

            'summary',

            'todayProduction',

            'weekProduction',

            'monthProduction',

            'yearProduction',

            'totalProduction',

            'filter'

        ));
    }

public function exportCsv(Request $request)
{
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
                now()->endOfWeek()
            ]);
            break;

        case 'last_week':
            $query->whereBetween('production_date', [
                now()->subWeek()->startOfWeek(),
                now()->subWeek()->endOfWeek()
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
                $query->whereDate('production_date', '>=', $request->from);
            }

            if ($request->filled('to')) {
                $query->whereDate('production_date', '<=', $request->to);
            }

            break;
    }

    $productions = $query
        ->latest('production_date')
        ->get();

    $rows = [];

    foreach ($productions as $production) {

        $rows[] = [

            $production->production_date,

            $production->product->name ?? '',

            $production->quantity,

            $production->product->unit ?? '',

            $production->notes,

        ];
    }

    return ReportExportService::csv(

        'production-report',

        [

            'Date',

            'Product',

            'Quantity',

            'Unit',

            'Notes'

        ],

        $rows

    );
}
}
