<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Http\Resources\Item as ItemResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    public function search($query)
    {
        $items = Item::published()->search($query)->with('categories', 'media')->orderByDesc('view')->limit(50)->get();

        $categories = $this->extractUniqueCategories($items);

        return [
            'data' => [
                'items' => ItemResource::collection($items),
                'categories' => $categories,
            ]
        ];
    }

    /**
     * Extract unique categories from items collection
     *
     * @param \Illuminate\Database\Eloquent\Collection $items
     * @return \Illuminate\Support\Collection
     */
    private function extractUniqueCategories($items)
    {
        return $items->flatMap(function ($item) {
            return $item->categories;
        })
        ->unique('id')
        ->map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'href' => route('categories.show', $category->url),
            ];
        })
        ->sortBy('name')
        ->take(4)
        ->values();
    }
}
