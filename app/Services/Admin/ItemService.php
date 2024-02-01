<?php


namespace App\Services\Admin;


use App\Models\Item;

class ItemService
{
    public function update(array $data, Item $item)
    {
        $item->status = $data['status'];
        $item->name = $data['name'];
        $item->code = $data['code'];
        $item->ean = $data['ean'];
        $item->s_code = $data['s_code'];
        $item->quantity = $data['quantity'];
        $item->weight = $data['weight'];
        $item->description = $data['description'];

        $item->price = $data['price'];
        $item->value = $data['b2b_price'];
        $item->promo = $data['promo'];
        $item->fdate = $data['fdate'];
        $item->tdate = $data['tdate'];
        $item->save();

        return $item;
    }
}
