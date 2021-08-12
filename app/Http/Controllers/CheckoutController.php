<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\State;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $states = State::where('country', 1)->orderBy('name')->get();

        return view('checkout.checkout', compact("states"));
    }

    public function deliveries(Request $request)
    {
        $limit = Delivery::where('weight', '>=', $request->weight)->orderBy('weight')->first();

        if (!$limit) {
            return response()->json([]);
        }

        $deliveries = Delivery::where([
            ['weight', '>=', $request->weight],
            ['weight', '<=', $limit->weight]
        ])
            ->orderBy('sort')
            ->orderBy('weight')
            ->get();

        if (!$deliveries->count()) {
            return response()->json([]);
        }

        return response()->json($deliveries);
    }

    public function store(Request $request)
    {
        dd($request->all());

        return view('');
    }
}
