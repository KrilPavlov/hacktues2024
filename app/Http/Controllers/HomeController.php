<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Slider;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $mainTitle = Setting::where('name', 'main_title')->first()->value;
        $sliders = Slider::where('published', 1)->where('type', 1)->orderBy('sort')->get();

        return view('home', compact("mainTitle", "sliders"));
    }
}
