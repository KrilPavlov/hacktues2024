<?php

namespace App\Services;

use App\Models\Item;
use App\Models\ItemType;
use App\Models\Order;
use App\Models\OrderBilling;
use App\Models\OrderHistory;
use App\Models\OrderItem;
use App\Models\OrderShipping;
use App\Models\OrderUser;
use App\Models\UserBilling;
use App\Models\UserShipping;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Auth;

class B2bOrderService
{
    public function store($number, $user_id, $quantity, $total, $invoice, $shipping_method, $text, $status_id, $payment, $currency = 'EUR')
    {
        $order = new Order;
        $order->type = 1;
        $order->number = $number;
        $order->user = $user_id;
        $order->quantity = $quantity;
        $order->amount = $total;
        $order->inv = $invoice;
        $order->b2b_delivery_method = $shipping_method;
        $order->message = $text;
        $order->status = $status_id;
        $order->date = time();
        $order->payment = $payment;
        $order->currency = $currency;
        $order->rate = getRate($currency);
        $order->save();

        return $order;
    }

    public function insertOrderHistory(Order $order)
    {
        $orderHistory = new OrderHistory;
        $orderHistory->orders = $order->id;
        $orderHistory->user = null;
        $orderHistory->operation = 'Регистриране на нова поръчка';
        $orderHistory->date = time();
        $orderHistory->save();
    }

    public function insertOrderUser(Order $order, $mail, $first_name, $surname, $phone)
    {
        $orderUser = new OrderUser;
        $orderUser->order = $order->id;;
        $orderUser->email = $mail;
        $orderUser->name = $first_name;
        $orderUser->surname = $surname;
        $orderUser->phone = $phone;
        $orderUser->save();
    }

    public function insertUserShipping($user_id, $country, $state, $city, $zip, $address)
    {
        $shipping = new UserShipping;
        $shipping->user = $user_id;
        $shipping->country = $country;
        $shipping->state = $state;
        $shipping->city = $city;
        $shipping->zip = $zip;
        $shipping->address = $address;
        $shipping->save();

        return $shipping;
    }

    public function insertOrderShipping(Order $order, UserShipping $shipping)
    {
        $orderShipping = new OrderShipping;
        $orderShipping->order = $order->id;
        $orderShipping->country = $shipping->country;
        $orderShipping->state = $shipping->state;
        $orderShipping->city = $shipping->city;
        $orderShipping->zip = $shipping->zip;
        $orderShipping->address = $shipping->address;
        $orderShipping->save();

        return $orderShipping;
    }

    public function insertUserBilling($user_id, $company, $vat, $country, $state, $city, $zip, $address)
    {
        $billing = new UserBilling;
        $billing->user = $user_id;
        $billing->company = $company;
        $billing->vat = $vat;
        $billing->country = $country;
        $billing->state = $state;
        $billing->city = $city;
        $billing->zip = $zip;
        $billing->address = $address;
        $billing->save();

        return $billing;
    }

    public function insertOrderBilling(Order $order, UserBilling $billing)
    {
        $orderBilling = new OrderBilling;
        $orderBilling->order = $order->id;
        $orderBilling->company = $billing->company;
        $orderBilling->vat = $billing->vat;
        $orderBilling->country = $billing->country;
        $orderBilling->state = $billing->state;
        $orderBilling->city = $billing->city;
        $orderBilling->zip = $billing->zip;
        $orderBilling->address = $billing->address;
        $orderBilling->save();

        return $orderBilling;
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
        // This is a B2B order, so use getFinalPriceB2b
        $basePrice = $item->getFinalPriceB2b(false, $cartProduct->qty);
        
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

    public function insertB2bOrderItem($cartProduct, Order $order)
    {
        // Get the current item to ensure we use the latest price in EUR
        $item = Item::withoutGlobalScopes()->find($cartProduct->id);
        
        // Get item types/colors IDs from cart
        $typeIds = [];
        if (isset($cartProduct->options['types']) && $cartProduct->options['types']->count()) {
            $typeIds = array_merge($typeIds, $cartProduct->options['types']->pluck('id')->toArray());
        }
        if (isset($cartProduct->options['color']) && $cartProduct->options['color']->id) {
            $typeIds[] = $cartProduct->options['color']->id;
        }
        
        // Get types/colors prices from database (always in EUR) instead of cart
        $typesSum = 0;
        if (!empty($typeIds)) {
            $itemTypes = ItemType::whereIn('id', $typeIds)->get();
            $typesSum = $itemTypes->sum('price');
        }
        
        // Get the current final price from the item (always in EUR)
        // This is a B2B order, so use getFinalPriceB2b
        $basePrice = $item->getFinalPriceB2b(false, $cartProduct->qty);
        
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
