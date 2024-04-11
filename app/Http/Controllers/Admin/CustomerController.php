<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        return view('admin.customers.index');
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
    }

    public function edit(User $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, User $customer)
    {
        if ($customer) {
            $customer->discount = $request->percentage;
            $customer->save();
            return redirect()->route('admin.customers.index')->with('success', 'Промените бяха запазени.');
        }
        return redirect()->route('admin.customers.index')->with('error', 'Потребителят не е открит!');
    }

    public function destroy(User $customer)
    {
        if ($customer) {
            $customer->delete();
            return response()->json(['success' => true, 'message' => "Потребителят беше изтрит."]);
        }
        return response()->json(['success' => false, 'message' => "Потребителят не е открит."]);
    }
    public function getDatatable(Request $request)
    {
        $customers = User::where('admin', 0)
            ->when($request->filled('name'), function ($query) use ($request) {
                return $query->where('name', 'like', '%' . $request->input('name') . '%')
                    ->orWhere('email', 'like', '%' . $request->input('name') . '%')
                    ->orWhere('phone', 'like', '%' . $request->input('name') . '%');
            })
            ->orderBy('id', 'desc');

        return DataTables::of($customers)
            ->addIndexColumn()
            ->addColumn('name', function ($customer) {
                return $customer->name . " " . $customer->surname;
            })
            ->addColumn('phone', function ($customer) {
                return $customer->phone;
            })
            ->addColumn('email', function ($customer) {
                return $customer->email;
            })
            ->addColumn('action', function ($customer) {
                $editRoute = route('admin.customers.edit', $customer);
                $deleteRoute = route('admin.customers.destroy', $customer);
                $rowId = 'customer-' . $customer->id;
                return view('components.admin.datatables.actions', compact("editRoute", "rowId", "deleteRoute"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
