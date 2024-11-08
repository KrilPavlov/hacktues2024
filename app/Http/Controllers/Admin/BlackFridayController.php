<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlackFriday;
use App\Models\BlackFridayCategory;
use App\Models\Category;
use Illuminate\Http\Request;

class BlackFridayController extends Controller
{
    public function edit()
    {
        $blackFriday = BlackFriday::first();
        $blackFridayCategories = BlackFridayCategory::orderBy('order')->get();

        $categories = Category::published()->get();

        return view('admin.black-friday', compact('blackFriday', 'categories', 'blackFridayCategories'));
    }

    public function update(Request $request, BlackFriday $blackFriday)
    {
        $blackFriday->update([
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'limit' => $request->limit,
            'title' => $request->title
        ]);

        BlackFridayCategory::truncate();

        $order = 1;
        foreach ($request->categories as $category) {
            BlackFridayCategory::create([
                'category_id' => $category,
                'order' => $order
            ]);
            $order++;
        }

        return redirect()->route('admin.black-friday.edit')->with('success', 'Редактирано успешно!');
    }
}
