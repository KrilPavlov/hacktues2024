<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FreeDelivery extends Model
{
    use HasFactory;

    public function product(){
        return $this->belongsTo(Item::class, 'product_id');
    }

    public function category(){
        return $this->belongsTo(Category::class, 'product_id');
    }

    public function manufaturer(){
        return $this->belongsTo(Brand::class, 'product_id');
    }
}
