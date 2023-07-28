<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeProductSlider extends Model
{
    use HasFactory;

    /**
     * Scope a query to only include active items.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('active', 1);
    }

    // Relations
    public function items()
    {
        return $this->belongsToMany(Item::class, 'home_product_slider_product');
    }

    // Helper functions
    public function getItems()
    {
        $items = Item::whereIn('id', $this->items->pluck('id')->toArray())->limit($this->products_count)->get();

        return $items;
    }
}
