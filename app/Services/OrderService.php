<?php


namespace App\Services;


use App\Models\Order;
use App\Models\OrderHistory;
use App\Models\OrderItem;

class OrderService
{
    public function insertOrderHistory(Order $order)
    {
        $orderHistory = new OrderHistory;
        $orderHistory->orders = $order->id;
        $orderHistory->user = null;
        $orderHistory->operation = 'Регистриране на нова поръчка';
        $orderHistory->date = time();
        $orderHistory->save();
    }

    public function insertOrderItem($cartProduct, Order $order)
    {
        $orderItem = new OrderItem;
        $orderItem->order = $order->id;
        $orderItem->item = $cartProduct->id;
        $orderItem->quantity = $cartProduct->qty;
        if ($cartProduct->options->types->count() || $cartProduct->options->color) {
            $type = [];
            if ($cartProduct->options->types->count()) {
                $type = array_merge($cartProduct->options->types->pluck('id')->toArray(), $type);
            }
            if ($cartProduct->options->color) {
                $type = array_merge([$cartProduct->options->color->id], $type);
            }

            $orderItem->type = serialize($type);
        } else {
            $orderItem->type = null;
        }
        $orderItem->price = number_format($cartProduct->price, 2, '.', '');
        $orderItem->save();
    }
}
