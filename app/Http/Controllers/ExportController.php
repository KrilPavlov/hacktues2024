<?php

namespace App\Http\Controllers;

use App\Exports\GoogleAdsExport;
use App\Models\Item;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    public function index()
    {
        $items = Item::published()->where('bazar', 1)->whereIn('visibility', [0, 1])->get();

        return response()->view('export', compact("items"))->header('Content-Type', 'text/xml');
    }

    public function facebook()
    {
        $items = Item::limit(5)->get();
//        $items = Item::published()->where('bazar', 1)->whereIn('visibility', [0, 1])->get();

//        return response()->view('export', compact("items"))->header('Content-Type', 'text/xml');
        $contents = view('exports.facebook', ['items' => $items]);

        return response($contents, 200, [
            'Content-Type' => 'application/xml'
        ]);
    }

    public function googleads()
    {
        return Excel::download(new GoogleAdsExport, 'google_ads.csv', \Maatwebsite\Excel\Excel::CSV);
    }
}
