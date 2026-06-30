<?php

namespace App\Http\Controllers;

use App\Models\Production;

class DashboardController extends Controller
{
    public function index()
    {
        $todayProduction = Production::whereDate('production_date', today())->sum('bags_produced');

        $totalProduction = Production::sum('bags_produced');

        return view('dashboard', [
            'todayProduction' => $todayProduction,
            'totalProduction' => $totalProduction,
        ]);
    }
}
