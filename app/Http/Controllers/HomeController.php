<?php

namespace App\Http\Controllers;

use App\Libraries\Gensoft;
use App\Models\HomeBanner;
use App\Models\HomeBannerB2b;
use App\Models\HomeProductSlider;
use App\Models\HomeSlider;
use App\Models\HomeSliderSetting;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\BannerB2b;

class HomeController extends Controller
{
    public function index()
    {
        $mainTitle = Setting::where('name', 'main_title')->first()->value;
        $sliders = HomeSlider::where('published', 1)->orderBy('position')->get();

        $sliderSettingsDb = HomeSliderSetting::all();
        $sliderSettings = [];

        foreach ($sliderSettingsDb as $sliderSetting) {
            $sliderSettings[$sliderSetting->key] = $sliderSetting->value;
        }

        $banners = collect([]);

        if (isB2b()) {
            $banners = BannerB2b::active()->orderBy('position')->get();
            $homeBanners = HomeBannerB2b::orderBy('position')->get();
            $homeProductSliders = [];
        } else {
            $homeBanners = HomeBanner::active()->orderBy('position')->get();
            $homeProductSliders = HomeProductSlider::active()->orderBy('order')->get();
        }

        return view('home', compact("banners", "mainTitle", "sliders", "homeBanners", "sliderSettings", "homeProductSliders"));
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
