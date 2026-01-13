<?php

namespace App\Http\Controllers\B2B;

use App\Http\Controllers\Controller;
use App\Models\BannerB2b;
use App\Models\HomeBannerB2b;
use App\Models\HomeSlider;
use App\Models\HomeSliderSetting;
use App\Models\Setting;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'b2b.auth']);
    }

    public function index()
    {
        $mainTitle = Setting::where('name', 'main_title')->first()->value;
        $sliders = HomeSlider::where('published', 1)->orderBy('position')->get();

        $sliderSettingsDb = HomeSliderSetting::all();
        $sliderSettings = [];

        foreach ($sliderSettingsDb as $sliderSetting) {
            $sliderSettings[$sliderSetting->key] = $sliderSetting->value;
        }

        // B2B-specific banners
        $banners = BannerB2b::active()->orderBy('position')->get();
        $homeBanners = HomeBannerB2b::orderBy('position')->get();
        $homeProductSliders = [];

        return view('home', compact("banners", "mainTitle", "sliders", "homeBanners", "sliderSettings", "homeProductSliders"));
    }
}
