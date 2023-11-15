<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class BlackFridayController extends Controller
{
    public function index()
    {
        $blackFridayCategory = Category::withoutGlobalScopes()->find(293);
        $blackFridayProducts = $blackFridayCategory->items()->inRandomOrder()->limit(8)->get();

        $category = Category::find(76);
        $products = $category->items()->inRandomOrder()->limit(8)->get();

        return view('categories.black-friday', compact('blackFridayProducts', 'products', 'category', 'blackFridayCategory'));
    }
}
