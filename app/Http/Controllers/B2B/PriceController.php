<?php

namespace App\Http\Controllers\B2B;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class PriceController extends Controller
{
    public function setPricesCookie()
    {
        Cookie::queue('b2b-prices', true, 10080);

        return response()->json(['success' => true, 'message' => 'Cookie set']);
    }

    public function removePricesCookie()
    {
        if (Cookie::has('b2b-prices')) {
            Cookie::queue(Cookie::forget('b2b-prices'));
        }

        return response()->json(['success' => true, 'message' => 'Cookie removed']);
    }
}
