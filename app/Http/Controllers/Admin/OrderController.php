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
use App\Models\OrderHistory;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;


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
    }

    public function submit()
    {
    }

    public function show(Order $order)
    {

        $statuses = Status::all();
        return view('admin.orders.show', compact('order', 'statuses'));
    }

    public function edit(Order $order)
    {
        // $statuses = Status::all();
        // return view('admin.orders.edit', compact('order', 'statuses'));
        return view('admin.orders.edit', compact('order'));
    }

    public function update()
    {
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
            ->addColumn('check', function ($orders) {
                return '';
            })
            ->addColumn('status', function ($orders) {
                return $orders->getHTMLStatus();
            })
            ->addColumn('number', function ($order) {
                return $order->number;
            })
            ->addColumn('final_price', function ($order) {
                $price = $order->getProductsTotal();
                if (!$order->free_delivery) {
                    return priceFormat($order->getProductsTotal() + $order->delivery_price) . ' лв.';
                }
                return priceFormat($price, 2, '.', '') . ' лв.';
            })
            ->addColumn('names', function ($order) {
                return $order->orderUser->name . ' ' . $order->orderUser->surname;
            })
            ->addColumn('email', function ($order) {
                return $order->orderUser->email;
            })
            ->addColumn('phone', function ($order) {
                return $order->orderUser->phone;
            })
            ->addColumn('tracking', function ($order) {
                return $order->tracking;
            })
            ->addColumn('date', function ($order) {
                $carbonDate = Carbon::createFromTimestamp($order->date);
                return $carbonDate->format('d/m/Y H:i');
            })
            ->addColumn('action', function ($order) {
                $showRoute = route('admin.orders.show', $order->number);
                // $deleteRoute = route('admin.orders.destroy', $order->number);
                $rowId = 'orders-' . $order->number;
                return view('components.admin.datatables.actions', compact("showRoute", "rowId"));
            })
            ->rawColumns(['action', 'status'])
            ->make(true);
    }

    public function getEditDatatable(Request $request)
    {
        if ($request->filled('id')) {
            $items = OrderItem::where('order', $request->id)->get();

            return DataTables::of($items)
                ->addIndexColumn()
                ->addColumn('image', function ($item) {
                    $imagePath = $item->getImagePath();
                    return "<img src='$imagePath' alt='' width='100' height='70'>";
                })
                ->addColumn('item', function ($item) {
                    return $item->itemAdminRelation()->name;
                })
                ->addColumn('code', function ($item) {
                    return $item->itemAdminRelation()->code;
                })
                ->addColumn('qty', function ($item) {
                    return $item->quantity;
                })
                ->addColumn('price', function ($item) {
                    return $item->getPrice() . ' лв.';
                })
                ->addColumn('final_price', function ($item) {
                    return $item->getTotalPrice() . ' лв.';
                })
                ->addColumn('action', function ($item) {
                    $removeItem = $item;
                    // // $deleteRoute = route('admin.orders.destroy', $order->number);
                    // $rowId = 'orders-' . $order->number;
                    // return view('components.admin.datatables.actions', compact("showRoute", "rowId"));
                    $rowId = 'item-order-' . $item->id;
                     return view('components.admin.datatables.actions', compact("removeItem", "rowId"));
                })
                ->rawColumns(['action', 'image'])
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
                ->addColumn('action', function ($item) use ($order){
                    $addItem = $item;
                    $rowId = 'item-' . $item->id;
                     return view('components.admin.datatables.actions', compact("addItem", "rowId", "order"));
                })
                ->rawColumns(['action', 'item'])
                ->make(true);
        }
    }

    public function destroy()
    {

    }

    public function addItemToOrder(Order $order, Item $item){
        if(OrderItem::where('order', $order->id)->where('item', $item->id)->exists()){
            return response()->json(['message' => 'Продуктът вече е добавен към поръчката.']);
        }
        if($item->quantity < 1){
            return response()->json(['message' => 'Няма достатъчно наличност.']);
        }
        $order_item = new OrderItem;
        $order_item->order = $order->id;
        $order_item->item = $item->id;
        $order_item->quantity = 1;
        $order_item->price = $item->getFinalPrice();
        $order_item->save();

        $order_history = new OrderHistory;
        $order_history->orders = $order->id;
        $order_history->user = Auth::user()->id;
        $order_history->operation = 'Добавен нов продукт';
        $order_history->date = Carbon::now()->timestamp;
        $order_history->save();
        return response()->json(['success' => 'Успешно добавихте продукт', 'message' => 'Продуктът вече е добавен към поръчката.']);
    }

    public function removeItemFromOrder(OrderItem $item){
        if($item){
            $item->delete();
            return response()->json(['success' => true, ]);
        }
        return response()->json(['success' => false, ]);
    }
}
