<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Http\Resources\ItemSelectResource;
use App\Models\Item;
use App\Http\Resources\Item as ItemResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    public function search($query)
    {
        $items = Item::published()->search($query)->with('categories', 'media')->limit(50)->get();

        return ItemResource::collection($items);
    }
}
