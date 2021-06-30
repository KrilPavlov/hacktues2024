<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function get()
    {
        return $this->cartResponse();
    }

    public function add(Item $item)
    {
        Cart::add($item->id, $item->name, 1, $item->getFinalPrice(), 0, ['image' => asset('images/cart-image.png')]);

        return $this->cartResponse();
    }

    public function remove(Request $request)
    {
        Cart::remove($request->row_id);

        return $this->cartResponse();
    }

    public function removeQty(Request $request)
    {
        $cartItem = Cart::get($request->row_id);

        Cart::update($request->row_id, --$cartItem->qty);

        return $this->cartResponse();
    }

    public function addQty(Request $request)
    {
        $cartItem = Cart::get($request->row_id);

        Cart::update($request->row_id, ++$cartItem->qty);

        return $this->cartResponse();
    }

    private function cartResponse()
    {
        return [
            'products' => Cart::content(),
            'total' => Cart::total()
        ];
    }
}
