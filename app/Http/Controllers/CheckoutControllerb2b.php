<?php

namespace App\Http\Controllers;

use App\Http\Requests\Checkout\StoreCheckoutRequest;
use App\Libraries\Borica;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\OrderBilling;
use App\Models\OrderShipping;
use App\Models\OrderUser;
use App\Models\Setting;
use App\Models\State;
use App\Models\Status;
use App\Notifications\NewOrderNotification;
use App\Services\ItemService;
use App\Services\OrderService;
use App\Traits\Settings;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

class CheckoutControllerb2b extends Controller
{
    use Settings;

    /**
     * @var ItemService
     */
    private $itemService;
    /**
     * @var OrderService
     */
    private $orderService;

    private function getFree()
    {
        $free = Setting::where('name', 'free')->first();

        if ($free) {
            return $free->value;
        } else {
            return 0;
        }
    }

    public function __construct(ItemService $itemService, OrderService $orderService)
    {
        $this->itemService = $itemService;
        $this->orderService = $orderService;
    }

    public function index()
    {
        $states = State::where('country', 1)->orderBy('name')->get();
        $free = $this->getFree();
        $billings = Auth::user()->billings;

        return view('checkout.checkout-b2b', compact("states", "free", "billings"));
    }

    public function deliveries(Request $request)
    {
        $free = $this->getFree();

        $limit = Delivery::where('weight', '>=', $request->weight)->orderBy('weight')->first();

        if (!$limit) {
            return response()->json([]);
        }

        $deliveries = Delivery::where([
            ['weight', '>=', $request->weight],
            ['weight', '<=', $limit->weight]
        ])
            ->orderBy('sort')
            ->orderBy('weight');

        if ($free > 0 && Cart::total() >= $free) {
            $deliveries = $deliveries->where('type', 1);
        }

        $deliveries = $deliveries->get();

        if (!$deliveries->count()) {
            return response()->json([]);
        }

        /*if (Cart::total() >= 100) {
            $deliveries = $deliveries->map(function ($delivery) {
                $delivery->price = 0;
                return $delivery;
            });
        }*/

        return response()->json($deliveries);
    }

    public function store(StoreCheckoutRequest $request)
    {
        $number = $this->generateOrderNumber();
        $date = time();

        // Get delivery method
        $delivery = Delivery::find($request->input('shipping-method'));

        $total = Cart::total(2, '.', '');

        $deliveryId = 0;
        $deliveryPrice = 0;

        if ($delivery) {
            $deliveryId = $delivery->id;
            // TODO take the price from back-end
            $deliveryPrice = $request->delivery_price;

            // Check if delivery is free
            $free = Setting::where('name', 'free')->first();

            if(($free->value > 0 && $total >= $free->value) || ($delivery->free == 1)){
                $deliveryPrice = 0.00;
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
        $order->delivery_price = $deliveryPrice;
        /*if ($request->phone_conformation) {
            $order->confirm = 1;
        }*/
        if ($deliveryPrice == 0) {
            $order->free_delivery = true;
        }
        $order->currency = 'EUR';
        $order->rate = 1;
        $order->user_agent = $request->header('User-Agent');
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
            $validated = $request->validate([
                'invoice_company' => 'required',
                'invoice_uic' => 'required',
                'invoice_state' => 'required',
                'invoice_city' => 'required',
                'invoice_post_code' => 'required',
                'invoice_address' => 'required',
            ]);

            $icompany = $request->invoice_company;
            $ivat = $request->invoice_uic;
            $istate = $request->invoice_state;
            $icity = $request->invoice_city;
            $izip = $request->invoice_post_code;
            $iaddress = $request->invoice_address;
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
        $orderShipping->zip = $request->post_code;
        $orderShipping->address = $request->address;
        if($request->office) {
            $orderShipping->office = serialize(['id' => $request->office, 'name' => $request->officename]);
        } else {
            $orderShipping->office = null;
        }
        $orderShipping->save();

        // Insert in orders_users
        $orderUser = new OrderUser;
        $orderUser->order = $order->id;;
        $orderUser->email = $request->mail;
        $orderUser->name = $request->first_name;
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

        // generate pdfs
        $order->generatePdf($deliveryPrice);

        // send emails
        try {
            Notification::route('mail', $this->getSettings('email')['send']['mail'])->notify(new NewOrderNotification($order, $delivery, $deliveryPrice, true));
        } catch (\Throwable $e) {
            Log::error('Failed to send order notification email to admin', [
                'order_id' => $order->id,
                'order_number' => $order->number,
                'error' => $e->getMessage(),
            ]);
        }

        try {
            Notification::route('mail', $order->orderUser->email)->notify(new NewOrderNotification($order, $delivery, $deliveryPrice, false));
        } catch (\Throwable $e) {
            Log::error('Failed to send order notification email to customer', [
                'order_id' => $order->id,
                'order_number' => $order->number,
                'customer_email' => $order->orderUser->email,
                'error' => $e->getMessage(),
            ]);
        }

        // clear cart
        Cart::destroy();

        return redirect(URL::signedRoute('b2b.success', ['order' => $order->number]));
    }

    public function success(Request $request, Order $order)
    {
        if (! $request->hasValidSignature()) {
            abort(401);
        }

        $email = $this->getEmail();
        $data = [];
        return view('checkout.b2b-success', compact("order", "email", "data"));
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
