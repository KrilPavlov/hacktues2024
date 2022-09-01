<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class Item extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $category = '-';

        if ($this->categories->count()) {
            $category = $this->categories->first()->name;
        }

        $canBuy = true;
        if (isB2b()) {
            if ($this->qty > 0) {
                if ($this->minimum_quantity > 1) {
                    $canBuy = false;
                } else {
                    $canBuy = true;
                }
            } else {
                $canBuy = false;
            }
        } else {
            if ($this->quantity > 0) {
                $canBuy = true;
            } else {
                $canBuy = false;
            }
        }

        return [
            'image' => $this->getImage(),
            'name' => $this->name,
            'url' => route('items.show', $this->url),
            'price' => $this->getFinalPrice(),
            'code' => $this->code,
            'category' => $category,
            'has_options' => ($this->hasTypes() || $this->hasColors()),
            'can_buy' => $canBuy,
            'add_to_cart_route' => route('cart.add', $this->url)
        ];
    }
}
