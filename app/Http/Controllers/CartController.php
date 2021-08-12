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
        Cart::add($item->id, $item->name, 1, $item->getFinalPrice(), 0, ['image' => $item->getImagePath('Small'), 'weight' => $item->delivery]);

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
        // Calculate VAT
        $vat = Cart::total() / 120;
        $vat *= 20;
        $vat = number_format(round($vat, 2), 2, '.', '');

        // Delivery prices
        $weight = round($this->getTotalWeight(), 2);

        return [
            'products' => Cart::content(),
            'total' => Cart::total(),
            'tax' => $vat,
            'weight' => $weight
        ];
    }

    private function getTotalWeight()
    {
        return Cart::content()->sum(function($item) {
            return $item->options->weight * $item->qty;
        });
    }
}
