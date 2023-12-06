<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class DiscountController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        return view('admin.discounts.index');
    }

    public function store()
    {
    }

    public function edit()
    {
    }

    public function update()
    {
    }

    public function destroy(Discount $discount){
        if($discount){
            $discount->delete();
            return response()->json(['success' => true, 'message' => 'Успешно изтри отстъпката.']);
        }
        return response()->json(['success' => false, 'message' => 'Отстъпката не е открита'], 404);

    }

    public function getDatatable(Request $request)
    {
        $discounts = Discount::when($request->filled('name') && mb_strlen($request->input('name')) > 2, function ($query) use ($request) {
            $query->where('code', 'like', '%' . $request->input('name') . '%');
        })->orderBy('id', 'desc');

        return DataTables::of($discounts)
            ->addColumn('select', function ($discount) {
                return null;
            })
            ->addColumn('code', function ($discount) {
                return $discount->code;
            })
            ->addColumn('value', function ($discount) {
                return $discount->value . ' ' . $discount->getTypeSymb();
            })
            ->addColumn('times', function ($discount) {
                if($discount->max){
                    return $discount->use . ' / ' . $discount->max;
                }
                return $discount->use;
            })
            ->addColumn('action', function ($discount) {
                //$showRoute = route('admin.discounts.show', $order->number);
                $deleteRoute = route('admin.discounts.destroy', $discount);
                $rowId = 'discount-' . $discount->id;
                return view('components.admin.datatables.actions', compact("rowId", "deleteRoute"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
