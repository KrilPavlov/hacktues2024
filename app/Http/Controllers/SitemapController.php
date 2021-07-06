<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function index($page = 1)
    {
        $pages = 3;
        $brands = Brand::where([
            ['type', 1],
            ['class', 0]
        ])
        ->orderBy('name')
        ->get(['url', 'name']);

        return view('infoPages.sitemap', compact("page", "pages", "brands"));
    }
}
