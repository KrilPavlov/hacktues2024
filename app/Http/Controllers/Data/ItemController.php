<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Http\Resources\Item as ItemResource;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function search($query)
    {
        $items = Item::where('name', 'like', '%'.$query.'%')->with('categories', 'media')->limit(50)->get();

        return ItemResource::collection($items);
    }
}
