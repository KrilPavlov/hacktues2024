<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Guaranty extends Model
{
    use HasFactory;

    protected $table ='returns';
    public $timestamps = false;

    public function getReason(){
        $reasons = [
            1 => 'Грешен продукт',
            2 => 'Грешка в поръчката',
            3 => 'Друга (моля, дайте детайли)',
            4 => 'Не работи',
            5 => 'С дефект (моля, дайте детайли)'
        ];

        return $reasons[$this->reason];
    }
}
