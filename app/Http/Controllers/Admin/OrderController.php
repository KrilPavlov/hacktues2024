<?php

namespace App\Http\Controllers\Admin;

use App\Libraries\Gensoft;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Libraries\TBI\TBI;
use App\Models\Discount;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Psy\TabCompletion\Matcher\FunctionDefaultParametersMatcher;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;
use App\Models\Status;
use Illuminate\Http\JsonResponse;
use App\Models\Item;
use App\Models\ItemType;
use App\Models\OrderBilling;
use App\Models\OrderFast;
use App\Models\OrderHistory;
use App\Models\OrderItem;
use App\Models\OrderShipping;
use App\Models\OrderUser;
use Illuminate\Support\Facades\Auth;
use App\Models\State;
use App\Models\User;
use App\Notifications\StatusNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Exp;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\App;
use PDF;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }
    public function index(Order $fast_order = null)
    {
        $statuses = Status::orderByDesc('sort')->get();
        return view('admin.orders.index', compact('statuses', 'fast_order'));
    }

    public function create()
    {
        $states = State::all();
        $order = new Order;
        $order->user = 0;
        $order->number = $this->generateOrderNumber();
        $order->date = time();
        $order->quantity = 0;
        $order->amount = 0;
        $order->payment = 1;
        $order->delivery_price = 0.00;
        $order->save();

        $orderBilling = new OrderBilling;
        $orderBilling->order = $order->id;
        $orderBilling->company = null;
        $orderBilling->vat = null;
        $orderBilling->state = null;
        $orderBilling->city = null;
        $orderBilling->zip = null;
        $orderBilling->address = null;
        $orderBilling->save();
        return view('admin.orders.create', compact('order', 'states'));
    }

    public function store(Request $request, Order $order)
    {
        $validatedData = $request->validate(
            [
                'names' => 'required|string|max:255',
                'phone' => 'required',
                'delivery' => 'required',
                'email' => 'required',
                'payment_method' => 'required',
            ],
            [
                'names.required' => 'Полето за име е празно.',
                'names.min' => 'Името е твърде дълго.',
                'phone.required' => 'Полето за тел. номер е празно.',
                'delivery.required' => 'Не сте избрали начин на доставка',
                'email.required' => 'Полето за имейл е празно.',
                'payment_method.required' => 'Не сте избрали начин на плащане'
            ]
        );
        if ($request->icompany) {
            $validatedData = $request->validate(
                [
                    'ivat' => 'required|string|max:15',
                    'icity' => 'required',
                    'ipost_code' => 'required',
                    'iaddress' => 'required',
                ],
                [
                    'ivat.required' => 'Полето за ЕИК/ЗДДС е празно.',
                    'icity.required' => 'Полето за град е празно (фактура).',
                    'ipost_code.required' => 'Полето за пощенски код е празно (фактура).',
                    'iaddress.required' => 'Полето за адрес е празно (фактура).',
                ]
            );
        }
        $orderShipping = new OrderShipping;
        $orderShipping->order = $order->id;;
        $orderShipping->city = $request->city_name;
        $orderShipping->zip = $request->post_code;
        $orderShipping->city_id = $request->city;
        $orderShipping->courier = $request->courier;
        $order->courier = $request->courier == "econt" ? 1 : 2;

        if ($request->delivery == 'office') {
            $orderShipping->address = $request->office_name;
            $orderShipping->office = serialize(['id' => $request->courier_office, 'name' => $request->office_name]);
        } else if ($request->delivery == 'address') {
            $orderShipping->office = null;
            $orderShipping->address = $request->address;
        } else {
            $orderShipping->office = null;
            $order->b2b_delivery_method = $request->delivery;
            if ($request->delivery == 4) {
                $orderShipping->address = $request->street . ' ' . $request->street_number;
            }
        }
        $orderShipping->save();
        $customer_names = explode(' ', $request->names);
        $order_user = new OrderUser;
        $order_user->name = $customer_names[0] ?? ' ';
        $order_user->surname = $customer_names[1] ?? ' ';
        $order_user->phone = $request->phone;
        $order_user->email = $request->email;
        $order_user->order =  $order->id;
        $order_user->save();

        $order->free_delivery = $request->free_delivery ? 1 : 0;
        $order->delivery_price = 0;
        if (!$order->free_delivery) {
            $order->delivery_price = $request->delivery_price;
        }
        $order->status = 6;
        $order->payment = $request->payment_method;
        $order->save();
        $order->updateAmount();

        $fast_order = null;
        if ($request->fast_order) {
            $fast_order = OrderFast::find($request->fast_order);
            $fast_order->finish = 1;
            $fast_order->save();
            $order_history = "Получаване на данни от бърза поръчка с ID: $fast_order->id.";
            $order->createEventByAdmin($order_history);
        } else {
            $order_history = "Регистриране на нова поръчка.";
            $order->createEventByAdmin($order_history);
        }
        $order->generatePdf();
        $fast_order = $order;
        return redirect()->route('admin.orders.index', $fast_order)->with('success', 'Успешно създадена поръчка');
    }

    public function show(Order $order)
    {
        if (!$order->isLocked()) {
            $order->lock();
        }
        $weight = $order->getWeight();
        $packages = $order->getPackages();
        $statuses = Status::orderByDesc('sort')->get();
        $delivery_method = $order->getDeliveryMethodKeyAndName()['key'] ?? null;
        $city_name = $order->getDeliveryCityName();
        $discount = $order->discount ? unserialize($order->discount) : null;

        $this->checkDownPayment($order);
        if (!$order->file) {
            $order->generatePdf();
        }
        return view('admin.orders.show', compact('order', 'statuses', 'weight', 'packages', 'city_name', 'delivery_method', 'discount'));
    }

    private function checkDownPayment($order)
    {
        if ($order->payment == 5 && $order->leasing_id && !$order->leasing_down_payment) {
            $tbi = new TBI;
            $leasing_data = $tbi->getApplicationData($order);
            if (!$leasing_data['error'] && isset($leasing_data['downpayment']) && !blank($leasing_data['downpayment'])) {
                $order->leasing_down_payment = floatval($leasing_data['downpayment']);
                $order->admin_note = 'Лизингът е с първоначална вноска: ' . dualPriceFormat($leasing_data['downpayment']);
                $order->save();
            }
        }
    }

    public function edit(Order $order)
    {
        if ($order->isLockedByAnotherUser()) {
            return redirect()->back()->with('error', 'Към момента поръчката се редактира от ' . $order->lockHolder->name . '.');
        }

        if (!$order->isLocked()) {
            $order->lock();
        }
        // if ($order && ($order->status == 2 || $order->status == 10 || $order->tracking)) {
        //     switch ($order->status) {
        //         case 2:
        //             return redirect()->back()->with('error', 'Поръчката вече е доставена. Не можете да я редактирате.');
        //             break;
        //         case 10:
        //             return redirect()->back()->with('error', 'Поръчката вече е изпратена. Не можете да я редактирате.');
        //             break;
        //     }
        //     if ($order->tracking) {
        //         return redirect()->back()->with('error', 'Поръчката вече е изпратена. Не можете да я редактирате.');
        //     }
        // }
        $states = State::all();
        $quantity = $order->itemsRelation()->count();
        $delivery_method = $order->getDeliveryMethodKeyAndName()['key'] ?? null;

        return view('admin.orders.edit', compact('order', 'states', 'quantity', 'delivery_method'));
    }

    public function createFromFastOrder(OrderFast $fast_order)
    {
        $item = Item::withoutGlobalScopes()->findOrFail($fast_order->item);
        if ($fast_order->count() > 0) {
            $states = State::all();
            $order = new Order;
            $order->user = 0;
            $order->number = $this->generateOrderNumber();
            $order->date = time();
            $order->amount = 0.00;
            $order->payment = 1;
            $order->delivery_price = 0.00;
            $order->quantity = $fast_order->quantity;
            $order->message = $fast_order->address;
            $order->save();

            $options = unserialize($fast_order->options);
            if ($options && count($options)) {
                $extras = 0;
                $this->checkIfInStock($options);
                foreach ($options as $option) {
                    $item_type = ItemType::withoutGlobalScopes()->find($option);
                    if ($item_type) {
                        $item_type->quantity -= $fast_order->quantity;
                        $item_type->save();
                        $extras += $item_type->price;
                    }
                }
                $order_item = new OrderItem;
                $order_item->order = $order->id;
                $order_item->item = $fast_order->item;
                $order_item->type = $fast_order->options;
                $order_item->quantity = $fast_order->quantity;
                $order_item->price = $item->getFinalPrice() + $extras = null;;
                $order_item->save();
                $item->quantity = $item->types->sum('quantity');
                $item->save();
            } else {
                $order_item = new OrderItem;
                $order_item->order = $order->id;
                $order_item->item = $fast_order->item;
                $order_item->quantity = $fast_order->quantity;
                $order_item->price = $item->getFinalPrice();
                $order_item->save();
                $item->quantity -= $fast_order->quantity;
                $item->save();
                //$states = State::all();
            }

            $address = $fast_order->address;
            $names = $fast_order->name;
            $orderBilling = new OrderBilling;
            $orderBilling->order = $order->id;
            $orderBilling->company = null;
            $orderBilling->vat = null;
            $orderBilling->state = null;
            $orderBilling->city = null;
            $orderBilling->zip = null;
            $orderBilling->address = null;
            $orderBilling->save();
            return view('admin.orders.create', compact('order', 'fast_order', 'address', 'names'));
        }
    }

    public function update(Request $request, Order $order)
    {
        if ($request->delivery_price == 0) {
            return back()->with('error', 'Има грешка при пресмятане на доставката!');
        }
        // if ($order->tracking) {
        //     return redirect()->back()->with('error', 'Не можете да редактиране доставка, тъй като вече има създадена товарителница за нея.');
        // }

        $validatedData = $request->validate(
            [
                'delivery' => 'required',
                'payment_method' => 'required',
                'delivery_price' => 'required'
            ],
            [
                'delivery.required' => 'Не сте избрали начин на доставка',
                'payment_method.required' => 'Не сте избрали начин на плащане',
                'delivery_price.required' => 'Не е пресметната доставката'
            ]
        );

        $orderShipping = OrderShipping::where('order', $order->id)->first();
        if (!$orderShipping) {
            $orderShipping = new OrderShipping;
            $orderShipping->order = $order->id;
        }
        $orderShipping->city = $request->city_name;
        $orderShipping->zip = $request->post_code;
        $orderShipping->city_id = $request->city;
        $orderShipping->courier = $request->courier;
        $order->b2b_delivery_method = 0;
        if ($request->delivery == 'office') {
            $orderShipping->address = $request->office_name;
            $orderShipping->office = serialize(['id' => $request->courier_office, 'name' => $request->office_name]);
        } else if ($request->delivery == 'address') {
            $orderShipping->office = null;
            $orderShipping->address = $request->address;
        } else {
            $orderShipping->office = null;
            $order->b2b_delivery_method = $request->delivery;
            if ($request->delivery == 4) {
                $orderShipping->address = $request->address;
            }
        }
        $orderShipping->save();
        $order->delivery_price = $request->delivery_price;
        $order->free_delivery = false;
        if (isset($request->free_delivery)) {
            $order->free_delivery = true;
            $order->delivery_price = null;
        }
        if (isset($request->admin_discount)) {
            $order->admin_discount = $request->admin_discount ? floatval($request->admin_discount) : 0;
        }
        $order->courier = ($request->courier == 'econt') ? 1 : 2;
        $order->payment = $request->payment_method;
        $order->updateAmount();
        $order->generatePdf($request->delivery_price);
        $order->save();
        $order->unlock();
        return redirect()->route('admin.orders.show', $order)->with('success', 'Промените бяха запазени.');
    }

    public function getDatatable(Request $request)
    {
        $orders = Order::where('type', 0)->when($request->filled('daterange'), function ($query) use ($request) {
            $dates = explode(' - ', $request->daterange);
            if ($dates[0] !== 'Invalid date' && $dates[1] !== 'Invalid date') {
                $startDate = Carbon::createFromFormat('d/m/Y', $dates[0])->startOfDay()->timestamp;
                $endDate = Carbon::createFromFormat('d/m/Y', $dates[1])->endOfDay()->timestamp;
                $query->whereBetween('date', [$startDate, $endDate]);
            }
        })
            ->when($request->filled('status') && $request->status != "all", function ($query) use ($request) {
                $query->whereHas('statusRelation', function ($query) use ($request) {
                    $query->where('id', $request->input('status'));
                });
            })
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->whereHas('orderUser', function ($query) use ($request) {
                        $query->where('name', 'like', '%' . $request->input('name') . '%')
                            ->orWhere('surname', 'like', '%' . $request->input('name') . '%')
                            ->orWhere('phone', 'like', '%' . $request->input('name') . '%')
                            ->orWhere('email', 'like', '%' . $request->input('name') . '%');
                    })
                        ->orWhere('number', 'like', '%' . $request->input('name') . '%')
                        ->orWhere('tracking', 'like', '%' . $request->input('name') . '%');
                });
            })
            ->when($request->filled('product'), function ($query) use ($request) {
                $product = $request->input('product');
                $query->whereHas('itemsRelation.itemRelation', function ($q) use ($product) {
                    $q->where('name', 'like', "%{$product}%")
                        ->orWhere('code', 'like', "%{$product}%");
                });
            })
            ->orderByDesc('id');

        return DataTables::of($orders)
            ->addColumn('check', function ($order) {
                return '';
            })
            ->addColumn('status', function ($order) {
                $status = $order->getHTMLStatus() . '<br>';

                if ($order->message) {
                    $status .= '<a type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Коментар от клиента: ' . $order->message . '">
                    <!--begin::Svg Icon | path: assets/media/icons/duotune/general/gen045.svg-->
                    <span class="svg-icon svg-icon-warning svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="black"/>
                    <rect x="11" y="17" width="7" height="2" rx="1" transform="rotate(-90 11 17)" fill="black"/>
                    <rect x="11" y="9" width="2" height="2" rx="1" transform="rotate(-90 11 9)" fill="black"/>
                    </svg></span>
                    <!--end::Svg Icon-->
                    </a>';
                }

                if ($order->admin_note) {
                    $status .= '<a type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Коментар от админ: ' . $order->admin_note . '">
                    <!--begin::Svg Icon | path: assets/media/icons/duotune/general/gen049.svg-->
                    <span class="svg-icon svg-icon-danger svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path opacity="0.3" d="M20.5543 4.37824L12.1798 2.02473C12.0626 1.99176 11.9376 1.99176 11.8203 2.02473L3.44572 4.37824C3.18118 4.45258 3 4.6807 3 4.93945V13.569C3 14.6914 3.48509 15.8404 4.4417 16.984C5.17231 17.8575 6.18314 18.7345 7.446 19.5909C9.56752 21.0295 11.6566 21.912 11.7445 21.9488C11.8258 21.9829 11.9129 22 12.0001 22C12.0872 22 12.1744 21.983 12.2557 21.9488C12.3435 21.912 14.4326 21.0295 16.5541 19.5909C17.8169 18.7345 18.8277 17.8575 19.5584 16.984C20.515 15.8404 21 14.6914 21 13.569V4.93945C21 4.6807 20.8189 4.45258 20.5543 4.37824Z" fill="black"/>
                    <path d="M12.0006 11.1542C13.1434 11.1542 14.0777 10.22 14.0777 9.0771C14.0777 7.93424 13.1434 7 12.0006 7C10.8577 7 9.92348 7.93424 9.92348 9.0771C9.92348 10.22 10.8577 11.1542 12.0006 11.1542Z" fill="black"/>
                    <path d="M15.5652 13.814C15.5108 13.6779 15.4382 13.551 15.3566 13.4331C14.9393 12.8163 14.2954 12.4081 13.5697 12.3083C13.479 12.2993 13.3793 12.3174 13.3067 12.3718C12.9257 12.653 12.4722 12.7981 12.0006 12.7981C11.5289 12.7981 11.0754 12.653 10.6944 12.3718C10.6219 12.3174 10.5221 12.2902 10.4314 12.3083C9.70578 12.4081 9.05272 12.8163 8.64456 13.4331C8.56293 13.551 8.49036 13.687 8.43595 13.814C8.40875 13.8684 8.41781 13.9319 8.44502 13.9864C8.51759 14.1133 8.60828 14.2403 8.68991 14.3492C8.81689 14.5215 8.95295 14.6757 9.10715 14.8208C9.23413 14.9478 9.37925 15.0657 9.52439 15.1836C10.2409 15.7188 11.1026 15.9999 11.9915 15.9999C12.8804 15.9999 13.7421 15.7188 14.4586 15.1836C14.6038 15.0748 14.7489 14.9478 14.8759 14.8208C15.021 14.6757 15.1661 14.5215 15.2931 14.3492C15.3838 14.2312 15.4655 14.1133 15.538 13.9864C15.5833 13.9319 15.5924 13.8684 15.5652 13.814Z" fill="black"/>
                    </svg></span>
                    <!--end::Svg Icon-->
                    </a>';
                }

                if ($order->payment != 1) {
                    switch ($order->payment) {
                        case 3:
                        case 5:
                        case 2:
                            $status .= '<a type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="' . $order->getPaymentMethodList()[$order->payment] . '">
                            <!--begin::Svg Icon | path: assets/media/icons/duotune/finance/fin001.svg-->
                            <span class="svg-icon svg-icon-success svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M20 19.725V18.725C20 18.125 19.6 17.725 19 17.725H5C4.4 17.725 4 18.125 4 18.725V19.725H3C2.4 19.725 2 20.125 2 20.725V21.725H22V20.725C22 20.125 21.6 19.725 21 19.725H20Z" fill="black"/>
                            <path opacity="0.3" d="M22 6.725V7.725C22 8.325 21.6 8.725 21 8.725H18C18.6 8.725 19 9.125 19 9.725C19 10.325 18.6 10.725 18 10.725V15.725C18.6 15.725 19 16.125 19 16.725V17.725H15V16.725C15 16.125 15.4 15.725 16 15.725V10.725C15.4 10.725 15 10.325 15 9.725C15 9.125 15.4 8.725 16 8.725H13C13.6 8.725 14 9.125 14 9.725C14 10.325 13.6 10.725 13 10.725V15.725C13.6 15.725 14 16.125 14 16.725V17.725H10V16.725C10 16.125 10.4 15.725 11 15.725V10.725C10.4 10.725 10 10.325 10 9.725C10 9.125 10.4 8.725 11 8.725H8C8.6 8.725 9 9.125 9 9.725C9 10.325 8.6 10.725 8 10.725V15.725C8.6 15.725 9 16.125 9 16.725V17.725H5V16.725C5 16.125 5.4 15.725 6 15.725V10.725C5.4 10.725 5 10.325 5 9.725C5 9.125 5.4 8.725 6 8.725H3C2.4 8.725 2 8.325 2 7.725V6.725L11 2.225C11.6 1.925 12.4 1.925 13.1 2.225L22 6.725ZM12 3.725C11.2 3.725 10.5 4.425 10.5 5.225C10.5 6.025 11.2 6.725 12 6.725C12.8 6.725 13.5 6.025 13.5 5.225C13.5 4.425 12.8 3.725 12 3.725Z" fill="black"/>
                            </svg></span>
                            <!--end::Svg Icon-->
                            </a>';
                            break;

                        case 4:
                            $status .= '<a type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="' . $order->getPaymentMethodList()[$order->payment] . '">
                            <!--begin::Svg Icon | path: assets/media/icons/duotune/finance/fin002.svg-->
                                <span class="svg-icon svg-icon-primary svg-icon-2x"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M22 7H2V11H22V7Z" fill="black"/>
                                <path opacity="0.3" d="M21 19H3C2.4 19 2 18.6 2 18V6C2 5.4 2.4 5 3 5H21C21.6 5 22 5.4 22 6V18C22 18.6 21.6 19 21 19ZM14 14C14 13.4 13.6 13 13 13H5C4.4 13 4 13.4 4 14C4 14.6 4.4 15 5 15H13C13.6 15 14 14.6 14 14ZM16 15.5C16 16.3 16.7 17 17.5 17H18.5C19.3 17 20 16.3 20 15.5C20 14.7 19.3 14 18.5 14H17.5C16.7 14 16 14.7 16 15.5Z" fill="black"/>
                                </svg></span>
                                <!--end::Svg Icon-->
                                </a>';
                            break;
                    }
                }

                if ($order->code) {
                    $code = Discount::find($order->code);
                    if ($code) {
                        $status .= '<a type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Използван купон: ' . $code->code . '">
                    <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo8/dist/../src/media/svg/icons/Shopping/Sale2.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <title>Използван купон: ' . $code->code . '</title>
                        <defs/>
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <rect x="0" y="0" width="24" height="24"/>
                            <polygon fill="#000000" opacity="0.3" points="12 20.0218549 8.47346039 21.7286168 6.86905972 18.1543453 3.07048824 17.1949849 4.13894342 13.4256452 1.84573388 10.2490577 5.08710286 8.04836581 5.3722735 4.14091196 9.2698837 4.53859595 12 1.72861679 14.7301163 4.53859595 18.6277265 4.14091196 18.9128971 8.04836581 22.1542661 10.2490577 19.8610566 13.4256452 20.9295118 17.1949849 17.1309403 18.1543453 15.5265396 21.7286168"/>
                            <polygon fill="#000000" points="14.0890818 8.60255815 8.36079737 14.7014391 9.70868621 16.049328 15.4369707 9.950447"/>
                            <path d="M10.8543431,9.1753866 C10.8543431,10.1252593 10.085524,10.8938719 9.13585777,10.8938719 C8.18793881,10.8938719 7.41737243,10.1252593 7.41737243,9.1753866 C7.41737243,8.22551387 8.18793881,7.45690126 9.13585777,7.45690126 C10.085524,7.45690126 10.8543431,8.22551387 10.8543431,9.1753866" fill="#000000" opacity="0.3"/>
                            <path d="M14.8641422,16.6221564 C13.9162233,16.6221564 13.1456569,15.8535438 13.1456569,14.9036711 C13.1456569,13.9520555 13.9162233,13.1851857 14.8641422,13.1851857 C15.8138085,13.1851857 16.5826276,13.9520555 16.5826276,14.9036711 C16.5826276,15.8535438 15.8138085,16.6221564 14.8641422,16.6221564 Z" fill="#000000" opacity="0.3"/>
                        </g>
                    </svg><!--end::Svg Icon--></span>
                        </a>';
                    }
                }
                return $status;
            })
            ->addColumn('number', function ($order) {
                return $order->number;
            })
            ->addColumn('final_price', function ($order) {
                // $price = $order->getProductsTotal();
                // if (!$order->free_delivery) {
                //     return priceFormat($order->getProductsTotal() + $order->delivery_price) . ' лв.';
                // }
                // return priceFormat($price, 2, '.', '') . ' лв.';
                return dualPriceFormat($order->amount);
            })
            ->addColumn('names', function ($order) {
                if ($order->orderUser) {
                    return $order->orderUser->name . ' ' . $order->orderUser->surname;
                }
                return null;
            })
            ->addColumn('email', function ($order) {
                if ($order->orderUser) {
                    return $order->orderUser->email;
                }
                return null;
            })
            ->addColumn('phone', function ($order) {
                if ($order->orderUser) {
                    return $order->orderUser->phone;
                }
                return null;
            })
            ->addColumn('tracking', function ($order) {
                if ($order->tracking) {
                    return $order->getTrackingLink();
                }
                return null;
            })
            ->addColumn('date', function ($order) {
                $carbonDate = Carbon::createFromTimestamp($order->date);
                return $carbonDate->format('d/m/Y H:i');
            })
            ->addColumn('action', function ($order) {
                $showRoute = route('admin.orders.show', $order->number);
                $deleteRoute = route('admin.orders.destroy', $order->number);
                $rowId = 'orders-' . $order->number;
                return view('components.admin.datatables.actions', compact("showRoute", "rowId", "deleteRoute"));
            })
            ->rawColumns(['action', 'status', 'tracking'])
            ->make(true);
    }

    public function getEditDatatable(Request $request)
    {
        if ($request->filled('id')) {
            $items = OrderItem::withoutGlobalScopes()->where('order', $request->id)->orderBy('id', 'desc')->get();

            return DataTables::of($items)
                ->addIndexColumn()
                ->addColumn('image', function ($item) {
                    $imagePath = $item->getImagePath('Small');
                    return "<img src='$imagePath' alt='' width='100' height='70'>";
                })
                ->addColumn('item', function ($item) {
                    $result = '<p>' . $item->itemAdminRelation()->name . '</p> ';
                    if ($item->type) {
                        $item_types = $item->getOrderedItemTypes();
                        foreach ($item_types as $item_type) {
                            $result .= '<div class="text-muted fs-7">' . ($item_type->class == 1 ? 'Цвят' : $item_type->value) . ': ' . $item_type->name . '</div>';
                        }
                    }
                    return $result;
                })
                ->addColumn('code', function ($item) {
                    return $item->itemAdminRelation()->code;
                })
                ->addColumn('qty', function ($item) {
                    if ($item->type) {
                        return '<input type=number class="form-control input_quantity" name="qty" value="' . $item->quantity . '" data-route=' . route('admin.orders.item-quantity-update') . '  data-item-id="' . $item->id . '" data-item-type="' . $item->type . '">';
                    }
                    return  '<input type=number class="form-control input_quantity" name="qty" value="' . $item->quantity . '" data-route=' . route('admin.orders.item-quantity-update') . '  data-item-id="' . $item->id . '">';
                    //return $item->quantity;
                })
                ->addColumn('price', function ($item) {
                    return dualPriceFormat($item->price);
                })
                ->addColumn('final_price', function ($item) {
                    return dualPriceFormat($item->price * $item->quantity);
                })
                ->addColumn('action', function ($item) {
                    $removeItem = $item;
                    $rowId = 'item-order-' . $item->id;
                    return view('components.admin.datatables.actions', compact("removeItem", "rowId"));
                })
                ->rawColumns(['action', 'image', 'qty', 'item'])
                ->make(true);
        }
    }

    public function getAddItemsDatatable(Request $request)
    {
        if ($request->filled('id')) {
            $order = Order::where('id', $request->id)->first();

            $items = Item::withoutGlobalScopes()->when($request->filled('name'), function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->where('name', 'like', '%' . $request->input('name') . '%')
                        ->orWhere('code', 'like', '%' . $request->input('name') . '%')
                        ->orWhere('ean', 'like', '%' . $request->input('name') . '%');
                });
            })->take(5)->get();

            return DataTables::of($items)
                ->addIndexColumn()
                ->addColumn('item', function ($item) {
                    $addItem = $item;
                    return view('components.admin.datatables.items_list_to_add', compact('addItem'));
                })
                ->addColumn('availability', function ($item) {
                    return $item->quantity;
                })
                ->addColumn('action', function ($item) use ($order) {
                    $addItem = $item;
                    $rowId = 'item-' . $item->id;
                    return view('components.admin.datatables.actions', compact("addItem", "rowId", "order"));
                })
                ->rawColumns(['action', 'item'])
                ->make(true);
        }
    }

    public function destroy(Order $order)
    {
        if ($order) {
            if ($order->isLockedByAnotherUser()) {
                return response()->json(['error' => true, 'message' => 'Проъчката не може да бъде изтрита, понеже е заключена от ' . $order->lockHolder->getFullName()]);
            } else {
                $orders_items = $order->itemsRelation;
                foreach ($orders_items as $item) {
                    if ($item->type) {
                        $item_types = unserialize($item->type);
                        foreach ($item_types as $item_type) {
                            $item_type = ItemType::find($item_type);
                            if ($item_type) {
                                $item_type->quantity += $item->quantity;
                                $item_type->save();
                            }
                        }
                        $item->itemRelation->quantity = $item->itemRelation->types->sum('quantity');
                    } else {
                        $item->itemRelation->quantity += $item->quantity;
                    }
                    $item->itemRelation->save();
                    $item->itemRelation->setQuantityStatus();
                    $item->delete();
                }
                if ($order->orderUser) {
                    $order->orderUser->delete();
                }
                if ($order->history) {
                    foreach ($order->history as $history) {
                        $history->delete();
                    }
                }
                if ($order->shipping) {
                    $order->shipping->delete();
                }
                $order->delete();
                return response()->json(['success' => true, 'message' => 'Успешно изтри поръчката.']);
            }
        }
        return response()->json(['success' => false, 'message' => 'Поръчката не е открита'], 404);
    }

    public function addItemToOrder(Request $request, Order $order, Item $item)
    {
        if ($item->quantity < 1) {
            return response()->json(['message' => 'Няма достатъчно наличност.']);
        }
        if (isset($request->types) && count($request->types) > 0) {
            $this->checkIfInStock($request->types);
            $item_types_keys = [];
            $extras = 0;
            foreach ($request->types as $key => $option) {
                if ($option) {
                    array_push($item_types_keys, $option);
                    $item_type = ItemType::find($option);
                    $item_type->quantity -= 1;
                    $item_type->save();
                    $extras += $item_type->price;
                }
            }
            $order_item = OrderItem::where('order', $order->id)->where('type', serialize($item_types_keys))->first();
            if ($order_item) {
                ++$order_item->quantity;
                $order_item->save();
            } else {
                $order_item = new OrderItem;
                $order_item->order = $order->id;
                $order_item->item = $item->id;
                $order_item->quantity = 1;
                $order_item->price = $item->getFinalPrice() + $extras;
                $order_item->type = serialize($item_types_keys);
                $order_item->save();
            }
            $item->quantity = $item->types->sum('quantity');
        } else {
            $order_item = OrderItem::where('order', $order->id)->where('item', $item->id)->first();
            if ($order_item) {
                ++$order_item->quantity;
                $order_item->save();
            } else {
                $order_item = new OrderItem;
                $order_item->order = $order->id;
                $order_item->item = $item->id;
                $order_item->quantity = 1;
                $order_item->price = $item->getFinalPrice();
                $order_item->save();
                --$item->quantity;
                $item->save();
            }
        }
        $item->save();
        $item->setQuantityStatus();
        $order->updateAmount();
        $order->createEventByAdmin('Добавяне на продукт');
        return response()->json(['success' => 'Успешно добавихте продукт', 'message' => 'Продуктът вече е добавен към поръчката.']);
    }

    private function checkIfInStock($types)
    {
        foreach ($types as $type) {
            if ($type) {
                $item_type = ItemType::find($type);
                if (!$item_type) {
                    return response()->json(['message' => 'Не е открита такава разновидност!']);
                }
                if ($item_type->quantity < 1) {
                    return response()->json(['message' => 'Няма достатъчно наличност от ' . $item_type->name . '!']);
                }
            }
        }
    }
    public function removeItemFromOrder(Request $request, $item)
    {
        $item = OrderItem::findOrFail($item);
        if ($item) {

            $item_related = Item::withoutGlobalScopes()->findOrFail($item->item);
            $quantity = $item->quantity;
            if ($item->type) {
                $item_types = unserialize($item->type);
                foreach ($item_types as $item_type) {
                    $item_type = ItemType::find($item_type);
                    if ($item_type) {
                        $item_type->quantity += $quantity;
                        $item_type->save();
                    }
                }
                $item_related->quantity = $item_related->types->sum('quantity');
            } else {
                $item_related->quantity += $quantity;
            }
            $item_related->setQuantityStatus();
            $item_related->save();
            $item->delete();
            $order = Order::where('id', $item->order)->first();
            $order->updateAmount();
            $order->createEventByAdmin('Премахване на продукт');
            return response()->json(['success' => true,]);
        }
        return response()->json(['success' => false,]);
    }

    // public function getFinalPrice(Order $order)
    // {
    //     $final_price = 0;
    //     $order_items = OrderItem::where('order', $order->id)->get();
    //     foreach ($order_items as $item) {
    //         $final_price += number_format($item->quantity * $item->price);
    //     }
    //     return $final_price;
    // }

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

    public function cancellOrder(Order $order)
    {
        $order->delete();
        return response()->json(['success' => true]);
    }

    public function getJsonOrderItems($order_number)
    {
        $order = Order::withoutGlobalScopes()->where('number', $order_number)->first();
        if ($order) {
            $items = $order->itemsRelation->map(function ($item) {
                return [
                    'item' => $item->item,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'weight' => $item->itemRelation ? $item->itemRelation->delivery : 0,
                ];
            });
        }
        return response()->json($items);
    }

    public function quantityUpdate(Request $request)
    {
        $order = OrderItem::findOrFail($request->item_id);
        if ($order) {
            $item = $order->itemRelation;
            $curr_quantity = $item->quantity + $order->quantity;

            if ($order->type) {
                $item_types = unserialize($order->type);
                foreach ($item_types as $item_type) {
                    $item_type = ItemType::findOrFail($item_type);
                    $all_available_quantity = $order->quantity + $item_type->quantity;
                    if ($all_available_quantity >= $request->qty) {
                        $item_type->quantity = $all_available_quantity - $request->qty;
                        $item_type->save();
                    } else {
                        return response()->json(['success' => false, 'message' => 'Няма достатъчно наличност. Промените не са запазени.']);
                    }
                }
                $order->quantity = $request->qty;
                $order->save();
                $item->quantity = $item->types->sum('quantity');
                $item->save();
                $order->orderRelation->updateAmount();
                $item->setQuantityStatus();
                return response()->json(['success' => true]);
            } else if ($curr_quantity >= $request->qty) {
                $order->quantity = $request->qty;
                $order->save();
                $item->quantity = $curr_quantity - $request->qty;
                $item->save();
                $order->orderRelation->updateAmount();
                $item->setQuantityStatus();
                return response()->json(['success' => true]);
            } else {
                return response()->json(['success' => false, 'message' => 'Няма достатъчно наличност. Промените не са запазени.']);
            }
        }
    }

    public function userEditStore(Request $request)
    {
        if (isset($request->order_number)) {
            $order = Order::where('number', $request->order_number)->first();
            if ($order->orderUser) {
                $order->orderUser->delete();
            }

            $new_user_details = new OrderUser;
            $new_user_details->order = $order->id;
            $new_user_details->name = $request->name ?? 'Непосочено';
            $new_user_details->surname = $request->surname ?? 'Непосочено';
            $new_user_details->email = $request->email;
            $new_user_details->phone = $request->phone;
            $new_user_details->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false, 'message' => 'Поръчката не е намерена.']);
    }

    public function changeStatus(Request $request, Order $order)
    {
        if ($order->count()) {
            $order->status = intval($request->status);
            $order->save();
            $order_history = 'Промяна на статуса на поръчката: ' . $order->getHTMLStatus();
            $order->createEventByAdmin($order_history);
            if ($request->notify == "true") {
                try {
                    Notification::route('mail', $order->orderUser->email)->notify(new StatusNotification($order, $order->statusRelation->name));
                } catch (\Throwable $e) {
                    Log::error('Failed to send status notification email', [
                        'order_id' => $order->id,
                        'order_number' => $order->number,
                        'customer_email' => $order->orderUser->email ?? null,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
            return response()->json(['success' => true, 'message' => 'Статусът е променен на ' . $order->getHTMLStatus()]);
        }
        return response()->json(['success' => false, 'message' => 'Поръчката не е намерена.']);
    }

    public function setNote(Request $request, Order $order)
    {
        if ($order->count()) {
            $order->admin_note = $request->admin_note;
            $order->save();
            $order_history = 'Добавяне на бележка: ' . $request->admin_note;
            $order->createEventByAdmin($order_history);
            return redirect()->back()->with('success', 'Бележката беше вписана.');
        }
        return redirect()->back()->with('error', 'Неуспешно вписване на бележка.');
    }

    public function addInvoice(Request $request, Order $order)
    {
        $validated = $request->validate(
            [
                'icompany' => 'required',
                'ivat' => 'required',
                'icity' => 'required',
                'ipost_code' => 'required',
                'iaddress' => 'required',
            ],
        );

        $order->billing->company = $request->icompany;
        $order->billing->vat = $request->ivat;
        $order->billing->city = $request->icity;
        $order->billing->zip = $request->ipost_code;
        $order->billing->address = $request->iaddress;
        $order->billing->save();

        return redirect()->back()->with('success', 'Фактурата беше запазена');
    }
    public function getPdf(Order $order)
    {
        if (Storage::disk('pdfs')->exists('pdfs/' . $order->file)) {
            return Storage::disk('pdfs')->download('pdfs/' . $order->file);;
        }
        return redirect()->back()->with('error', 'Не съществува такъв файл!');
    }

    // public function addDiscount(Order $order, Request $request){
    //     if($order){
    //         $admin_discount['type'] = $request->discount_type;
    //         $admin_discount['value'] = $request->discount_value;
    //         $order->admin_discount = serialize($admin_discount);
    //         $order->save();
    //         return redirect()->back()->with('success', 'Отстъпката беше добавена.');
    //     }
    //     return redirect()->back()->with('success', 'Възникна грешка.');
    // }

    public function send(Order $order)
    {
        $gensoft = new Gensoft;
        $response = $gensoft->sendOrder($order);

        if (is_array($response) && array_key_exists('OrderID', $response)) {
            $order->gensoft = $response['OrderID'];
            $order->status = 4;
            $order->save();

            return redirect()->back()->with('success', 'Успешно изпратено към GENSOFT');
        }

        $message = 'Няма съобщение';
        if (is_array($response) && array_key_exists('Message', $response)) {
            $message = $response['Message'];
        } elseif ($response === null || !is_array($response)) {
            $message = 'Липсва отговор от GENSOFT (грешка при връзка, празен или невалиден отговор)';
        }

        Log::channel('gensoft')->error('Order: ' . $order->number . ' - ' . $message);
        return redirect()->back()->with('error', 'Възникна грешка с изпращането към gensoft: ' . $message);
    }

    public function updateLockTime(Request $requet, Order $order)
    {
        $order->locked_to = now()->addSeconds(6);
        $order->save();
        return response()->json(['success' => true]);
    }

    public function printOrderDocument(Order $order, Request $request)
    {
        if ($order->status == 6) {
            $order->status = 5;
            $order->save();
            if ($request->send_notification == 1) {
                try {
                    Notification::route('mail', $order->orderUser->email)->notify(new StatusNotification($order, $order->statusRelation->name));
                } catch (\Throwable $e) {
                    Log::error('Failed to send status notification email (printOrderDocument)', [
                        'order_id' => $order->id,
                        'order_number' => $order->number,
                        'customer_email' => $order->orderUser->email ?? null,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
        return $order->printOrderDocument();
    }
}
