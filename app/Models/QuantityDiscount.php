<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuantityDiscount extends Model
{
    use HasFactory;

    protected $fillable = [
        'is_percent',
        'item_id',
        'from',
        'to',
        'value'

    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
