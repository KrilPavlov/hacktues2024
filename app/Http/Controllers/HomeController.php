<?php

namespace App\Http\Controllers;

use App\Models\BannerB2b;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $banners = collect([]);

        if (isB2b()) {
            $banners = BannerB2b::orderBy('position')->get();
        }

        return view('home', compact("banners"));
    }
}
