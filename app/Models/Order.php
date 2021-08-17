<?php

namespace App\Models;

use App\Traits\Settings;
use PDF;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Order extends Model
{
    use HasFactory, Settings;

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

    public function shipping()
    {
        return $this->hasOne(OrderShipping::class, 'order');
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

    public function itemsRelation()
    {
        return $this->hasMany(OrderItem::class, 'order');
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

    public function generatePdf()
    {
        $file = $this->id . '.pdf';

        if (Storage::disk('pdfs')->exists($file)) {
            Storage::disk('pdfs')->delete($file);
        }

        PDF::loadView('orders.pdf', ['order' => $this, 'email' => $this->getEmail()])->save(storage_path('app/pdfs/'.$file));

        $this->file = $file;
        $this->save();
    }

    public function getProductsTotal()
    {
        return number_format($this->amount - $this->delivery, 2);
    }
}
