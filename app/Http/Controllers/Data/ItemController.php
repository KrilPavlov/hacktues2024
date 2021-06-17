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
        // TODO optimize this
        $showStatuses = [1, 2 ,3];

        $items = Item::where('name', 'like', '%'.$query.'%')->published()->whereIn('visibility', [0, 1])->whereIn('status', $showStatuses)->orderBy('status')->orderBy('sort')->with('categories', 'media')->limit(50)->get();

        return ItemResource::collection($items);
    }
}
