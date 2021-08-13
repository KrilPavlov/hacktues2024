<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Order;
use App\Models\OrderBilling;
use App\Models\OrderHistory;
use App\Models\OrderItem;
use App\Models\OrderShipping;
use App\Models\OrderUser;
use App\Models\State;
use App\Models\Status;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
        $delivery = Delivery::find($request->input('shipping-method'));

        // TODO check if delivery should be free
        $deliveryId = 0;
        $deliveryPrice = 0;

        if ($delivery) {
            $deliveryId = $delivery->id;
            $deliveryPrice = $delivery->price;
        }

        // Default status
        $status = Status::where('type', 1)->first();

        DB::beginTransaction();

        $order = new Order;
        $order->number = $number;
        $order->date = $date;

        if (Auth::check()) {
            $order->user = Auth::user()->id;
        } else {
            $order->user = 0;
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
        $orderHistory = new OrderHistory;
        $orderHistory->orders = $order->id;
        $orderHistory->user = null;
        $orderHistory->operation = 'Регистриране на нова поръчка';
        $orderHistory->date = time();
        $orderHistory->save();

        // Insert in orders_billings
        $icompany = null;
        $ivat = null;
        $istate = null;
        $icity = null;
        $izip = null;
        $iaddress = null;

        if ($request->invoice) {
            $icompany = $request->company;
            $ivat = $request->vat;
            $istate = $request->state;
            $icity = $request->city;
            $izip = $request->zip;
            $iaddress = $request->address;
        }

        $orderBilling = new OrderBilling;
        $orderBilling->order = $order->id;
        $orderBilling->company = $icompany;
        $orderBilling->vat = $ivat;
        $orderBilling->state = $istate;
        $orderBilling->city = $icity;
        $orderBilling->zip = $izip;
        $orderBilling->address = $iaddress;
        $orderBilling->save();

        // Insert in orders_shippings
        $orderShipping = new OrderShipping;
        $orderShipping->order = $order->id;;
        $orderShipping->state = $request->state;
        $orderShipping->city = $request->city;
        $orderShipping->zip = $request->zip;
        $orderShipping->address = $request->address;
        $orderShipping->office = $request->office;
        $orderShipping->save();

        // Insert in orders_users
        $orderUser = new OrderUser;
        $orderUser->order = $order->id;;
        $orderUser->email = $request->mail;
        $orderUser->name = $request->name;
        $orderUser->surname = $request->surname;
        $orderUser->phone = $request->phone;
        $orderUser->save();

        // TODO update items sold, quantities, statuses, etc.
        foreach (Cart::content() as $cartProduct) {
            $orderItem = new OrderItem;
            $orderItem->order = $order->id;
            $orderItem->item = $cartProduct->id;
            $orderItem->quantity = $cartProduct->qty;
            // TODO options
            $orderItem->type = null;
            $orderItem->price = $cartProduct->subtotal;
            $orderItem->save();
        }

        DB::commit();

        // TODO generate pdfs
        // TODO send emails

        // TODO clear cart

        // TODO borica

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
