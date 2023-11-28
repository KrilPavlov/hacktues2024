<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;
use App\Models\Status;
use Illuminate\Http\JsonResponse;




class OrderController extends Controller
{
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

    public function show()
    {
    }

    public function edit()
    {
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

        // if ($request->filled('daterange')) {
        //     $dates = explode(' - ', $request->daterange);
        //     if($dates[0] != 'Invalid date'){
        //     $startDate = Carbon::createFromFormat('d/m/Y', $dates[0])->startOfDay()->timestamp;
        //     $endDate = Carbon::createFromFormat('d/m/Y', $dates[1])->endOfDay()->timestamp;
        //     $orders = Order::whereBetween('date', [$startDate, $endDate]);

        //     }

        // }
        // if ($request->filled('name') && strlen($request->filled('name')) > 2) {
        //     $orders->whereHas('orderUser', function ($query) use ($request) {
        //         $query->where('name', 'like', '%' . $request->input('name') . '%')
        //             ->orWhere('phone', 'like', '%' . $request->input('name') . '%');
        //     })
        //         ->orWhere('number', 'like', '%' . $request->input('name') . '%');
        // }



        return DataTables::of($orders)
        
            ->addColumn('check', function ($orders) {
                return '';
            })
            ->addColumn('status', function ($orders) {
                return '<span class="badge badge-' . $orders->statusRelation->badge . '">' . $orders->statusRelation->name . '</span>';
            })
            ->addColumn('number', function ($order) {
                return $order->number;
            })
            ->addColumn('final_price', function ($order) {
                $price = $order->getProductsTotal();
                if (!$order->free_delivery) {
                    return $order->getProductsTotal() + $order->delivery_price . ' лв.';
                }
                return $price . ' лв.';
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
            // ->addColumn('action', function ($order) {
            //     $editRoute = route('admin.orders.edit', $order->number);
            //     $deleteRoute = route('admin.orders.destroy', $order->number);
            //     $rowId = 'orders-' . $order->number;
            //     return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            // })
            // ->rawColumns(['action'])
            ->rawColumns(['status'])
            ->make(true);
    }

    public function destroy()
    {
    }
}
