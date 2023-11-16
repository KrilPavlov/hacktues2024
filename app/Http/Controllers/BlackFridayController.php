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

        $categories = Category::whereIn('id', [61, 76, 78, 181, 44, 46, 75, 148, 115, 210])->get();

        return view('categories.black-friday', compact('blackFridayProducts', 'categories', 'blackFridayCategory'));
    }
}
