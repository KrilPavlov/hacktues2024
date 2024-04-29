<?php

namespace App\Models;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'orders_items';
    public $timestamps = false;

    // Relations
    public function orderRelation()
    {
        return $this->belongsTo(Order::class, 'order');
    }

    public function itemRelation()
    {
        return $this->belongsTo(Item::class, 'item')->withoutGlobalScopes();
    }

    public function getOrderedItemTypes(){
        if($this->type){
            return ItemType::whereIn('id', unserialize($this->type))->get();
        }
        return null;
    }
    public function itemAdminRelation()
    {
        return Item::withoutGlobalScopes()->findOrFail($this->item);
    }

    // Helper functions
    public function getItemName()
    {
        return $this->itemAdminRelation()->name;
    }

    public function getImagePath($size = 'Small'){
        return $this->itemAdminRelation()->getImagePath($size);
    }

    public function getItemOptionsArray()
    {
        $options = [];

        if ($this->type) {
            $type = unserialize($this->type);

            $types = ItemType::whereIn('id', $type)->get();

            foreach ($types as $itemType) {
                $option = [];
                if ($itemType->class == 1) {
                    $option['type'] = 'Цвят';
                } else {
                    $option['type'] = $itemType->value;
                }

                $option['name'] = $itemType->name;

                $options[] = $option;
            }
        }

        return $options;
    }

    public function getItemOptions()
    {
        $string = '';
        $types = null;

        if ($this->type) {
            // if(!is_string($this->type)){
            //     $types = ItemType::withoutGloblScopes()->where()
            // }
            // else{
            $type = unserialize($this->type);
            $types = ItemType::whereIn('id', $type)->get();
            // }

            foreach ($types as $itemType) {
                $string .= ' | ';

                if ($itemType->class == 1) {
                    $string .= 'Цвят: ';
                } else {
                    $string .= $itemType->value . ': ';
                }

                $string .= '<em style="color:#999;">'.$itemType->name.'</em>';
            }
        }

        return $string;
    }

    public function getPrice()
    {
        return number_format($this->price, 2);
    }

    public function getPriceConverted()
    {
        $price = convertCurrency($this->getPrice(), $this->orderRelation->currency);

        return priceFormat($price/$this->orderRelation->rate);
    }

    public function getTotalPrice()
    {
        $price = number_format($this->price, 2, '.', '');
        $total = $price * $this->quantity;
        return priceFormat($total);
    }

    public function getTotalPriceConverted()
    {
        $total = $this->getTotalPrice();
        $total = $total / $this->orderRelation->rate;

        return priceFormat($total);
    }
}
