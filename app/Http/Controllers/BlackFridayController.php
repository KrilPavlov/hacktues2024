<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlackFridayController extends Controller
{
    public function index()
    {
        return view('categories.black-friday');
    }
}
