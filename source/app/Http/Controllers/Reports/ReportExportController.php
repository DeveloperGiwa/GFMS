<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportExportController extends Controller
{
    public function print(Request $request)
    {
        return view('reports.print', [
            'title' => $request->title ?? 'Report',
        ]);
    }

    public function pdf(Request $request)
    {

    }

    public function excel(Request $request)
    {

    }
}
