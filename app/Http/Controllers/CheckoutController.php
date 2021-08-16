<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Item;
use App\Models\ItemType;
use App\Models\Order;
use App\Models\OrderBilling;
use App\Models\OrderHistory;
use App\Models\OrderItem;
use App\Models\OrderShipping;
use App\Models\OrderUser;
use App\Models\Setting;
use App\Models\State;
use App\Models\Status;
use App\Services\ItemService;
use App\Services\OrderService;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CheckoutController extends Controller
{
    /**
     * @var ItemService
     */
    private $itemService;
    /**
     * @var OrderService
     */
    private $orderService;

    public function __construct(ItemService $itemService, OrderService $orderService)
    {
        $this->itemService = $itemService;
        $this->orderService = $orderService;
    }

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

        $total = Cart::total();

        $deliveryId = 0;
        $deliveryPrice = 0;

        if ($delivery) {
            $deliveryId = $delivery->id;
            $deliveryPrice = $delivery->price;

            // Check if delivery is free
            $free = Setting::where('name', 'free')->first();

            if($free->value > 0 && $total >= $free->value && $delivery->free == 1){
                $deliveryPrice = 0.00;
                $deliveryId = 0;
            }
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
        $order->amount = $total + $deliveryPrice;
        $order->delivery = $deliveryId;
        $order->message = $request->text;
        $order->status = $status->id;
        $order->save();

        // Insert in orders_history
        $this->orderService->insertOrderHistory($order);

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

        // Insert order items
        foreach (Cart::content() as $cartProduct) {
            $this->orderService->insertOrderItem($cartProduct, $order);

            // Update item quantities
            $this->itemService->updateQuantities($cartProduct);

            // Update item sold column
            $this->itemService->updateSold($cartProduct);
        }

        DB::commit();

        // TODO generate pdfs
        $order->generatePdf();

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
