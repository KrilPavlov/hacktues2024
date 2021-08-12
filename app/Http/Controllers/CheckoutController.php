<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\State;
use App\Models\Status;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
//        dd($request->all());

        $number = $this->generateOrderNumber();
        $date = time();

        // Get delivery method
        $delivery = Delivery::find($request->shipping-method);

        // TODO check if delivery should be free
        $deliveryId = 0;
        $deliveryPrice = 0;

        if ($delivery) {
            $deliveryId = $delivery->id;
            $deliveryPrice = $delivery->price;
        }

        // Default status
        $status = Status::where('type', 1)->first();

        $order = new Order;
        $order->number = $number;
        $order->date = $date;

        if (Auth::check()) {
            $order->user = Auth::user()->id;
        }

        $order->payment = $request->payment;
        $order->quantity = Cart::count();
        $order->amount = Cart::total() + $deliveryPrice;
        $order->delivery = $deliveryId;
        $order->message = $request->text;
        $order->status = $status->id;
        $order->save();

        // TODO
        // Insert in orders_history
        // Insert in orders_billings
        // Insert in orders_shippings
        // Insert in orders_users

        return view('checkout.success');
    }

    private function generateOrderNumber()
    {
        $number = '';
        for($count = 1; $count <= 9; $count++) {
            $number .= mt_rand(1,9);
        }

        return $number;
    }
}
