<?php

namespace App\Http\Controllers;

use App\Libraries\Gensoft;
use App\Models\HomeBanner;
use App\Models\HomeBannerB2b;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\BannerB2b;

class HomeController extends Controller
{
    public function index()
    {
        $mainTitle = Setting::where('name', 'main_title')->first()->value;
        $sliders = Slider::where('published', 1)->where('type', 1)->orderBy('sort')->get();

        $banners = collect([]);

        if (isB2b()) {
            $banners = BannerB2b::active()->orderBy('position')->get();
            $homeBanners = HomeBannerB2b::orderBy('position')->get();
        } else {
            $homeBanners = HomeBanner::orderBy('position')->get();
        }


        return view('home', compact("banners", "mainTitle", "sliders", "homeBanners"));
    }

    public function test()
    {
        // In format - 2020-10-18T22:00:00.000
        $dateTime = now()->subHours(4);
        $lastSyncDT = $dateTime->format('Y-m-d') . 'T' . $dateTime->format('H:i:s.000');

        $gensoft = new Gensoft;
        $products = $gensoft->getProducts($lastSyncDT);

        dd($products[5]);
    }
}
