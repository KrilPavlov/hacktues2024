<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\LinsonmotoCategory;
use App\Models\LinsonmotoProduct;
use App\Models\Type;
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

        $maxautoCategories = Category::withoutGlobalScopes()
            // ->with(['typeRelation', 'parent'])
            ->orderBy('name', 'asc')
            ->get();


        $optionsHtml = $maxautoCategories->map(function ($currCategory) {
            $name = $currCategory->typeRelation->name ?? '';

            $parents = $currCategory->getParents();

            if ($parents && $parents->isNotEmpty()) {
                $name .= ' > ' . $parents->implode('name', ' > ');
            }

            $name .= ' > ' . $currCategory->name;

            return [
                'id'   => $currCategory->id,
                'name' => e($name)
            ];
        });

        return DataTables::of($categories)
            ->addIndexColumn()
            ->addColumn('linsonmoto_category', function ($category) {
                return $category->category;
            })
            ->addColumn('maxauto_category', function ($category) use ($optionsHtml) {
                $htmlOptions = $optionsHtml->map(function ($opt) use ($category) {
                    $selected = $category->category_id == $opt['id'] ? 'selected' : '';
                    return '<option value="' . $opt['id'] . '" ' . $selected . '>' . $opt['name'] . '</option>';
                })->implode('');

                return sprintf(
                    '<select class="form-control select2 maxauto-select" data-control="select2" name="maxauto_category[]" data-id="%d">
                    <option value="">-- Избери --</option>
                    %s
                </select>',
                    $category->id,
                    $htmlOptions
                );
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
