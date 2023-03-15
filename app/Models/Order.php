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

    public function deliveryRelation()
    {
        return $this->belongsTo(Delivery::class, 'delivery');
    }

    // Helper functions
    public function getClientNameHtml()
    {
        $clientName = "{$this->orderUser->name} {$this->orderUser->surname}";

        if ($this->billing && $this->billing->company) {
            return '<strong>'.$clientName.'</strong> - '.$this->billing->company;
        }

        return $clientName;
    }

    public function generatePdf($deliveryPrice = null)
    {
        if ($deliveryPrice === null) {
            $deliveryPrice = $this->getDeliveryPrice();
        }

        $file = $this->id . '.pdf';

        if (Storage::disk('pdfs')->exists($file)) {
            Storage::disk('pdfs')->delete($file);
        }

        PDF::loadView('orders.pdf', ['order' => $this, 'email' => $this->getEmail(), 'deliveryPrice' => $deliveryPrice])->save(storage_path('app/pdfs/'.$file));

        $this->file = $file;
        $this->save();
    }

    public function getProductsTotal()
    {
        $total = $this->itemsRelation->sum(function($orderItem) {
            return $orderItem->getTotalPrice();
        });
        return number_format($total, 2, '.', '');
    }

    public function getProductsTotalConverted()
    {
        $total = $this->getProductsTotal()/$this->rate;

        return priceFormat($total);
    }

    public function getPaymentMethodName()
    {
        $paymentMethods = [
            1 => 'Плащане при доставка',
            2 => 'Банков превод',
            3 => 'Чрез системата на PayPal',
            4 => 'Кредитна или дебитна карта',
            5 => 'През офис на EasyPay'
        ];

        if (array_key_exists($this->payment, $paymentMethods)) {
            return $paymentMethods[$this->payment];
        }

        return null;
    }

    public function getVat()
    {
        $vatvalue = ($this->amount/100)*20;
        return $vatvalue;
    }

    public function getVatConverted()
    {
        $vatvalue = $this->getVat();
        return priceFormat($vatvalue/$this->rate);
    }

    public function getDeliveryPrice()
    {
        if ($this->delivery_price !== null) {
            return $this->delivery_price;
        }

        return $this->deliveryRelation->price;
    }

    public function getB2bDeliveryName()
    {
        $deliveryMap = [
            1 => 'С транспорт на фирма ПАОЛО',
            2 => 'До склад Димитровград',
            3 => 'До склад София',
            4 => 'С куриерска фирма',
            5 => 'До склад Пловдив'
        ];

        if (array_key_exists($this->b2b_delivery_method, $deliveryMap)) {
            return $deliveryMap[$this->b2b_delivery_method];
        }

        return null;
    }

    public function getAmountConverted()
    {
        return priceFormat($this->amount/$this->rate);
    }

    public function getCurrencySymbol()
    {
        // TODO extract map to config
        $map = [
            'BGN' => 'лв.',
            'EUR' => '&euro;'
        ];

        if (array_key_exists($this->currency, $map)) {
            return $map[$this->currency];
        }

        return '';
    }

    public function getAddress()
    {
        $courierMap = [
            1 => 'Еконт',
            2 => 'Speedy'
        ];

        $address = '';

        $courier = $this->deliveryRelation->courier;

        if ($this->shipping) {
            if ($this->shipping->office) {
                $address = 'офис на '.$courierMap[$courier].' '.$this->shipping->address;
            } else {
                $address = 'гр. '.$this->shipping->city.' '.$this->shipping->zip.', '.$this->shipping->address;
            }
        }

        return $address;
    }
}
