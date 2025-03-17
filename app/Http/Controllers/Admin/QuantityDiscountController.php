<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuantityDiscount;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;


class QuantityDiscountController extends Controller
{
    public function index()
    {
        return view('admin.quantity-discounts.index');
    }

    public function getDatatable(Request $request)
    {
        $discounts = QuantityDiscount::when($request->filled('name'), function ($query) use ($request) {
            $query->whereHas('item', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->input('name') . '%');
            });
        })->orderBy('id', 'desc');

        return DataTables::of($discounts)
            ->addColumn('select', function ($discount) {
                return null;
            })
            ->addColumn('item', function ($discount) {
                $addItem = $discount->item;
                $visibility = $addItem->getVisibilityName();
                return view('components.admin.datatables.items_list_to_add', compact('addItem', 'visibility'));
            })
            ->addColumn('from', function ($discount) {
                return $discount->from;
            })
            ->addColumn('to', function ($discount) {
                return $discount->to;
            })
            ->addColumn('value', function ($discount) {
                return $discount->value . ($discount->is_percent ? ' %' : ' лв.');
            })
            ->addColumn('final_price', function ($discount) {
                $item = $discount->item;
                $item_price = $item->getFinalPrice();
                $final_price = $discount->is_percent ? $item_price - ($item_price * ($discount->value / 100)) : $item_price - $discount->value;
                return priceFormat($final_price) . ' лв.';
            })
            ->addColumn('action', function ($discount) {
                $deleteRoute = route('admin.quantity-discounts.destroy', $discount);
                $editModal = route('admin.quantity-discounts.edit', $discount->id);
                $editModalRoute = route('admin.quantity-discounts.update', $discount);
                $rowId = 'discount-' . $discount->id;
                return  view('components.admin.datatables.actions', compact("rowId", "deleteRoute", "editModal", "editModalRoute"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function edit($id)
    {
        $discount = QuantityDiscount::findOrFail($id);
        if ($discount) {
            return response()->json(['discount' => $discount, 'date' => $discount->date ? date('d.m.Y', $discount->date) : null]);
        }
        return redirect()->back()->with('error', "Има грешка.");
    }

    public function update(Request $request, QuantityDiscount $quantity_discount)
    {
        $validated = $request->validate(
            [
                'is_percent' => 'required|integer',
                'value' => 'required|numeric',
                'from' => 'required|integer',
                'to' => 'required|integer',
            ]
        );
        $quantity_discount->update($request->all());
        return redirect()->back()->with('success', 'Успешно редактирахте отстъпката.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'item_id' => 'required|integer',
                'is_percent' => 'required|integer',
                'value' => 'required|numeric',
                'from' => 'required|integer',
                'to' => 'required|integer',
            ]
        );
        QuantityDiscount::create($request->all());

        return redirect()->back()->with('success', 'Успешно създадохте отстъпка.');
    }

    public function destroy(QuantityDiscount $quantityDiscount)
    {
        $quantityDiscount->delete();
        return response()->json(['success' => true, 'message' => 'Успешно изтрихте отстъпката!']);
    }
}
