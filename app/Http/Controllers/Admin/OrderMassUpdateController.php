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
        $notUpdatedOrders = [];
        foreach ($orders_ids as $order) {
            $order = Order::findOrFail($order);
            if ($order) {
                if ($order->isLockedByAnotherUser()) {
                    $all_ok = false;
                    $notUpdatedOrders[] = $order;
                } else {
                    $order->status = $request->status;
                    $order->save();
                }
                $order_history = 'Промяна на статуса на поръчката: ' . $order->getHTMLStatus();
                $order->createEventByAdmin($order_history);
            } else {
                $all_ok = false;
            }
        }

        if (!empty($notUpdatedOrders)) {
            session()->flash('notUpdatedOrders', $notUpdatedOrders);
        }

        return $all_ok ? redirect()->route('admin.orders.index')->with('success', 'Статусите бяха променени.') : redirect()->route('admin.orders.index')->with('success', 'Не всички статуси бяха променени.');
    }
    public function removeOrder(Request $request)
    {
        $orders_ids = $request->orders;
        $all_ok = true;
        $notUpdatedOrders = [];
        foreach ($orders_ids as $order) {
            $order = Order::findOrFail($order);
            if ($order) {
                if ($order->isLockedByAnotherUser()) {
                    $all_ok = false;
                    $notUpdatedOrders[] = $order;
                } else {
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
                }
            } else {
                $all_ok = false;
            }
        }

        if (!empty($notUpdatedOrders)) {
            session()->flash('notUpdatedOrders', $notUpdatedOrders);
        }

        return $all_ok ? redirect()->route('admin.orders.index')->with('success', 'Поръчките бяха изтрити.') : redirect()->route('admin.orders.index')->with('success', 'Не всички поръчки бяха изтрити.');
    }
}
