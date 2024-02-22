<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class CurrencyController extends Controller
{
    public function changeCurrency()
    {
        $map = [
            'EUR' => 'BGN',
            'BGN' => 'EUR'
        ];
        $currency = getCurrency();

        $newCurrency = $map[$currency];
        // Keep the cookie for 1 month - 43800 minutes
        Cookie::queue('currency', $newCurrency, 43800);

        return redirect()->back();
    }
}
