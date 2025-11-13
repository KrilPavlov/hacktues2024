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

        //This is made because of order
        $ids = BlackFridayCategory::orderBy('order')->get()->pluck('category_id')->toArray();
        $query = Category::published();

        if (!empty($ids)) {
            $query->orderByRaw('FIELD(id, ' . implode(',', $ids) . ')');
        }

        $categories = $query->get();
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

        foreach ($request->categories as $index => $category) {
            BlackFridayCategory::create([
                'category_id' => $category,
                'order' => $index
            ]);
        }

        return redirect()->route('admin.black-friday.edit')->with('success', 'Редактирано успешно!');
    }
}
