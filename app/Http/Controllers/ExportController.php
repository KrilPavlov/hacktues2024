<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function index()
    {
        $items = Item::published()->where('bazar', 1)->whereIn('visibility', [0, 1])->get();

        return response()->view('export', compact("items"))->header('Content-Type', 'text/xml');
    }

    public function facebook()
    {
        $items = Item::all();
//        $items = Item::published()->where('bazar', 1)->whereIn('visibility', [0, 1])->get();

//        return response()->view('export', compact("items"))->header('Content-Type', 'text/xml');
        return response()->view('exports/facebook', compact("items"))->header('Content-Type', 'application/xml');
    }

    public function googleads()
    {

    }
}
