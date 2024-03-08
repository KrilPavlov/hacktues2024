<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class ItemType extends Model
{
    use HasFactory;

    protected $table = 'items_types';
    public $timestamps = false;

    // Helper functions
    public function getSubTypes($item_id, $class)
    {
        if ($class) {
            return DB::table($this->table)
                ->where('item', $item_id)
                ->where('class', 1)
                ->where('value', $this->value)
                ->where('quantity', '>', 0)
                ->orderBy('sort')
                ->groupBy('name', 'id', 'price', 'quantity')
                ->get();
        }

        return DB::table($this->table)
            ->where('item', $item_id)
            ->where('class', '!=',1)
            ->where('quantity', '>', 0)
            ->where('value', $this->value)
            ->orderBy('sort')
            ->groupBy('name', 'id', 'price', 'quantity')
            ->get();
    }

    public function itemVariationType(){
        return $this->hasMany(ItemVariationType::class);
    }

    public function getFinalPrice(){
        $item = Item::withoutGlobalScopes()->find($this->item);
        $price = priceFormat($item->getFinalPrice() + $this->price);
        return $price;
    }
}
