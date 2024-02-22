<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\ItemType;
use App\Models\OrderFast;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;


class FastOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $statuses =
            [
                '0' => 'Нови',
                '1' => 'Приключени'
            ];
        return view('admin.fast_orders.index', compact('statuses'));
    }

    public function getDatatable(Request $request)
    {
        $orders = OrderFast::when($request->filled('daterange'), function ($query) use ($request) {
            $dates = explode(' - ', $request->daterange);
            if ($dates[0] !== 'Invalid date' && $dates[1] !== 'Invalid date') {
                $startDate = Carbon::createFromFormat('d/m/Y', $dates[0])->startOfDay()->timestamp;
                $endDate = Carbon::createFromFormat('d/m/Y', $dates[1])->endOfDay()->timestamp;
                $query->whereBetween('date', [$startDate, $endDate]);
            }
        })
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('name') . '%')
                    ->orWhere('phone', 'like', '%' . $request->input('name') . '%')
                    ->orWhere('email', 'like', '%' . $request->input('name') . '%');
            })

            ->when($request->filled('status') && $request->status != "all", function ($query) use ($request) {
                $query->where('finish', $request->input('status'));
            })->orderByDesc("id");

        return DataTables::of($orders)
            ->addColumn('check', function ($order) {
                return '';
            })
            ->addColumn('item', function ($order) {
                $addItem = Item::find($order->item);
                if(!$addItem){
                    return "Продуктът вече не е наличен!";
                }
                $options_arr = [];
                $options = null;
                if ($order->options) {
                    $options = unserialize($order->options);
                    foreach ($options as $value) {
                        $item_option = ItemType::where('id', $value)->where('item', $order->item)->first();
                        if ($item_option) {
                            array_push($options_arr, $item_option);
                        }
                    }
                }
                return view('components.admin.datatables.items_list_to_add', compact('addItem', 'options_arr'));
            })
            ->addColumn('customer', function ($order) {
                $customer = $order;
                return view('components.admin.datatables.items_list_to_add', compact('customer'));
            })
            ->addColumn('date', function ($order) {
                $carbonDate = Carbon::createFromTimestamp($order->date);
                return $carbonDate->format('d/m/Y H:i');
            })
            ->addColumn('status', function ($order) {
                return $order->finish ? '<span class="badge badge-success">Приключена</span>' : '<span class="badge badge-secondary">Нова</span>';
            })
            ->addColumn('note', function ($order) {
                $adminNote = $order;
                return view('components.admin.datatables.items_list_to_add', compact('adminNote'));
            })
            ->addColumn('action', function ($order) {
                $createOrder = route('admin.fast_orders.create', $order);
                $deleteRoute = route('admin.fast_orders.destroy', $order);
                $rowId = 'orders-' . $order->id;
                $addNote = null;
                // if($order->text){
                //     $addNote['route'] = route('adminfast_orders.add_note', $order);
                //     $addNote['tooltip'] = $order->text;
                // }
                $addItem = Item::find($order->item);
                if(!$addItem){
                    return view('components.admin.datatables.actions', compact("rowId", "deleteRoute", "addNote"));

                }
                return view('components.admin.datatables.actions', compact("rowId", "deleteRoute", "createOrder", "addNote"));
            })
            ->rawColumns(['action', 'item', 'note', 'status'])
            ->make(true);
    }

    public function destroy(OrderFast $fast_order)
    {
        if ($fast_order) {
            $fast_order->delete();
            return response()->json(['success' => true, 'message' => 'Успешно изтри поръчката.']);
        }
        return response()->json(['success' => false, 'message' => 'Поръчката не е открита'], 404);
    }

    public function storeNote(Request $request, OrderFast $order)
    {
        $order->text = $request->text;
        $order->save();
    }
}
