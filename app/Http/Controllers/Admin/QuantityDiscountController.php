<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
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
        })
            ->select('item_id') // Избираме само type_id
            ->distinct() // Вземаме само уникални type_id
            ->orderBy('id', 'desc')
            ->get();

        return DataTables::of($discounts)
            ->addColumn('select', function ($discount) {
                return null;
            })
            ->addColumn('item', function ($discount) {
                $addItem = $discount->item;
                $visibility = $addItem->getVisibilityName();
                return view('components.admin.datatables.items_list_to_add', compact('addItem', 'visibility'));
            })
            ->addColumn('range', function ($discount) {
                $discounts = QuantityDiscount::where('item_id', $discount->item_id)->get();
                $ranges = '';
                foreach ($discounts as $discount) {
                    if ($discount->is_percent) {
                        $ranges .= $discount->from . ' - ' . $discount->to . ' -> ' . $discount->value . ' %<br>';
                    } else {
                        $ranges .= $discount->from . ' - ' . $discount->to . ' -> ' . dualPriceFormat($discount->value) . '<br>';
                    }
                }
                return $ranges;
            })
            ->addColumn('action', function ($discount) {
                $deleteRoute = route('admin.quantity-discounts.destroy', $discount->item);
                $editRoute = route('admin.quantity-discounts.edit', $discount->item);
                $rowId = 'discount-' . $discount->item->id;
                return  view('components.admin.datatables.actions', compact("rowId", "deleteRoute", "editRoute"));
            })
            ->rawColumns(['action', 'range'])
            ->make(true);
    }

    public function edit(Item $item)
    {
        $discounts = QuantityDiscount::where('item_id', $item->id)->get();
        return view('admin.quantity-discounts.edit-form', compact('item', 'discounts'));
    }

    public function update(Request $request, Item $item)
    {
        $deleteDiscounts = json_decode($request->input('delete_discount'), true);
        if ($deleteDiscounts) {
            QuantityDiscount::whereIn('id', $deleteDiscounts)->delete();
        }
        if ($request->old_items) {
            foreach ($request->old_items as $key => $discount) {
                if ($discount['value'] && $discount['from'] && $discount['to']) {
                    QuantityDiscount::updateOrCreate(
                        ['id' => $key,],
                        [
                            'item_id' => $item->id,
                            'is_percent' => $discount['is_percent'],
                            'value' => $discount['value'],
                            'from' => $discount['from'],
                            'to' => $discount['to']
                        ]
                    );
                }
            }
        }
        if ($request->items) {
            foreach ($request->items as $discount) {
                if ($discount['value'] && $discount['from'] && $discount['to']) {
                    QuantityDiscount::create(
                        [
                            'item_id' => $item->id,
                            'is_percent' => $discount['is_percent'],
                            'value' => $discount['value'],
                            'from' => $discount['from'],
                            'to' => $discount['to']
                        ]
                    );
                }
            }
        }
        return redirect()->back()->with('success', 'Успешно редактирахте отстъпката.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'item_id' => 'required|integer',
                'is_percent.*' => 'required|integer',
                'value.*' => 'required|numeric',
                'from.*' => 'required|integer',
                'to.*' => 'required|integer',
            ]
        );
        foreach ($request->items as $item) {
            QuantityDiscount::create(
                [
                    'item_id' => $request->item_id,
                    'is_percent' => $item['is_percent'],
                    'value' => $item['value'],
                    'from' => $item['from'],
                    'to' => $item['to']
                ]
            );
        }

        return redirect()->back()->with('success', 'Успешно създадохте отстъпка.');
    }

    public function destroy(Item $item)
    {
        $quantity_discount = QuantityDiscount::where('item_id', $item->id)->delete();
        return response()->json(['success' => true, 'message' => 'Успешно изтрихте отстъпката!']);
    }
}
