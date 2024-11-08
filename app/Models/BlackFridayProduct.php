<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlackFridayProduct extends Model
{
    use HasFactory;

    // Relations
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
