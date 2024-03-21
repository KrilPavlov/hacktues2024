<?php

namespace App\Http\Controllers\Admin;

use App\Models\Statistic;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderUser;
use App\Models\User;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Calculation\TextData\Format;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;

class StatisticController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    private  $startDate;
    private $endDate;

    public function __construct()
    {
        $this->middleware('admin');
    }
    public function index()
    {
        $startDate = session('startDate', Carbon::now()->subMonth());
        $endDate = session('endDate', Carbon::now());

        $daterange = session('daterange', Carbon::now()->subMonth()->format('d/m/Y') . ' - ' . Carbon::now()->format('d/m/Y'));
        // dd($daterange);
        $sells = Order::select(DB::raw('DATE_FORMAT(FROM_UNIXTIME(date), "%d-%m-%Y") as order_date'), DB::raw('SUM(amount) as total_amount'), DB::raw('COUNT(*) as order_count'))
            ->where('type', 0)
            ->where('status', 2)
            ->whereBetween('date', [$startDate->getTimestamp(), $endDate->getTimestamp()])
            ->get();

        $amount = $sells->sum('total_amount');
        $orders = $sells->first()->order_count;

        $new_users = User::where(function ($query) use ($startDate, $endDate) {
            $query->whereBetween('date', [$startDate->getTimestamp(), $endDate->getTimestamp()])
                ->orWhereBetween(DB::raw("UNIX_TIMESTAMP(registered_at)"), [$startDate->getTimestamp(), $endDate->getTimestamp()]);
        })->count();

        return view('admin.statistics.index', compact('amount', 'orders', 'daterange', 'new_users'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Statistic  $statistic
     * @return \Illuminate\Http\Response
     */
    public function show(Statistic $statistic)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Statistic  $statistic
     * @return \Illuminate\Http\Response
     */
    public function edit(Statistic $statistic)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Statistic  $statistic
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Statistic $statistic)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Statistic  $statistic
     * @return \Illuminate\Http\Response
     */
    public function destroy(Statistic $statistic)
    {
        //
    }
    public function getSells()
    {
        $startDate = session('startDate', Carbon::now()->subMonth());
        $endDate = session('endDate', Carbon::now());
        $allDates = [];
        $currentDate = $startDate->copy();
        while ($currentDate->lte($endDate)) {
            $allDates[] = $currentDate->format('d-m-Y');
            $currentDate->addDay();
        }

        $sells = Order::select(DB::raw('DATE_FORMAT(FROM_UNIXTIME(date), "%d-%m-%Y") as order_date'), DB::raw('SUM(amount) as total_amount'), DB::raw('COUNT(*) as order_count'))
            ->where('type', 0)
            ->where('status', 2)
            ->whereBetween('date', [$startDate->getTimestamp(), $endDate->getTimestamp()])
            ->groupBy('order_date')
            ->get();

        $sells = $sells->map(function ($sell) {
            $sell->total_amount = priceFormat($sell->total_amount);
            return $sell;
        });
        $combinedData = [];
        foreach ($allDates as $date) {
            $foundSell = $sells->firstWhere('order_date', $date);

            if ($foundSell) {
                $combinedData[] = [
                    'order_date' => $date,
                    'total_amount' => $foundSell->total_amount,
                    'order_count' => $foundSell->order_count,
                ];
            } else {
                $combinedData[] = [
                    'order_date' => $date,
                    'total_amount' => priceFormat(0),
                    'order_count' => 0,
                ];
            }
        }

        $data = [
            'amount' => array_column($combinedData, 'total_amount'),
            'dates' => array_column($combinedData, 'order_date'),
            'total_sales' => priceFormat(array_sum(array_column($combinedData, 'total_amount'))),
            'order_count' => array_sum(array_column($combinedData, 'order_count'))
        ];
        return response()->json($data);
    }

    public function getTopProductsDatatable()
    {
        $startDate = session('startDate', Carbon::now()->subMonth());
        $endDate = session('endDate', Carbon::now());

        $orders = Order::where('type', 0)
            ->where('status', 2)
            ->whereBetween('date', [$startDate->getTimestamp(), $endDate->getTimestamp()])
            ->pluck('id')->toArray();

        $items = OrderItem::whereIn('order', $orders)
            ->select(
                'item',
                DB::raw('COUNT(DISTINCT `order`) as orders_count'),
                DB::raw('COUNT(*) as total_sales'),
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(quantity * price) as total_amount')
            )
            ->groupBy('item')
            ->orderBy('total_quantity', 'desc')
            ->limit(10)
            ->get();

        return DataTables::of($items)
            ->addColumn('item', function ($item) {
                $addItem = $item->itemAdminRelation();
                if($addItem){
                    return view('admin.statistics.components.item', compact('addItem'));
                }
                return "Продуктът вече не съществува.";
            })
            ->addColumn('orders', function ($item) {
                return  $item->orders_count;
            })
            ->addColumn('qty', function ($item) {
                return  $item->total_quantity;
            })
            ->addColumn('amount', function ($item) {
                return  priceFormat($item->total_amount) . ' лв.';
            })
            ->rawColumns(['item'])
            ->make(true);
    }

    public function oldVsNewUsers()
    {
        $startDate = session('startDate', Carbon::now()->subMonth());
        $endDate = session('endDate', Carbon::now());

        $new_users_cnt = Order::join('users', 'orders.user', '=', 'users.id')
            ->where('orders.type', 0)
            ->where('orders.status', 2)
            ->whereBetween('orders.date', [$startDate->getTimestamp(), $endDate->getTimestamp()])
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('users.date', [$startDate->getTimestamp(), $endDate->getTimestamp()])
                    ->orWhereBetween(DB::raw("UNIX_TIMESTAMP(users.registered_at)"), [$startDate->getTimestamp(), $endDate->getTimestamp()]);
            })
            ->get();

        $old_users_cnt = Order::join('users', 'orders.user', '=', 'users.id')
            ->where('orders.type', 0)
            ->where('orders.status', 2)
            ->whereBetween('orders.date', [$startDate->getTimestamp(), $endDate->getTimestamp()])
            ->where(function ($query) use ($startDate) {
                $query->where('users.date', '<', $startDate->getTimestamp())
                    ->orWhereRaw("UNIX_TIMESTAMP(users.registered_at) < ?", [$startDate->getTimestamp()]);
            })
            ->get();

        $undefined_orders_amount = Order::where('type', 0)
            ->where('status', 2)
            ->where('user', 0)
            ->whereBetween('date',[$startDate->getTimestamp(), $endDate->getTimestamp()])
            ->get();

        $data = [
            'new_users_cnt' => $new_users_cnt->sortByDesc('id')->first(),
            'new_users_orders_cnt' => $new_users_cnt->count(),
            'old_users_cnt' => $old_users_cnt->unique('user')->count(),
            'old_users_orders_cnt' => $old_users_cnt->count(),
            'new_users_amount' => priceFormat($new_users_cnt->sum('amount')),
            'old_users_amount' => priceFormat($old_users_cnt->sum('amount')),
            'undefined_users_amount' => priceFormat($undefined_orders_amount->sum('amount')),
            'undefined_users_orders_cnt' => $undefined_orders_amount->count()
        ];
        return response()->json($data);
    }

    public function setDates(Request $request)
    {
        if ($request->datepicker) {
            $startDate = Carbon::now()->subMonth();
            $endDate = Carbon::now();
            $dateRangeArray = explode(" - ", $request->datepicker);
            if ($dateRangeArray[0] != $dateRangeArray[1]) {
                $startDate = Carbon::createFromFormat('d/m/Y', $dateRangeArray[0])->startOfDay();
                $endDate = Carbon::createFromFormat('d/m/Y', $dateRangeArray[1])->endOfDay();
            }
            session(['startDate' => $startDate, 'endDate' => $endDate, 'daterange' => $request->datepicker]);
        }
        return redirect()->route('admin.statistics.index');
    }

    public function getTopLocations()
    {
        $startDate = session('startDate', Carbon::now()->subMonth());
        $endDate = session('endDate', Carbon::now());

        $locations = Order::leftJoin('orders_shippings', 'orders.id', '=', 'orders_shippings.order')
            ->select(
                DB::raw('COALESCE(orders_shippings.zip, SUBSTRING_INDEX(orders_shippings.address, " ", 1)) AS shipping_identifier'),
                DB::raw('COUNT(*) as order_count'),
                DB::raw('orders_shippings.city as city'),
                DB::raw('SUM(orders.amount) as total_amount')
            )
            ->where('orders.type', 0)
            ->where('orders.status', 2)
            ->whereBetween('orders.date', [$startDate->getTimestamp(), $endDate->getTimestamp()])
            ->groupBy('shipping_identifier')
            ->orderByDesc('order_count')
            ->limit(10)
            ->get();

        $locations = $locations->map(function ($location) {
            if ($location['city']) {
                $location['shipping_identifier'] = $location['city'];
            }
            $location['total_amount'] = priceFormat($location['total_amount']);
            return $location;
        });

        return DataTables::of($locations)
            ->addColumn('location', function ($location) {
                return $location->shipping_identifier;
            })
            ->addColumn('orders_qty', function ($location) {
                return  $location->order_count;
            })
            ->addColumn('amount', function ($location) {
                return  $location->total_amount . ' лв.';
            })
            ->make(true);
    }
}
