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
            ->addColumn('action', function ($categories) {
                $editRoute = route('admin.category_types.edit', $categories);
                $deleteRoute = route('admin.category_types.destroy', $categories);
                $rowId = 'categories-' . $categories->id;
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
