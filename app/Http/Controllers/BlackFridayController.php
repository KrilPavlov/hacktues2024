<?php

namespace App\Http\Controllers;

use App\Models\BlackFriday;
use App\Models\BlackFridayCategory;
use App\Models\BlackFridayProduct;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;

class BlackFridayController extends Controller
{
    public function index()
    {
        $isActive = BlackFriday::active()->exists();

        if (!$isActive) {
            return redirect()->route('home');
        }

        $blackFriday = BlackFriday::active()->first();
        $blackFridayCategory = Category::withoutGlobalScopes()->find(293);
        $blackFridayProducts = Item::where('is_in_black_friday', true)
            ->inRandomOrder()
            ->limit($blackFriday->limit)
            ->get();
//        $blackFridayProducts = BlackFridayProduct::orderBy('order')->limit($blackFriday->limit)->get();

        $ids = BlackFridayCategory::orderBy('order')->get()->pluck('category_id')->toArray();
        $categories = Category::withoutGlobalScopes()->whereIn('id', $ids)->orderByRaw(\DB::raw('FIELD(id, ' . implode(',', $ids) . ')'))->get();

        /*// TODO make this dynamic
        $blackFridayCategory = Category::withoutGlobalScopes()->find(293);
        $blackFridayProducts = $blackFridayCategory->items()->inRandomOrder()->limit(8)->get();

        // TODO make this dynamic
        $ids = [61, 78, 181, 44, 46, 75, 148, 317, 62, 210];
        $categories = Category::withoutGlobalScopes()->whereIn('id', $ids)->orderByRaw(\DB::raw('FIELD(id, ' . implode(',', $ids) . ')'))->get();*/

        return view('categories.black-friday', compact('blackFridayProducts', 'categories', 'blackFridayCategory', 'blackFriday'));
    }
}
