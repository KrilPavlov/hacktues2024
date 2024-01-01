<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;
use App\Models\Status;
use Illuminate\Http\JsonResponse;
use App\Models\Item;
use App\Models\OrderFast;
use App\Models\OrderHistory;
use App\Models\OrderItem;
use App\Models\OrderUser;
use Illuminate\Support\Facades\Auth;
use App\Models\State;
use PhpOffice\PhpSpreadsheet\Calculation\MathTrig\Exp;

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
        $order->user = Auth::user()->id;
        $order->number = $this->generateOrderNumber();
        $order->date = time();
        $order->quantity = 0;
        $order->amount = 0;
        $order->payment = 1;
        $order->delivery_price = 0.00;
        $order->save();
        return view('admin.orders.create', compact('order', 'states'));
    }

    public function store(Request $request, Order $order)
    {
    }

    public function show(Order $order)
    {
        $weight = $order->getWeight();
        $packages = $order->getPackages();
        $statuses = Status::all();
        $city_name = $order->getDeliveryCityName();
        return view('admin.orders.show', compact('order', 'statuses', 'weight', 'packages', 'city_name'));
    }

    public function edit(Order $order)
    {
        $states = State::all();
        $quantity = $order->itemsRelation()->count();
        return view('admin.orders.edit', compact('order', 'states', 'quantity'));
    }

    public function createFromFastOrder(OrderFast $fast_order)
    {
        $item = Item::withoutGlobalScopes()->findOrFail($fast_order->item);
        if ($fast_order->count() > 0) {
            $states = State::all();
            $order = new Order;
            $order->user = Auth::user()->id;
            $order->number = $this->generateOrderNumber();
            $order->date = time();
            $order->amount = $item->getFinalPrice() * $fast_order->quantity;
            $order->payment = 1;
            $order->delivery_price = 0.00;
            $order->quantity = $fast_order->quantity;
            $order->message = $fast_order->address;
            $order->save();

            $order_item = new OrderItem;
            $order_item->order = $order->id;
            $order_item->item = $fast_order->item;
            $order_item->quantity = $fast_order->quantity;
            $order_item->price = $item->getFinalPrice();
            $order_item->save();

            $customer_names = explode(' ', $fast_order->name);
            $order_user = new OrderUser;
            $order_user->name = $customer_names[0] ?? ' ';
            $order_user->surname = $customer_names[1] ?? ' ';
            $order_user->phone = $fast_order->phone;
            $order_user->email = $fast_order->email;
            $order_user->order =  $order->id;
            $order_user->save();

            $states = State::all();

            $order_history = "Получаване на данни от бърза поръчка с ID: $fast_order->id.";
            $order->createEventByAdmin($order_history);
            return view('admin.orders.create', compact('order', 'states'));
        }
    }

    public function update(Order $order)
    {
        return redirect()->route('admin.orders.index');
    }

    public function getDatatable(Request $request)
    {
        $orders = Order::latest('id')
            ->when($request->filled('daterange'), function ($query) use ($request) {
                $dates = explode(' - ', $request->daterange);
                if ($dates[0] !== 'Invalid date' && $dates[1] !== 'Invalid date') {
                    $startDate = Carbon::createFromFormat('d/m/Y', $dates[0])->startOfDay()->timestamp;
                    $endDate = Carbon::createFromFormat('d/m/Y', $dates[1])->endOfDay()->timestamp;
                    $query->whereBetween('date', [$startDate, $endDate]);
                }
            })
            ->when($request->filled('name') && mb_strlen($request->input('name')) > 2, function ($query) use ($request) {
                $query->where(function ($query) use ($request) {
                    $query->whereHas('orderUser', function ($query) use ($request) {
                        $query->where('name', 'like', '%' . $request->input('name') . '%')
                            ->orWhere('surname', 'like', '%' . $request->input('name') . '%')
                            ->orWhere('phone', 'like', '%' . $request->input('name') . '%');
                    })
                        ->orWhere('number', 'like', '%' . $request->input('name') . '%');
                });
            })
            ->when($request->filled('status') && $request->status != "all", function ($query) use ($request) {
                $query->whereHas('statusRelation', function ($query) use ($request) {
                    $query->where('id', $request->input('status'));
                });
            });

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
                    return $item->itemAdminRelation()->name;
                })
                ->addColumn('code', function ($item) {
                    return $item->itemAdminRelation()->code;
                })
                ->addColumn('qty', function ($item) {
                    return '<input type=number class="form-control input_quantity" name="qty" value="' . $item->quantity . '" data-route=' . route('admin.orders.item-quantity-update') . '  data-item-id="' . $item->id . '">';
                    //return $item->quantity;
                })
                ->addColumn('price', function ($item) {
                    return $item->getPrice() . ' лв.';
                })
                ->addColumn('final_price', function ($item) {
                    return $item->getTotalPrice() . ' лв.';
                })
                ->addColumn('action', function ($item) {
                    $removeItem = $item->id;
                    $rowId = 'item-order-' . $item->id;
                    return view('components.admin.datatables.actions', compact("removeItem", "rowId"));
                })
                ->rawColumns(['action', 'image', 'qty'])
                ->make(true);
        }
    }

    public function getAddItemsDatatable(Request $request)
    {
        if ($request->filled('id')) {
            $order = Order::where('id', $request->id)->first();
            $added_items = OrderItem::where('order', $request->id)->pluck('item');

            $items = Item::withoutGlobalScopes()->whereNotIn('id', $added_items)
                ->when($request->filled('name'), function ($query) use ($request) {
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
            $order->delete();
            return response()->json(['success' => true, 'message' => 'Успешно изтри поръчката.']);
        }
        return response()->json(['success' => false, 'message' => 'Поръчката не е открита'], 404);
    }

    public function addItemToOrder(Order $order, Item $item)
    {
        if (OrderItem::where('order', $order->id)->where('item', $item->id)->exists()) {
            return response()->json(['message' => 'Продуктът вече е добавен към поръчката.']);
        }
        if ($item->quantity < 1) {
            return response()->json(['message' => 'Няма достатъчно наличност.']);
        }
        $order_item = new OrderItem;
        $order_item->order = $order->id;
        $order_item->item = $item->id;
        $order_item->quantity = 1;
        $order_item->price = $item->getFinalPrice();
        $order_item->save();

        $item = $order_item->itemRelation;
        $item->quantity -= 1;
        $order->createEventByAdmin('Добавяне на продукт');
        return response()->json(['success' => 'Успешно добавихте продукт', 'message' => 'Продуктът вече е добавен към поръчката.']);
    }

    public function removeItemFromOrder($item)
    {
        $item = OrderItem::findOrFail($item);
        if ($item) {
            $quantity = $item->quantity;
            $order = Order::where('id', $item->order)->first();
            $item_related = Item::findOrFail($item->item);
            //dd($item_related);
            $item->delete();
            $item_related->quantity += $quantity;
            $item_related->save();
            $order->createEventByAdmin('Премахване на продукт');
            return response()->json(['success' => true,]);
        }
        return response()->json(['success' => false,]);
    }

    public function getFinalPrice(Order $order)
    {
        $final_price = 0;
        $order_items = OrderItem::where('order', $order->id)->get();
        foreach ($order_items as $item) {
            $final_price += number_format($item->quantity * $item->price);
        }
        return $final_price;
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
                    'weight' => $item->itemRelation->delivery,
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
            if ($item->quantity >= $request->qty) {
                $order->quantity = $request->qty;
                $order->save();
                $item->quantity -= $request->qty;
                $item->save();
                return response()->json(['success' => true]);
            } else {
                return response()->json(['success' => false, 'message' => 'Няма достатъчно наличност']);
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

    public function changeStatus(Request $request, Order $order){
        if($order->count()){
            $order->status = intval($request->status);
            $order->save();
            $order_history = 'Промяна на статуса на поръчката: ' . $order->getHTMLStatus();
            $order->createEventByAdmin($order_history);
            return response()->json(['success' => true, 'message' => 'Статусът е променен на ' . $order->getHTMLStatus()]);
        }
        return response()->json(['success' => false, 'message' => 'Поръчката не е намерена.']);
    }

    public function setNote(Request $request, Order $order) {
        if($order->count()){
            $order->admin_note = $request->admin_note;
            $order->save();
            $order_history = 'Добавяне на бележка: ' . $request->admin_note;
            $order->createEventByAdmin($order_history);
            return redirect()->back()->with('success', 'Бележката беше вписана.');
        }
        return redirect()->back()->with('error', 'Неуспешно вписване на бележка.');

    }
}
