<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemType;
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
        // Get the current item to ensure we use the latest price in EUR
        $item = Item::withoutGlobalScopes()->find($cartProduct->id);
        
        // Get item types/colors IDs from cart
        $typeIds = [];
        if ($cartProduct->options->types && $cartProduct->options->types->count()) {
            $typeIds = array_merge($typeIds, $cartProduct->options->types->pluck('id')->toArray());
        }
        if ($cartProduct->options->color && $cartProduct->options->color->id) {
            $typeIds[] = $cartProduct->options->color->id;
        }
        
        // Get types/colors prices from database (always in EUR) instead of cart
        $typesSum = 0;
        if (!empty($typeIds)) {
            $itemTypes = ItemType::whereIn('id', $typeIds)->get();
            $typesSum = $itemTypes->sum('price');
        }
        
        // Get the current final price from the item (always in EUR)
        // Use isB2b() to determine pricing method since order type might not be set yet
        if (isB2b()) {
            // B2B order
            $basePrice = $item->getFinalPriceB2b(false, $cartProduct->qty);
        } else {
            // Regular order - apply quantity discount like in CartController
            $final_price = $item->getFinalPrice();
            $quantity_discount = $item->getQuantityDiscount($cartProduct->qty, $final_price);
            $basePrice = $final_price - $quantity_discount;
        }
        
        // Add item types/colors price
        $finalPrice = floatval($basePrice) + floatval($typesSum);
        
        $orderItem = new OrderItem;
        $orderItem->order = $order->id;
        $orderItem->item = $cartProduct->id;
        $orderItem->quantity = $cartProduct->qty;
        if (!empty($typeIds)) {
            $orderItem->type = serialize($typeIds);
        } else {
            $orderItem->type = null;
        }
        // Use the recalculated price from the item model (always in EUR)
        $orderItem->price = number_format($finalPrice, 2, '.', '');
        $orderItem->save();
    }
}
