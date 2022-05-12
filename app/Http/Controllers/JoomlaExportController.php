<?php

namespace App\Http\Controllers;

use App\Exports\ItemsExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class JoomlaExportController extends Controller
{
    public function index(Request $request)
    {
        return Excel::download(new ItemsExport($request->limit), 'items.csv');
    }
}
