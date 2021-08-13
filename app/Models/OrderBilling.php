<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderBilling extends Model
{
    use HasFactory;

    protected $table = 'orders_billings';
    public $timestamps = false;

    // Relations
    public function stateRelation()
    {
        return $this->belongsTo(State::class, 'state');
    }
}
