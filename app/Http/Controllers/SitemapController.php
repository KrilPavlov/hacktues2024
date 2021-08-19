<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function index($page = 1)
    {
        $pages = 3;
        $brands = Brand::where([
            ['class', 0]
        ])
        ->orderBy('name')
        ->get(['url', 'name']);

        $categories = Category::published()->whereIn('visibility', [0,1])->whereDoesntHave('parent')->orderBy('sort')->get();

        $cBrands = Brand::where([
            ['class', 1]
        ])
        ->orderBy('name')
        ->get(['id', 'url', 'name']);

        return view('infoPages.sitemap', compact("page", "pages", "brands", "categories", "cBrands"));
    }
}
