<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Get most popular categories
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function popular()
    {
        $categories = Category::getMostPopular(4)->map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'href' => route('categories.show', $category->url),
            ];
        });

        return response()->json([
            'data' => $categories
        ]);
    }
}
