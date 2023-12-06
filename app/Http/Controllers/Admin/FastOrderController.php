<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\OrderFast;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;


class FastOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(){
        return view('admin.fast_orders.index');
    }

    public function getDatatable(Request $request){
        $orders = OrderFast::latest('id')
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
            ->addColumn('id', function ($order) {
                return $order->id;
            })
            ->addColumn('quantity', function ($order) {
                return $order->quantity;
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
                if($order->tracking){
                    return $order->tracking;
                }
                return null;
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
}
