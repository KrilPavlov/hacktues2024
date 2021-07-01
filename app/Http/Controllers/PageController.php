<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function partners()
    {
        return view('about.partners ');
    }
}
