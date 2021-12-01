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
        if ($cartProduct->options->types->count()) {
            $orderItem->type = serialize($cartProduct->options->types->pluck('id')->toArray());
        } else {
            $orderItem->type = null;
        }
        $orderItem->price = number_format($cartProduct->price, 2, '.', '');
        $orderItem->save();
    }
}
