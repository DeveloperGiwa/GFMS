<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function index(DashboardService $dashboard)
    {
        $data = $dashboard->data();

        return view('dashboard', $data);
        //dd($dashboard->data()['dashboardProducts'][0]);
    }
}
