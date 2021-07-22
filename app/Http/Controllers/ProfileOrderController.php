<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $orders = Auth::user()->orders()->orderByDesc('date')->with('statusRelation', 'billing')->get();

        return view('auth.purchases', compact("orders"));
    }

    public function show(Order $order)
    {
        return view('auth.purchase', compact("order"));
    }
}
