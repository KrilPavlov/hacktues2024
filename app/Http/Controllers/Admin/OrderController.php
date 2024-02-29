<?php

namespace App\Http\Controllers\Admin;

use App\Libraries\Gensoft;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;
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
    public function index()
    {
        $statuses = Status::all();
        return view('admin.orders.index', compact('statuses'));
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
        // dd($request->all());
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
        $order->save();
        $order->updateAmount();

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
        return redirect()->route('admin.orders.index')->with('success', 'Успешно създадена поръчка');
    }

    public function show(Order $order)
    {
        $weight = $order->getWeight();
        $packages = $order->getPackages();
        $statuses = Status::all();
        $delivery_method = $order->getDeliveryMethodKeyAndName()['key'] ?? null;
        $city_name = $order->getDeliveryCityName();
        return view('admin.orders.show', compact('order', 'statuses', 'weight', 'packages', 'city_name', 'delivery_method'));
    }

    public function edit(Order $order)
    {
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
        if ($order->canEdit()) {
            $states = State::all();
            $quantity = $order->itemsRelation()->count();
            $delivery_method = $order->getDeliveryMethodKeyAndName()['key'] ?? null;
            $order->locked_to = now()->addSeconds(6);
            $order->locked_by = Auth::id();
            $order->save();
            return view('admin.orders.edit', compact('order', 'states', 'quantity', 'delivery_method'));
        }
        $user = User::find($order->locked_by);
        $user_names = $user->name . " " . $user->surname;
        return redirect()->back()->with('error', 'Към момента поръчката се редактира от ' . $user_names . '.');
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
        $order->updateAmount();
        $order->generatePdf($order->b2b_delivery_method);
        $order->save();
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
                            ->orWhere('phone', 'like', '%' . $request->input('name') . '%');
                    })
                        ->orWhere('number', 'like', '%' . $request->input('name') . '%');
                });
            })
            ->orderByDesc('id');

        return DataTables::of($orders)
            ->addColumn('check', function ($order) {
                return '';
            })
            ->addColumn('status', function ($order) {
                return $order->getHTMLStatus();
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
                return priceFormat($order->amount) . ' лв.';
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
                        $item_types = ItemType::whereIn('id', unserialize($item->type))->get();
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
                    return $item->getPrice() . ' лв.';
                })
                ->addColumn('final_price', function ($item) {
                    return $item->getTotalPrice() . ' лв.';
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
            $name = explode(' ', $request->names);
            $order->orderUser->delete();

            $new_user_details = new OrderUser;
            $new_user_details->order = $order->id;
            $new_user_details->name = $name[0] ?? null;
            $new_user_details->surname = $name[1] ?? null;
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
        $order->billing->zip = $request->izip;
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

        if (array_key_exists('OrderID', $response)) {
            $order->gensoft = $response['OrderID'];
            $order->status = 4;
            $order->save();

            return redirect()->back()->with('success', 'Успешно изпратено към GENSOFT');
        }

        $message = 'Няма съобщение';
        if (array_key_exists('Message', $response)) {
            $message = $response['Message'];
        }
        return redirect()->back()->with('error', 'Възникна грешка с изпращането към gensoft: ' . $message);
    }

    public function updateLockTime(Request $requet, Order $order)
    {
        $order->locked_to = now()->addSeconds(6);
        $order->save();
        return response()->json(['success' => true]);
    }

    public function printOrderDocument(Order $order)
    {
        if ($order->status == 6) {
            $order->status = 5;
            $order->save();
        }
        return $order->printOrderDocument();
    }
}
