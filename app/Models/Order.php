<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    public $timestamps = false;

    public function getRouteKeyName()
    {
        return 'number';
    }

    // Relations
    public function billing()
    {
        return $this->hasOne(OrderBilling::class, 'order');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user');
    }

    public function orderUser()
    {
        return $this->hasOne(OrderUser::class, 'order');
    }

    public function statusRelation()
    {
        return $this->belongsTo(Status::class, 'status');
    }

    // Helper functions
    public function getClientNameHtml()
    {
        $clientName = "{$this->orderUser->name} {$this->orderUser->surname}";

        if ($this->billing->company) {
            return '<strong>'.$clientName.'</strong> - '.$this->billing->company;
        }

        return $clientName;
    }
}
