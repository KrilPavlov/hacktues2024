<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\DataTables;
use App\Models\Item;
use App\Models\Category;
use App\Models\Brand;
use App\Models\ItemType;
use App\Models\Type;
use Illuminate\Support\Str;



class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {

        return view('admin.categories.index');
    }

    public function create() {
        $types = Type::all();
        $categories = Category::all();
        return view('admin.categories.create', compact('types', 'categories',));
    }

    public function store(Request $request)
    {
        dd($request->all());
        $category = new Category;
        $category->type = $request->type;
        $category->sub = $request->category;
        $category->url = $request->url;
        $category->name = $request->name;
        $category->text = $request->description;
        $category->save();
        $category->storeImage();
    }

    public function edit(Category $category)
    {
        $types = Type::all();
        $categories = Category::all();
        $curr_category = $category;
        return view('admin.categories.edit', compact('types', 'categories', 'curr_category'));
    }

    public function update(Request $request, $category)
    {
        dd($category);
    }

    public function getDatatable(Request $request)
    {
        $categories = Category::when($request->filled('name'), function ($query) use ($request) {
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
            ->addColumn('parent', function ($categories) {
                $text =  Type::findOrFail($categories->type)->name;
                if (!blank($categories->getTreeName())) {
                    $text .= ' > ' . $categories->getTreeName();
                }
                return $text;
            })
            ->addColumn('action', function ($categories) {
                $editRoute = route('admin.categories.edit', $categories->url);
                $deleteRoute = route('admin.categories.destroy', $categories->url);
                $rowId = 'categories-' . $categories['id'];
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function destroy()
    {
    }

    public function getUrl(Request $request)
    {
        if ($request->title) {
            return response()->json(['slug' => Str::slug($request->title)]);
        }
    }

    public function generateSeoDescription(Request $request)
    {
        if (isset($request->description)) {
            return response()->json(['seod' => substr(strip_tags($request->description), 0, 150) . '...']);
        }
    }
}
