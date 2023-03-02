<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class DiscountController extends Controller
{
    public function changeDiscount()
    {
        $discounts = Cookie::get('show-discounts', false);

        // Keep the cookie for 1 month - 43800 minutes
        Cookie::queue('show-discounts', !$discounts, 43800);

        return redirect()->back();
    }
}
