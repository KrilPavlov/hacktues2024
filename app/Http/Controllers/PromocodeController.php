<?php

namespace App\Http\Controllers;

use App\Models\Discount;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PromocodeController extends Controller
{
    public function getPromoCode(Request $request)
    {
        if ($request->code) {
            $code = null;
            $code = Discount::where('code', $request->code)->first();

            if ($code && $code->canUse()) {
                $discount = $code->getDiscountValue(floatval($request->price));
                return response()->json(['success' => true, 'discount' => $discount > 0 ? $discount : 0]);
            }
        }
        return response()->json(['success' => false, 'message' => 'Въведеният купон е невалиден.']);
    }
}
