<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function get()
    {
        return Cart::content();
    }

    public function add(Item $item)
    {
        Cart::add($item->id, $item->name, 1, $item->price, 0);

        return Cart::content();
    }

    public function remove(Request $request)
    {
        Cart::remove($request->row_id);

        return Cart::content();
    }

    public function updateQty(Request $request)
    {
        $cartItem = Cart::get($request->row_id);

        Cart::update($request->row_id, --$cartItem->qty);

        return Cart::content();
    }
}
