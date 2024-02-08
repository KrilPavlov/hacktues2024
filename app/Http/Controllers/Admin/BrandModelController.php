<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandModel as ModelsBrandModel;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BrandModelController extends Controller
{
    public function __construct()
    {
        $this->middleware("auth");
    }

    public function index()
    {
        return view("admin.brand_models.index");
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'name' => 'required|string|max:100',
                'url' => 'required',
                'brand' => 'required',
            ],
            [
                'name.required' => 'Полето за име е празно!',
                'name.max' => 'Темата е твърде дълга!',
                'url.required' => 'Полето за URL е празно!',
                'brand.required'=> 'Не е избрана марка!',
            ]
        );

        $model = new ModelsBrandModel;
        $model->name = $request->name;
        $model->brand = isset($request->brand) ? $request->brand : null;
        $model->url = $request->url;
        $model->save();
        return redirect()->route('admin.brand-model.index')->with('success', 'Успешно създаден модел.');
    }

    public function edit(ModelsBrandModel $brand_model)
    {
        if ($brand_model) {
            $brand = Brand::find($brand_model->brand);
            return response()->json(['name' => $brand_model->name, 'url' => $brand_model->url, 'brand_id' => $brand_model->brand, "brand_name" => $brand->name]);
        }
        return redirect()->back()->with('error', "Има грешка.");
    }

    public function update(Request $request, ModelsBrandModel $brand_model)
    {
        if ($brand_model) {
            $request->validate(
                [
                    'name' => 'required|string|max:100',
                    'url' => 'required',
                    'brand' => 'required',
                ],
                [
                    'name.required' => 'Полето за име е празно!',
                    'name.max' => 'Темата е твърде дълга!',
                    'url.required' => 'Полето за URL е празно!',
                    'brand.required'=> 'Не е избрана марка!',
                ]
            );
            $brand_model->name = $request->name;
            $brand_model->brand = isset($request->brand) ? $request->brand : null;
            $brand_model->url = $request->url;
            $brand_model->save();
            return redirect()->route('admin.brand-model.index')->with('success', 'Промените бяха запазени.');
        }
        return redirect()->route('admin.brand-model.index')->with('error', 'Не съществува такава марка!');
    }

    public function destroy(ModelsBrandModel $brand_model)
    {
        if($brand_model){
            $brand_model->delete();
            return response()->json(['success' => true, 'message'=> 'Успешно изтрит модел.']);
        }
        return response()->json(['success' => false, 'message'=> 'Не съществува такъв модел!']);
    }

    public function getDatatable(Request $request)
    {
        $models = ModelsBrandModel::when($request->filled('name'), function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        })->when($request->filled('brand') && $request->brand != 'all', function ($query) use ($request) {
            $query->where('brand', $request->brand);
        })
        ->orderBy('id', 'desc');

        return DataTables::of($models)
            ->addIndexColumn()
            ->addColumn('title', function ($model) {
                return $model->name;
            })
            ->addColumn('brand', function ($model) {
                if ($model->getBrand()) {
                    return  $model->getBrand()->name;
                }
                return  '';
            })
            ->addColumn('action', function ($model) {
                $editModal = route('admin.brand-model.edit', $model);
                $editModalRoute = route('admin.brand-model.update', $model);
                $deleteRoute = route('admin.brand-model.destroy', $model);
                $rowId = 'page-' . $model;
                return view('components.admin.datatables.actions', compact("editModal", "rowId", "editModalRoute", "deleteRoute"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
