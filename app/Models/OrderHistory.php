<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderHistory extends Model
{
    use HasFactory;

    protected $table = 'orders_history';
    public $timestamps = false;

    public function user(){
        //dd(User::findOrFail($this->user));
        return User::where('id', $this->user)->first();
    }

    public function getAuthor(){
        $user = User::where('id', $this->user)->first();
        if($user){
            return $user->name . ' ' . $user->surname;
        }
        return 'Система';
    }
}
