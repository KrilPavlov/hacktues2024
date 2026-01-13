<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileOrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $orders = Auth::user()->orders()->orderByDesc('date')->with('statusRelation', 'billing')->get();

        return view('auth.purchases', compact("orders"));
    }

    public function show(Order $order)
    {
        $order->load([
            'itemsRelation.itemRelation',
            'statusRelation',
            'billing.stateRelation',
            'shipping.stateRelation'
        ]);

        if (isB2b()) {
            return view('auth.purchase-b2b', compact("order"));
        }

        return view('auth.purchase', compact("order"));
    }

    public function downloadPdf(Order $order) 
    {
        if (Auth::check() && !Auth::user()->hasRole('admin')) {
            abort(403);
        }

        if(Storage::disk('pdfs')->exists('pdfs/'.$order->file)){
            return Storage::disk('pdfs')->download('pdfs/'.$order->file);
        }

        return redirect()->back()->with('error', 'Документът не е открит.');
    }

    public function downloadStockBill(Order $order)
    {
        if (Auth::check() && $order->user != Auth::id()) {
            abort(403);
        }

        $path = readlink(storage_path('app/stock_bills'));

        header('Content-Disposition: attachment; filename="'.$order->stock_bill_file.'"');
        readfile('/'.$path.'/'.$order->stock_bill_file);
    }

    public function downloadInvoice(Order $order)
    {
        if (Auth::check() && $order->user != Auth::id()) {
            abort(403);
        }

        $path = readlink(storage_path('app/invoice_files'));

        header('Content-Disposition: attachment; filename="'.$order->invoice_file.'"');
        readfile('/'.$path.'/'.$order->invoice_file);
    }
}
