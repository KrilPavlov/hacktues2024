<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderUser extends Model
{
    use HasFactory;

    protected $table = 'orders_users';
    public $timestamps = false;

    public function relatedOrder()
    {
        return $this->belongsTo(Order::class, 'order');
    }

    // Helper functions
    public function getFullName()
    {
        return "{$this->name} {$this->surname}";
    }

    public function getAllOrders(){
        return OrderUser::where('email', $this->email)->orderByDesc('order')->get();
    }
    public function getAllOrdersCount(){
        return $this->getAllOrders()->count();
    }

    public function order(){
        return Order::where('id', $this->order)->first();
    }
}
