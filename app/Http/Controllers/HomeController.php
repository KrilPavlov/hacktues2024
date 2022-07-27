<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $mainTitle = Setting::where('name', 'main_title')->first()->value;

        return view('home', compact("mainTitle"));
    }
}
