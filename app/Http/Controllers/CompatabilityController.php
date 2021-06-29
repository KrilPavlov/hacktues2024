<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\BrandModelYear;
use App\Models\Item;
use Illuminate\Http\Request;

class CompatabilityController extends Controller
{
    public function index(Brand $brand = null, BrandModel $brandModel = null, BrandModelYear $brandModelYear = null)
    {
        if (filled($brand) && filled($brandModel)) {
            if (filled($brandModelYear)) {
                $items = Item::whereHas('yearCompatibles', function($query) use ($brandModelYear) {
                    $query->where('brands_models_years.id', $brandModelYear->id);
                })->get();
            } else {
                $items = Item::whereHas('modelCompatibles', function($query) use ($brandModel) {
                    $query->where('brands_models.id', $brandModel->id);
                })->get();
            }


            return view('brands.years', compact("brand", "brandModel", "brandModelYear", "items"));
        } else if (filled($brand) && blank($brandModel)) {
            return view('brands.models', compact("brand", "brandModel", "brandModelYear"));
        }

        $brands = Brand::where([
            ['type', 1],
            ['class', 1]
        ])->orderBy('name')->get();

        return view('brands.index', compact("brands", "brand", "brandModel", "brandModelYear"));
    }
}
