<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryMassUpdateController extends Controller
{
    public function update(Request $request)
    {
        if ($request->promo_percent && $request->categories) {
            foreach ($request->categories as $category) {
                $this->setCategoryPromo($category, $request->promo_percent);
            }
            return redirect()->route('admin.categories.index')->with("success","Промоционалните цени бяха добавени.");
        }
        return redirect()->route('admin.categories.index')->with("error","Има грешка!");
    }

    public function remove(Request $request)
    {
        dd($request->all());
    }

    public function promoRemove(Request $request)
    {
        if ($request->categories){
            foreach ($request->categories as $category) {
                $this->removeCategoryPromo($category);
            }
            return redirect()->route('admin.categories.index')->with("success","Промоционалните цени бяха премахната.");
        }
        return redirect()->route('admin.categories.index')->with("error","Има грешка!");
    }

    private function setCategoryPromo($category_id, $promo)
    {
        $items = DB::table('items_categories')->where('category', $category_id)->get();
        if ($items->count()) {
            foreach ($items as $item) {
                $this->setItemPromo($item->item, $promo);
            }
        }
    }
    private function removeCategoryPromo($category_id)
    {
        $items = DB::table('items_categories')->where('category', $category_id)->get();
        if ($items->count()) {
            foreach ($items as $item) {
                $this->removeItemPromo($item->item);
            }
        }
    }

    private function setItemPromo($item_id, $sale)
    {
        if (intval($sale) >= 100) {
            $sale = 100;
        }
        $item = Item::findOrFail($item_id);
        if ($item) {
            $discount =  intval($item->price) * intval($sale) / 100;
            $item->promo = priceFormat($item->price - $discount);
            $item->save();
        }
    }

    private function removeItemPromo($item_id)
    {
        $item = Item::findOrFail($item_id);
        if ($item) {
            $item->promo = null;
            $item->save();
        }
    }
}
