<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemXmlController extends Controller
{
    public function index()
    {
        $items = Item::published()->whereIn('visibility', [0, 1])->get();

        return response()->view('items.xml', compact("items"))->header('Content-Type', 'text/xml');
    }
}
