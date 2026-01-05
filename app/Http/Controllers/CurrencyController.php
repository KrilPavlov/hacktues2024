<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class CurrencyController extends Controller
{
    public function changeCurrency()
    {
        // Post-EUR adoption: currency switching disabled
        return redirect()->back();
    }
}
