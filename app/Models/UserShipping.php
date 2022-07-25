<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserShipping extends Model
{
    use HasFactory;

    protected $table = 'users_shippings';
    public $timestamps = false;

    // Relations
    public function userRelation()
    {
        return $this->belongsTo(User::class, 'user');
    }

    public function countryRelation()
    {
        return $this->belongsTo(Country::class, 'country');
    }

    public function stateRelation()
    {
        return $this->belongsTo(State::class, 'state');
    }
}
