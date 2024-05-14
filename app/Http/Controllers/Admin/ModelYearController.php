<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\BrandModelYear;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ModelYearController extends Controller
{
    public function __construct()
    {
        $this->middleware("auth");
    }

    public function index()
    {
        return view("admin.model_years.index");
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate(
            [
                'name' => 'required|string|max:100',
                'url' => 'required',
                'brand' => 'required',
                'model' => 'required',
            ],
            [
                'name.required' => 'Полето за име е празно!',
                'name.max' => 'Темата е твърде дълга!',
                'url.required' => 'Полето за URL е празно!',
                'brand.required' => 'Не е избрана марка!',
                'model.required' => 'Не е избран модел!'
            ]
        );

        $year = new BrandModelYear;
        $year->year = $request->name;
        $year->brand = $request->brand;
        $year->model = $request->model;
        $year->url = $request->url;
        $year->save();
        return redirect()->route('admin.model-year.index')->with('success', 'Успешно създаден модел.');
    }

    public function edit(BrandModelYear $model_year)
    {
        if ($model_year) {
            return response()->json([
                'name' => $model_year->year,
                'url' => $model_year->url,
                'brand_id' => $model_year->brand,
                'brand_name' => $model_year->brandRelation->name,
                'model_id' => $model_year->model,
                'model_name' => $model_year->modelRelation->name
            ]);
        }
        return redirect()->back()->with('error', "Има грешка.");
    }

    public function update(Request $request, BrandModelYear $model_year)
    {
        if ($model_year) {
            $request->validate(
                [
                    'name' => 'required|string|max:100',
                    'url' => 'required',
                    'brand' => 'required',
                    'model' => 'required',
                ],
                [
                    'name.required' => 'Полето за име е празно!',
                    'name.max' => 'Темата е твърде дълга!',
                    'url.required' => 'Полето за URL е празно!',
                    'brand.required' => 'Не е избрана марка!',
                    'model.required' => 'Не е избран модел!'
                ]
            );
            $model_year->year = $request->name;
            $model_year->brand = isset($request->brand) ? $request->brand : null;
            $model_year->url = $request->url;
            $model_year->save();
            return redirect()->route('admin.model-year.index')->with('success', 'Промените бяха запазени.');
        }
        return redirect()->route('admin.model-year.index')->with('error', 'Не съществува такава марка!');
    }

    public function destroy(BrandModelYear $model_year)
    {
        if ($model_year) {
            $model_year->delete();
            return response()->json(['success' => true, 'message' => 'Успешно изтрит модел.']);
        }
        return response()->json(['success' => false, 'message' => 'Не съществува такъв модел!']);
    }

    public function getDatatable(Request $request)
    {
        $this->keepSearchInSession($request->name, $request->brand, $request->model);

        $years = BrandModelYear::when($request->filled('name'), function ($query) use ($request) {
            $query->where('year', 'like', '%' . $request->input('name') . '%');
        })->when($request->filled('brand') && $request->brand != 'all', function ($query) use ($request) {
            $query->where('brand', $request->brand);
        })->when($request->filled('model') && $request->model != 'all', function ($query) use ($request) {
            $query->where('model', $request->model);
        })->orderBy('id', 'desc');

        return DataTables::of($years)
            ->addIndexColumn()
            ->addColumn('title', function ($year) {
                return $year->year;
            })
            ->addColumn('model', function ($year) {
                if ($year->getModel()) {
                    return $year->getModel()->name;
                }
                return  '';
            })
            ->addColumn('brand', function ($year) {
                if ($year->getBrand()) {
                    return  $year->getBrand()->name;
                }
                return  '';
            })
            ->addColumn('action', function ($year) {
                $editModal = route('admin.model-year.edit', $year);
                $editModalRoute = route('admin.model-year.update', $year);
                $deleteRoute = route('admin.model-year.destroy', $year);
                $rowId = 'page-' . $year;
                return view('components.admin.datatables.actions', compact("editModal", "rowId", "editModalRoute", "deleteRoute"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    private function keepSearchInSession($name, $brand, $model)
    {
        session()->put('model_year_search_name', $name);
        session()->put('model_year_search_brand', $brand);
        session()->put('model_year_search_model', $model);
        session()->put('model_year_search_brand_name', Brand::find($brand) ? Brand::find($brand)->name : null);
        session()->put('model_year_search_model_name', BrandModel::find($model) ? BrandModel::find($model)->name : null);
    }
}
