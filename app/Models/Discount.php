<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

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

    public function canUse()
    {
        $currentTimestamp = Carbon::now();
        if (blank($this->date) || ((!blank($this->date) && $this->date >= $currentTimestamp )) && (blank($this->max) || (!blank($this->max) && $this->use < $this->max ))) {
            if ($this->mail == null || (Auth::user() && $this->mail == Auth::user()->email)) {
                return true;
            }
        } 
        return false;
    }
}
