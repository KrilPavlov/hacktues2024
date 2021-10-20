<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function index()
    {
        $items = Item::published()->where('bazar', 1)->whereIn('visibility', [0, 1])->get();

        $xml_version = '<?xml version="1.0"?>';
        return response()->view('export', compact("items", "xml_version"))->header('Content-Type', 'text/xml');
    }
}
