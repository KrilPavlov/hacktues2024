<?php

namespace App\Http\Controllers;

use App\Http\Requests\Checkout\StoreCheckoutRequest;
use App\Libraries\Borica;
use App\Libraries\TBI\TBI;
use App\Models\Country;
use App\Models\Delivery;
use App\Models\Discount;
use App\Models\FreeDelivery;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderBilling;
use App\Models\OrderShipping;
use App\Models\OrderUser;
use App\Models\QuantityDiscount;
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
use PHPUnit\Framework\Constraint\Count;

class CheckoutController extends Controller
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

    public function __construct(ItemService $itemService, OrderService $orderService)
    {
        $this->itemService = $itemService;
        $this->orderService = $orderService;
    }

    public function index(Request $request)
    {
        $countries = Country::all();
        $states = State::where('country', 1)->orderBy('name')->get();
        $items = Cart::content();
        $has_free_delivery_product = $this->hasFreeDelivery($items);
        $free = getFree();
        $leasing_payment = [
            'payment' => $request->bank_leasing,
            'down_payment' => $request->down_payment,
            'leasing_scheme' => $request->leasing_scheme
        ];

        if (isB2b()) {
            $billings = Auth::user()->billings;
            $shippings = Auth::user()->shippings;

            return view('checkout.checkout-b2b', compact("states", "free", "billings", "shippings", "countries", "items"));
        }

        return view('checkout.checkout', compact("states", "free", "items", "has_free_delivery_product", "leasing_payment"));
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
            ->orderBy('weight');

        /*if ($free > 0 && Cart::total() >= $free) {
            $deliveries = $deliveries->where('type', 1);
        }*/

        $deliveries = $deliveries->get();

        if (!$deliveries->count()) {
            return response()->json([]);
        }

        return response()->json($deliveries);
    }

    public function getQuantityDiscountModel($cartItem)
    {
        return QuantityDiscount::where('item_id', $cartItem->id)
            ->where('from', '<=', $cartItem->qty)
            ->where('to', '>=', $cartItem->qty)
            ->first();
    }

    public function getQuantityDiscountValue($cartItem): float
    {
        $item = Item::find($cartItem->id);
        if ($item && !$item->hasPromo()) {
            $discount = $this->getQuantityDiscountModel($cartItem);
            if ($discount) {
                if ($discount->is_percent) {
                    $total = $cartItem->price * $cartItem->qty;
                    return $total * ($discount->value / 100);
                }
                return $cartItem->qty * $discount->value;
            }
        }
        return 0;
    }

    public function store(StoreCheckoutRequest $request)
    {
        if (!Cart::content()->count()) {
            return redirect('/checkout');
        }
        $number = $this->generateOrderNumber();
        $date = time();

        // Get delivery method
        $delivery = Delivery::find($request->input('shipping-method'));

        $total = Cart::total(2, '.', '');

        $deliveryId = 0;
        $deliveryPrice = 0;
        $has_free_delivery = hasFreeDelivery();
        $quantity_discount = 0;
        foreach (Cart::content() as $cartProduct) {
            $product = Item::find($cartProduct->id);
            $quantity_discount = $this->getQuantityDiscountValue($cartProduct);
        }
        if ($delivery) {
            $deliveryId = $delivery->id;
            // TODO take the price from back-end
            if ($has_free_delivery) {
                $deliveryPrice = 0.00;
            } else {
                $deliveryPrice = $request->delivery_price;

                // Check if delivery is free
                $free = Setting::where('name', 'free')->first();

                if ($delivery->type != 0 && (($free->value > 0 && $total >= $free->value) || ($delivery->free == 1))) {
                    $deliveryPrice = 0.00;
                }
            }
        }

        // Default status
        // If payment is with card, set status to 6 (payment pending)
        // If payment is with cash or other, set status to 1 (new order)
        // Because of ticket #810587 is set when card payment to be with status (new order)
        if ($request->payment == 4) {
            $status = Status::where('type', 1)->first();
        } else {
            $status = Status::where('type', 1)->first();
        }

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
        $order->courier = $request->courier == 'econt' ? 1 : 2;
        $order->save();


        if (isset($request->promocode)) {
            $code = Discount::where('code', $request->promocode)->first();
            if ($code && $code->canUse()) {
                $order->code = $code->id;
                $order->save();
                ++$code->use;
                $code->save();
            }
        }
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
        $orderShipping->city_id = $request->city_id;
        $orderShipping->zip = $request->post_code;
        $orderShipping->address = $request->address;
        $orderShipping->courier = $request->courier;
        if ($request->office) {
            $orderShipping->office = serialize(['id' => $request->office, 'name' => $request->address, 'code' => $request->office_code]);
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
            if (!$order->free_delivery) {
                $product = Item::find($cartProduct->id);
                $order->free_delivery = $product->hasFreeDelivery();
            }
            $this->orderService->insertOrderItem($cartProduct, $order);

            // Update item quantities
            $this->itemService->updateQuantities($cartProduct);

            // Update item sold column
            $this->itemService->updateSold($cartProduct);
        }

        DB::commit();
        $order->updateAmount($order->amount, $quantity_discount);

        $order->generatePdf($deliveryPrice);
        // If the order is by bank leasing - TBI

        if ($request->payment == 5) {
            $tbi = new TBI;
            $tbi_data = $tbi->getTbiData($order, $request->leasing_month, $request->parva_input);
            $response = $tbi->registerApplication($tbi_data);
            if (isset($response['error']) && $response['error']) {
                $order->delete();
                $message = is_array($response)
                    ? ($response['message'] ?? json_encode($response))
                    : (string) $response;

                Log::error('Error response tbi registerApplication', [
                    'message' => $message,
                    'response' => $response,
                ]);

                return redirect()->back()->with('error', $message);
            }
            Log::info('TBI response', [
                'response' => $response,
            ]);
            $order->leasing_id = $response['order_id'];
            $order->leasing_token = $response['token'];
            $order->save();
            $url = $response['url'];
            Cart::destroy();
            return redirect($url);
        }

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

        // borica
        $data = [];
        if ($request->payment == 4) {
            $borica = new Borica;
            if ($request->mail == 'test@weband.bg') {
                $borica->setAmount(number_format(0.01, 2, '.', ''));
            } else {
                $borica->setAmount(number_format($order->amount, 2, '.', ''));
            }
            $borica->setBackRef(route('borica-pay'));
            $borica->setOrder(str_pad($order->id, 6, 0, STR_PAD_LEFT));
            $borica->setDescription('Поръчка номер ' . $order->number);
            $borica->setEmail('dev@weband.bg');
            $data = $borica->getData(1);

            //            return view('checkout.borica_process', compact('data'));
            /*return response()->json([
                'success' => true,
                'borica_form' => view('shop::boxes.borica-form', compact('data'))->render()
            ]);*/
            $email = $this->getEmail();

            $request->session()->put('refresh', 'denied');
            return view('checkout.success', compact("order", "email", "data"));
        }

        return redirect(URL::signedRoute('success', ['order' => $order->number]));
    }

    public function hasFreeDelivery($products)
    {
        if (app()->bound('debugbar')) {
            debugbar()->startMeasure('hasFreeDelivery', 'Checking free delivery');
        }
        
        $cart_free_delivery = FreeDelivery::where('product_id', 0)->where('type', 0)->first();
        if ($cart_free_delivery && $cart_free_delivery->hasCartDiscount(floatval(Cart::total()))) {
            if (app()->bound('debugbar')) {
                debugbar()->info('Free delivery from cart total discount', [
                    'cart_total' => Cart::total(),
                    'free_delivery_id' => $cart_free_delivery->id
                ]);
            }
            return true;
        }
        
        foreach ($products as $cart_product) {
            $product = Item::find($cart_product->id);
            if (!$product) {
                if (app()->bound('debugbar')) {
                    debugbar()->warning('Product not found in database', [
                        'cart_product_id' => $cart_product->id,
                        'cart_product_name' => $cart_product->name ?? 'N/A'
                    ]);
                }
                continue;
            }
            
            $has_free_delivery = $product->hasFreeDelivery();
            
            if (app()->bound('debugbar')) {
                debugbar()->addMessage([
                    'product_id' => $product->id,
                    'product_name' => $product->name ?? $product->title ?? 'N/A',
                    'has_free_delivery' => $has_free_delivery,
                    'cart_qty' => $cart_product->qty ?? 0
                ], 'Free Delivery Check');
            }
            
            if ($has_free_delivery) {
                if (app()->bound('debugbar')) {
                    debugbar()->info('Free delivery found for product', [
                        'product_id' => $product->id,
                        'product_name' => $product->name ?? $product->title ?? 'N/A',
                        'cart_product_id' => $cart_product->id
                    ]);
                    debugbar()->stopMeasure('hasFreeDelivery');
                }
                return $has_free_delivery;
            }
        }
        
        if (app()->bound('debugbar')) {
            debugbar()->info('No free delivery found for any product');
            debugbar()->stopMeasure('hasFreeDelivery');
        }
        
        return false;
    }

    public function success(Request $request, Order $order)
    {
        if (!$request->hasValidSignature()) {
            abort(401);
        }
        $email = $this->getEmail();
        $data = [];
        if ($order->payment == 5 && $order->leasing_id) {
            $tbi = new TBI;
            $leasing_data = $tbi->getApplicationData($order);
            if (!$leasing_data['error'] && isset($leasing_data['downpayment']) && !blank($leasing_data['downpayment'])) {
                $order->leasing_down_payment = floatval($leasing_data['downpayment']);
                $order->admin_note = 'Лизингът е с първоначална вноска: ' . priceFormat($leasing_data['downpayment']) . ' лв.';
                $order->save();
            }
        }

        return view('checkout.success', compact("order", "email", "data"));
    }

    private function generateOrderNumber()
    {
        $number = '';
        for ($count = 1; $count <= 9; $count++) {
            $number .= mt_rand(1, 9);
        }

        if (Order::where('number', $number)->exists()) {
            return $this->generateOrderNumber();
        }

        return $number;
    }

    public function hasFreeDeliveryProduct()
    {
        $has_free_delivery =  (hasFreeDelivery() || (getFree() > 0));
        return response()->json(['success' => true, 'data' => $has_free_delivery]);
    }
}
