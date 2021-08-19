<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'orders_items';
    public $timestamps = false;

    // Relations
    public function itemRelation()
    {
        return $this->belongsTo(Item::class, 'item');
    }

    // Helper functions
    public function getItemName()
    {
        return $this->itemRelation->name;
    }

    public function getItemOptions()
    {
        $string = '';

        if ($this->type) {
            $type = unserialize($this->type);

            $types = ItemType::whereIn('id', $type)->get();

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

    public function getTotalPrice()
    {
        $total = $this->price * $this->quantity;
        return number_format($total, 2);
    }
}
