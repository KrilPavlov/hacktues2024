<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderShipping extends Model
{
    use HasFactory;

    protected $table = 'orders_shippings';
    public $timestamps = false;

    // Relations
    public function stateRelation()
    {
        return $this->belongsTo(State::class, 'state');
    }

    // Helper functions
    public function getOfficeName()
    {
        if ($this->office) {
            $office = unserialize($this->office);
            return $office['name'];
        }

        return null;
    }

    public function getOffice()
    {
        if ($this->office) {
            return unserialize($this->office);
        }

        return null;
    }

    public function getAddress()
    {

    }
}
