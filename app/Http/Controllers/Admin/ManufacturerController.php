<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Type;
use Yajra\DataTables\Facades\DataTables;

class ManufacturerController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(){
        $types = Type::all();
        return view('admin.manufacturers.index', compact('types'));
    }

    public function create(){
        $types = Type::all();
        return view('admin.manufacturers.create', compact('types'));
    }

    public function store(){

    }

    public function edit(Request $request){
        return view('admin.manufacturers.edit');
    }

    public function update(Request $request){
    }
    public function destroy(Request $request){
    }

    public function getDatatable(Request $request){
        // dd($request->all());
        $manufacturers = Brand::withoutGlobalScopes()
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('name') . '%');
            })->when($request->filled('type') && $request->type != 'all', function ($query) use ($request) {
                $query->where('type', $request->type);
            })
            ->orderBy('id', 'desc');

        return DataTables::of($manufacturers)
            ->addIndexColumn()
            ->addColumn('select', function ($manufacturer) {
                return null;
            })
            ->addColumn('name', function ($manufacturer) {
                return $manufacturer->name;
            })
            ->addColumn('type', function ($manufacturer) {
                return $manufacturer->getBrandType()->name;
            })
            ->addColumn('action', function ($manufacturer) {
                $editRoute = route('admin.manufacturers.edit', $manufacturer->url);
                $deleteRoute = route('admin.manufacturers.destroy', $manufacturer->url);
                $rowId = 'manufacturer-' . $manufacturer['id'];
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function remove() {

    }
}
