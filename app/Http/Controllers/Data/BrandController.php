<?php

namespace App\Http\Controllers\Data;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\BrandModel;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function getBrands()
    {
        return Brand::where([
            ['type', 1],
            ['class', 1]
        ])->orderBy('name')->get();
    }

    public function getModels(Brand $brand)
    {
        return $brand->models;
    }

    public function getYears(BrandModel $brandModel)
    {
        return $brandModel->years;
    }
}
