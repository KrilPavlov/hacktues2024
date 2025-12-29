<?php

namespace App\Http\Controllers\B2B;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'b2b.auth']);
    }

    public function index(Request $request)
    {
        $orderMap = [
            0 => 'Подразбиране',
            1 => 'Очаква плащане',
            2 => 'Платена'
        ];

        $orderInput = 0;
        if ($request->has('order') && array_key_exists($orderInput, $orderMap)) {
            $orderInput = $request->order;
        }

        if ($orderInput == 0) {
            $orders = Order::where('user', Auth::id())->where(function($query) {
                $query->whereNotNull('stock_bill_file')->orWhereNotNull('invoice_file');
            })->orderBy('date', 'desc')->get();
        } else if ($orderInput == 1) {
            $orders = Order::where('user', Auth::id())->where(function($query) {
                $query->whereNotNull('stock_bill_file')->orWhereNotNull('invoice_file');
            })->orderBy('document_paid', 'asc')->get();
        } else if ($orderInput == 2) {
            $orders = Order::where('user', Auth::id())->where(function($query) {
                $query->whereNotNull('stock_bill_file')->orWhereNotNull('invoice_file');
            })->orderBy('document_paid', 'desc')->get();
        }

        return view('auth.documents', compact("orders", "orderInput"));
    }
}
