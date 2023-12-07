<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discount extends Model
{
    use HasFactory;
    protected $table = 'codes';
    public $timestamps = false;


    public function getTypeSymb()
    {
        if ($this->type == 2) {
            return 'лв.';
        }
        return '%';
    }

    public function getDiscountValue($price)
    {
        if ($this->type == 2) {
            return  $this->value;
        }
        $value = ($price * $this->value) / 100;
        return number_format($value);
    }
}
