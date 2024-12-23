<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderFast extends Model
{
    use HasFactory;

    protected $table = 'orders_fast';
    public $timestamps = false;

    // Relations
    public function itemRelation()
    {
        return $this->belongsTo(Item::class, 'item');
    }

    // Helper functions
    public function getPrice()
    {
        return $this->itemRelation->getFinalPrice();
    }

    public function getFinalPrice()
    {
        return (float) ($this->itemRelation->getFinalPrice() * $this->quantity);

    }
}
