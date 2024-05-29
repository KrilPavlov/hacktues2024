<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ItemType;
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
            } else {
                $all_ok = false;
            }
        }
        return $all_ok ? redirect()->route('admin.orders.index_all')->with('success', 'Статусите бяха променени.') : redirect()->route('admin.orders.index_all')->with('success', 'Не всички статуси бяха променени.');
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
                    if ($item->type) {
                        $item_types = unserialize($item->type);
                        foreach ($item_types as $item_type) {
                            $item_type = ItemType::find($item_type);
                            if ($item_type) {
                                $item_type->quantity += $item->quantity;
                                $item_type->save();
                            }
                        }
                        $item->itemRelation->quantity = $item->itemRelation->types->sum('quantity');
                    } else {
                        $item->itemRelation->quantity += $item->quantity;
                    }
                    $item->itemRelation->save();
                    $item->itemRelation->setQuantityStatus();
                    $item->delete();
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
            } else {
                $all_ok = false;
            }
        }
        return $all_ok ? redirect()->route('admin.orders.index_all')->with('success', 'Поръчките бяха изтрити.') : redirect()->route('admin.orders.index_all')->with('success', 'Не всички поръчки бяха изтрити.');
    }
}
