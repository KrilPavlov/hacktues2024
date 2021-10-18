<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        return view('manufacturers.index');
    }

    public function show(Brand $brand)
    {
        $altCount = 1;
        return view('manufacturers.show', compact("brand", "altCount"));
    }
}
