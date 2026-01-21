<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use App\Notifications\PromocodeNotification;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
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

    public function store(Request $request)
    {
        $request->validate(
            [
                'code' => 'required|string|min:5|max:10|unique:codes',
                'type' => 'required',
                'code_value' => 'required',
                'email' => 'email|nullable',
            ],
            [
                'code.required' => 'Полето за кода е празно.',
                'code.unique' => 'Вече има такъв код.',
                'code.min' => 'Кодът е твърде къс.',
                'code.max' => 'Кодът е твърде дълъг.',
                'type.reqiured' => 'Моля посочете типа на отстъпката.',
                'code_value.required' => 'Полето за стойност е празно.',
                'email.email' => 'Въведете правилен имейл.',
            ]
        );
        $code = new Discount;
        $code->code = $request->code;
        $code->type = $request->type;
        $code->value = $request->code_value;
        $code->mail = $request->email;
        if ($request->date) {
            $code->date = DateTime::createFromFormat('d.m.Y', $request->date)->getTimestamp();
        }
        $code->max = $request->available_qty;
        $code->save();

        if (!blank($request->email)) {
            try {
                Notification::route('mail', $request->email)->notify(new PromocodeNotification($code));
            } catch (\Throwable $e) {
                Log::error('Failed to send promocode notification email', [
                    'discount_id' => $code->id,
                    'email' => $request->email,
                    'error' => $e->getMessage(),
                ]);
            }
        }
        return redirect()->route('admin.discounts.index')->with('success', "Кодът беше създаден.");
    }

    public function edit($id)
    {
        $code = Discount::findOrFail($id);
        if ($code) {
            return response()->json(['code' => $code, 'date' => $code->date ? date('d.m.Y', $code->date) : null]);
        }
        return redirect()->back()->with('error', "Има грешка.");
    }

    public function update(Request $request, Discount $discount)
    {
        $request->validate(
            [
                'code' => 'required|string|min:5|max:10|unique:codes,code,' . $discount->id,
                'type' => 'required',
                'code_value' => 'required',
                'email' => 'email|nullable',
            ],
            [
                'code.required' => 'Полето за кода е празно.',
                'code.unique' => 'Вече има такъв код.',
                'code.min' => 'Кодът е твърде къс.',
                'code.max' => 'Кодът е твърде дълъг.',
                'type.required' => 'Моля посочете типа на отстъпката.',
                'code_value.required' => 'Полето за стойност е празно.',
                'email.email' => 'Въведете правилен имейл.',

            ]
        );

        $discount->code = $request->code;
        $discount->mail = $request->email;
        $discount->type = $request->type;
        $discount->value = $request->code_value;
        $discount->max = $request->available_qty;
        if ($request->date) {
            $discount->date = DateTime::createFromFormat('d.m.Y', $request->date)->getTimestamp();
        } else {
            $discount->date = null;
        }
        $discount->save();

        return redirect()->route('admin.discounts.index')->with('success', "Кодът беше редактиран.");
    }

    public function destroy(Discount $discount)
    {
        if ($discount) {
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
                if ($discount->type == 1) { // Percentage
                    return $discount->value . ' %';
                } else { // Fixed amount
                    return dualPriceFormat($discount->value);
                }
            })
            ->addColumn('times', function ($discount) {
                if ($discount->max) {
                    return $discount->use . ' / ' . $discount->max;
                }
                return $discount->use;
            })
            ->addColumn('action', function ($discount) {
                //$showRoute = route('admin.discounts.show', $order->number);
                $deleteRoute = route('admin.discounts.destroy', $discount);
                $editModal = route('admin.discounts.edit', $discount->id);
                $editModalRoute = route('admin.discounts.update', $discount);
                $rowId = 'discount-' . $discount->id;
                return  view('components.admin.datatables.actions', compact("rowId", "deleteRoute", "editModal", "editModalRoute"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
