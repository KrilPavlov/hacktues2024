<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderMassUpdateController extends Controller
{
    public function __construct()
    {
        $this->middleware("admin");
    }
    public function update(Request $request)
    {
        $orders_ids = $request->orders;
        $all_ok = true;
        foreach ($orders_ids as $order) {
            $order = Order::findOrFail($order);
            if ($order) {
                $order->status = $request->status;
                $order->save();
                $order_history = 'Промяна на статуса на поръчката: ' . $order->getHTMLStatus();
                $order->createEventByAdmin($order_history);
            }
            else{
                $all_ok = false;
            }
        }
        return $all_ok ? redirect()->route('admin.orders.index')->with('success', 'Статусите бяха променени.') : redirect()->route('admin.orders.index')->with('success', 'Не всички статуси бяха променени.');

    }
    public function removeOrder(Request $request)
    {
        $orders_ids = $request->orders;
        $all_ok = true;
        foreach ($orders_ids as $order) {
            $order = Order::findOrFail($order);
            if ($order) {
                $orders_items = $order->itemsRelation;
                foreach ($orders_items as $item) {
                    $item->itemRelation->quantity += $item->quantity;
                    $item->itemRelation->save();
                }
                if ($order->orderUser) {
                    $order->orderUser->delete();
                }
                if ($order->history) {
                    foreach ($order->history as $history) {
                        $history->delete();
                    }
                }
                if ($order->shipping) {
                    $order->shipping->delete();
                }
                $order->delete();
            }
            else {
                $all_ok = false;
            }
        }
        return $all_ok ? redirect()->route('admin.orders.index')->with('success', 'Поръчките бяха изтрити.') : redirect()->route('admin.orders.index')->with('success', 'Не всички поръчки бяха изтрити.');
    }
}
