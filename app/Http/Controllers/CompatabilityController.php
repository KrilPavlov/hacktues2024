<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\BrandModelYear;
use Illuminate\Http\Request;

class CompatabilityController extends Controller
{
    public function index(Brand $brand = null, BrandModel $brandModel = null, BrandModelYear $brandModelYear = null)
    {
        if (filled($brand) && filled($brandModel)) {
            return view('brands.years', compact("brand", "brandModel", "brandModelYear"));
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
