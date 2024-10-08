<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryType;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CategoryTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        return view('admin.category_types.index');
    }
    public function create()
    {
        return view('admin.category_types.create');
    }
    public function edit(CategoryType $category_type)
    {
        return view('admin.category_types.edit', compact('category_type'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate(
            [
                'name' => 'required|string|max:255|unique:types,name',
                'url' => 'required|string|max:255|unique:types,url',
            ],
            [
                'name.required' => 'Полето за име е празно.',
                'name.min' => 'Името е твърде късо.',
                'url.required' => 'Полето за URL е празно.',
                'url.max' => 'URL-ът е твърде дълъг.',
                'url.unique' => 'URL-ът се дублира.',
                'name.unique' => "Името се дублира."

            ]
        );
        $latest_category_type = CategoryType::orderByDesc('id')->first();
        $category = new CategoryType;
        $category->name = $request->name;
        $category->published = $request->published;
        $category->url = $request->url;
        $category->sort = ++$latest_category_type->sort;
        $category->save();

        return redirect()->route('admin.category_types.index')->with('success', 'Успешно създадохте категория!');
    }
    public function update(Request $request, CategoryType $category_type)
    {
        $validatedData = $request->validate(
            [
                'name' => 'required|string|max:255|unique:types,name,' . $category_type->id,
                // 'url' => 'required|string|max:255|unique:types,url' . $category_type->id,
            ],
            [
                'name.required' => 'Полето за име е празно.',
                'name.min' => 'Името е твърде късо.',
                // 'url.required' => 'Полето за URL е празно.',
                // 'url.max' => 'URL-ът е твърде дълъг.',
                // 'url.unique' => 'URL-ът се дублира.',
                'name.unique' => "Името се дублира."

            ]
        );
        $category_type->name = $request->name;
        $category_type->published = $request->published;
        // $category_type->url = $request->url;
        $category_type->save();
        return redirect()->route('admin.category_types.index')->with('success', 'Успешно запазихте промените!');
    }

    public function getDatatable(Request $request)
    {
        $categories = CategoryType::withoutGlobalScopes()->when($request->filled('name'), function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        })->orderBy('id', 'desc');

        return DataTables::of($categories)
            ->addIndexColumn()
            ->addColumn('select', function ($categories) {
                return null;
            })
            ->addColumn('name', function ($categories) {
                return $categories->name;
            })
            ->addColumn('action', function ($category_type) {
                $editRoute = route('admin.category_types.edit', $category_type);
                $deleteRoute = route('admin.category_types.destroy', $category_type);
                $rowId = 'categories-' . $category_type->id;
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId", "category_type"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
