<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\LinsonmotoCategory;
use App\Models\LinsonmotoProduct;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;


class LinsonmotoController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.linsonmoto.categories-map', compact('categories'));
    }

    public function getDatatable(Request $request)
    {
        $categories = LinsonmotoCategory::when($request->filled('name'), function ($query) use ($request) {
            $query->where('category', 'like', '%' . $request->input('name') . '%');
        })
            ->orderBy('id', 'desc');

        $maxautoCategories = Category::withoutGlobalScopes()->orderBy('name', 'asc')
            ->where('published', 1)->get();

        return DataTables::of($categories)
            ->addIndexColumn()
            ->addColumn('linsonmoto_category', function ($category) {
                return $category->category;
            })
            ->addColumn('maxauto_category', function ($category) use ($maxautoCategories) {
                $select = '<select class="form-control select2 maxauto-select" data-control="select2" name="maxauto_category[]" data-id="' . $category->id . '">';
                $select .= '<option value="">-- Избери --</option>';

                foreach ($maxautoCategories as $curr_category) {
                    $parent = $curr_category->parent;
                    $name = $curr_category->typeRelation->name . ' -> ' . $curr_category->name;
                    if ($parent) {
                        $name = $parent->typeRelation->name . ' -> ' . $parent->name . ' -> ' . $curr_category->name;
                        if ($parent->parent) {
                            $name = $parent->typeRelation->name . ' -> ' . $parent->parent->name . ' -> ' . $parent->parent->name . ' -> ' . $name;
                        }
                    }
                    $selected = $category->category_id == $curr_category->id ? 'selected' : '';
                    $select .= '<option value="' . $curr_category->id . '" ' . $selected . '>' . $name . '</option>';
                }

                $select .= '</select>';
                return $select;
            })
            ->rawColumns(['maxauto_category'])
            ->make(true);
    }

    public function update(Request $request)
    {
        $category = LinsonmotoCategory::find($request->category_id);
        if ($category) {
            $category->category_id = $request->maxauto_id;
            $category->save();
            return response()->json(['success' => true]);
        }
    }
}
