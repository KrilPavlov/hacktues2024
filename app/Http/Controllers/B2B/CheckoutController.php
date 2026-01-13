<?php

namespace App\Http\Controllers\B2B;

use App\Http\Controllers\Controller;
use App\Http\Requests\B2B\StoreOrderRequest;
use App\Models\B2bCart;
use App\Models\Country;
use App\Models\DbCart;
use App\Models\Item;
use App\Models\State;
use App\Models\Order;
use App\Models\OrderShipping;
use App\Models\Status;
use App\Models\UserShipping;
use App\Services\B2bOrderService;
use App\Traits\Settings;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

class CheckoutController extends Controller
{
    use Settings;

    /**
     * @var B2bOrderService
     */
    private $b2bOrderService;

    public function __construct(B2bOrderService $b2bOrderService)
    {
        $this->middleware(['auth', 'b2b.auth']);
        $this->b2bOrderService = $b2bOrderService;
    }

    public function index()
    {
        $countries = Country::all();
        $states = State::where('country', 1)->orderBy('name')->get();
        $free = getFree();
        $billings = Auth::user()->billings;
        $shippings = Auth::user()->shippings;

        $cart = B2bCart::where('user_id', Auth::id())->first();
        $items = $cart ? $cart->getContent() : collect();

        return view('checkout.checkout-b2b', compact('states', 'free', 'billings', 'shippings', 'countries', 'items'));
    }

    public function store(StoreOrderRequest $request)
    {
        if (B2bCart::where('user_id', Auth::id())->exists()) {
            $cart = B2bCart::where('user_id', Auth::id())->first();
        } else {
            return redirect()->back()->withErrors(['cart' => 'Количката е празна.']);
        }

        $total = $cart->total(2, '.', '');

        foreach ($cart->getContent() as $cartProduct) {
            $item = Item::withoutGlobalScopes()->find($cartProduct->id);
            if (!$item) {
                $errors[] = 'Продуктът ' . $cartProduct->options['code'] . ' не съществува. Моля премахнете го от количката.';
                continue;
            }

            $user_related_warehouse = Auth::user()->operatorRelation;
            $item_qty = 0;

            if ($user_related_warehouse) {
                $item_qty = $item->getWarehouseQuantity($user_related_warehouse->warehouse);
            }

            if ($cartProduct->qty > $item_qty) {
                $errors[] = 'Недостатъчна наличност на ' . $item->code . '. Налично количество: '. $item_qty .'. Моля смъкнете количеството или премахнете продукта от количката.';
            }
        }

        if (!empty($errors)) {
            return redirect()->back()->withErrors(['cart' => $errors]);
        }

        // Default status
        $status = Status::where('type', 1)->first();

        DB::beginTransaction();

        $number = $this->generateOrderNumber();
        $order = $this->b2bOrderService->store($number, Auth::id(), Cart::count(), $total, $request->invoice, $request->shipping_method, $request->text, $status->id, $request->payment, 'EUR');

        $this->b2bOrderService->insertOrderHistory($order);
        $this->b2bOrderService->insertOrderUser($order, $request->email, $request->first_name, $request->surname, $request->phone);

        if ($request->shipping_method == 4 || $request->shipping_method == 1) {
            if ($request->shipping_details) {
                $shipping = Auth::user()->shippings()->where('id', $request->shipping_details)->first();
            } else {
                $shipping = $this->b2bOrderService->insertUserShipping(Auth::id(), $request->shipping_country, $request->shipping_state, $request->shipping_city, $request->shipping_post_code, $request->shipping_address);
            }

            $orderShipping = $this->b2bOrderService->insertOrderShipping($order, $shipping);
        }

        if ($request->invoice) {
            if ($request->invoice_details) {
                $billing = Auth::user()->billings()->where('id', $request->invoice_details)->first();
            } else {
                $billing = $this->b2bOrderService->insertUserBilling(Auth::id(), $request->invoice_company, $request->invoice_uic, $request->billing_country, $request->invoice_state, $request->invoice_city, $request->invoice_post_code, $request->invoice_address);
            }

            $orderBilling = $this->b2bOrderService->insertOrderBilling($order, $billing);
        }

        // Insert order items
        foreach ($cart->content() as $cartProduct) {
            $this->b2bOrderService->insertB2bOrderItem($cartProduct, $order);
        }

        DB::commit();
        // TODO send mail

        // clear cart
        $cart->clear();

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
        for ($count = 1; $count <= 9; $count++) {
            $number .= mt_rand(1, 9);
        }

        if (Order::where('number', $number)->exists()) {
            return $this->generateOrderNumber();
        }

        return $number;
    }
}
