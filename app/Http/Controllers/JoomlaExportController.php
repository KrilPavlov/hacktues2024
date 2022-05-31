<?php

namespace App\Http\Controllers;

use App\Exports\ItemsExport;
use App\Exports\PricesExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class JoomlaExportController extends Controller
{
    public function index(Request $request)
    {
        return Excel::download(new ItemsExport($request->limit), 'items.csv');
    }

    public function prices(Request $request)
    {
        return Excel::download(new PricesExport($request->limit), 'prices.csv');
    }
}
