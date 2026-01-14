<?php

namespace App\Models;

use App\Libraries\Econt;
use App\Libraries\SpeedyRest;
use App\Traits\Settings;
use PDF;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use DateTime;

class Order extends Model
{
    use HasFactory, Settings;

    public $timestamps = false;
    protected $dates = ['locked_to'];

    protected $casts = [
        'tracking' => 'array'
    ];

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

    public function history()
    {
        return $this->hasMany(OrderHistory::class, 'orders');
    }

    public function lockHolder()
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    // Helper functions
    public function getClientNameHtml()
    {
        $clientName = "{$this->orderUser->name} {$this->orderUser->surname}";

        if ($this->billing && $this->billing->company) {
            return '<strong>' . $clientName . '</strong> - ' . $this->billing->company;
        }

        return $clientName;
    }

    public function generatePdf($deliveryPrice = null)
    {
        if ($deliveryPrice === null) {
            $deliveryPrice = $this->getDeliveryPrice();
        }

        $file = $this->id . '.pdf';

        if (Storage::disk('pdfs')->exists('pdfs/' . $file)) {
            Storage::disk('pdfs')->delete('pdfs/' . $file);
        }

        PDF::loadView('orders.pdf', ['order' => $this, 'email' => $this->getEmail(), 'deliveryPrice' => $deliveryPrice])->save(storage_path('app/pdfs/' . $file));

        $this->file = $file;
        $this->save();
    }
    public function printOrderDocument()
    {
        $file = $this->number;
        return PDF::loadView('orders.printable', ['order' => $this, 'email' => $this->getEmail(), 'deliveryPrice' => $this->getDeliveryPrice()])->stream($file);
    }

    public function getPdf()
    {
        return Storage::disk('pdfs')->download('pdfs/' . $this->file);
    }

    public function getProductsTotal($currency = 'EUR')
    {
        $total = $this->itemsRelation->sum(function ($orderItem) {
            return $orderItem->getTotalPrice();
        });
        // Post-EUR: always return EUR formatted
        return number_format($total, 2, '.', '');
    }

    public function getWaybillAmount()
    {
        if ($this->admin_discount) {
            return priceFormat($this->getProductsTotal() - $this->admin_discount + $this->delivery_price - $this->getPromocodeValue());
        }
        return priceFormat($this->getProductsTotal() + $this->delivery_price - $this->getPromocodeValue());
    }

    // public function getPromoCodeDiscount(){
    //     $total = $this->getProductsTotal();
    //     if ($this->code) {
    //         $code = Discount::find($this->code);
    //         if ($code) {
    //             $code = $code->canUse() ? $code : null;
    //             return $code->getDiscountValue($total);
    //         }
    //     }
    //     return 0;
    // }

    public function updateAmount($amount = null, $quantity_discount = 0)
    {
        $price = $amount;
        if (!$price) {
            $total = $this->getProductsTotal();
            $price = $this->free_delivery ? $total : $total + $this->delivery_price;
        } else {
            $price = $amount;
        }

        if ($quantity_discount) {
            $price -= $quantity_discount;
            $this->discount = serialize([
                'text' => 'Количествена отстъпка',
                'value' => $quantity_discount
            ]);
        }
        $promo_code = $this->getPromocodeValue();
        if ($promo_code) {
            $this->discount = serialize([
                'text' => 'Използван промокод -' . $this->code,
                'value' => $promo_code
            ]);
            $price -= $promo_code;
        }
        $admin_discount = $this->getAdminDiscount();
        if ($admin_discount) {
            $this->discount = serialize([
                'text' => 'Отстъпка от админ',
                'value' => $admin_discount
            ]);
            $price -= $admin_discount;
        }
        $this->amount = floatval($price);
        $this->save();
    }

    public function getProductsTotalConverted()
    {
        $total = $this->getProductsTotal() / $this->rate;

        return priceFormat($total);
    }

    public function getPaymentMethodList()
    {
        return [
            1 => 'Плащане при доставка',
            2 => 'Банков превод',
            3 => 'Чрез системата на PayPal',
            4 => 'Кредитна или дебитна карта',
            5 => 'На кредит с tbi'
        ];
    }

    public function getPaymentMethodName()
    {
        $paymentMethods = $this->getPaymentMethodList();
        if (array_key_exists($this->payment, $paymentMethods)) {
            return $paymentMethods[$this->payment];
        }
        return null;
    }

    public function requiresCardPaymentVerification()
    {
        return in_array($this->payment, [4]);
    }

    public function getVat()
    {
        $vatvalue = ($this->amount / 100) * 20;
        return number_format($vatvalue, 2, '.', '');
    }
    public function getVatConverted()
    {
        $vatvalue = $this->getVat();
        return priceFormat($vatvalue);
        // return priceFormat($vatvalue / $this->rate);
    }

    public function getDeliveryPrice()
    {
        if ($this->delivery_price != null) {
            return number_format($this->delivery_price, 2);
        }

        return $this->deliveryRelation ? $this->deliveryRelation->price : 0;
    }

    public function getDeliveryPriceIfHas()
    {
        return $this->amount - $this->getProductsTotal();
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
        return $this->amount;
        // return priceFormat($this->amount / $this->rate);
    }

    public function getCurrencySymbol()
    {
        // // TODO extract map to config
        // $map = [
        //     'BGN' => 'лв.',
        //     'EUR' => '&euro;'
        // ];

        // if (array_key_exists($this->currency, $map)) {
        //     return $map[$this->currency];
        // }

        return 'лв.';
    }

    public function getAddress()
    {
        $courierMap = [
            'econt' => 'Еконт',
            'speedy' => 'Speedy'
        ];

        $address = '';
        // if ($this->shipping) {
        //     $courier = ($this->shipping->courier) ? ($this->shipping->courier == "econt" ? 1 : 2) : null;
        //     $courier = $courier ?? $this->deliveryRelation->courier;
        $courier = $this->getCourierName();
        if ($this->shipping && $this->shipping->office && !blank($courier)) {
            $address = 'офис на ' . $courierMap[$courier] . ' ' . $this->shipping->address;
        } elseif ($this->shipping) {
            $address = 'гр. ' . $this->shipping->city . ' ' . $this->shipping->zip . ', ' . $this->shipping->address;
        }
        // }

        return $address;
    }

    public function getOrderDeliveryDetails()
    {
        $result = $this->getDeliveryMethod();
        if ($this->shipping && $this->shipping->office) {
            $result .= ' - ' . $this->shipping->address;
        } elseif ($this->shipping) {
            $result .= ' - гр. ' . $this->shipping->city . ' ' . $this->shipping->zip . ', ' . $this->shipping->address;
        }
        // } else if ($this->deliveryRelation) {
        //     if ($this->shipping->office) {
        //         $result .= ' - ' . $this->shipping->address;
        //     } else {
        //         $result .= ' - гр. ' . $this->shipping->city . ' ' . $this->shipping->zip . ', ' . $this->shipping->address;
        //     }
        // } else if ($this->shipping) {
        //     $result .= ' - ' . $this->shipping->address;
        // }
        return $result;
    }

    public function getCourierPayer()
    {
        if ($this->delivery_price > 0) {
            return 'RECIPIENT';
        }
        return 'SENDER';
    }

    public function getMyCourierPayer()
    {
        if ($this->delivery_price > 0 && $this->payment != 1) {
            return 'SENDER';
        } else if ($this->delivery_price > 0) {
            return 'RECIPIENT';
        } else {
            return 'SENDER';
        }
    }

    public function getCourierName()
    {
        if ($this->shipping && $this->shipping->courier) {
            return $this->shipping->courier;
        } elseif ($this->deliveryRelation && $this->deliveryRelation != '0') {
            return ($this->deliveryRelation->courier == 1) ? 'econt' : 'speedy';
        }

        return null;
    }

    public function getDeliveryMethod()
    {
        $courier = $this->getCourierName();
        if ($courier) {
            if ($courier == 'econt') {
                if ($this->shipping && $this->shipping->office) {
                    return 'До офис на Еконт';
                }
                return 'До адрес с Еконт';
            } else {
                if ($this->shipping && $this->shipping->office) {
                    return 'До офис на Спиди';
                }
                return 'До адрес със Спиди';
            }
        }
        return null;
    }

    public function getDeliveryCityName()
    {
        if ($this->b2b_delivery_method) {
            return $this->getB2bDeliveryName();
        } else if ($this->shipping) {
            $this->shipping->city ?? explode(' ', $this->shipping->address)[0];
        }
    }

    public function getDeliveryType()
    {
        if ($this->shipping) {
            if ($this->shipping->office) {
                return 'office';
            }
            return 'address';
        }
    }

    public function getSubtotal()
    {
        return $this->free_delivery ? $this->amount : $this->amount - $this->delivery_price;
    }

    public function hasInvoice()
    {
        return (bool)$this->billing;
    }

    public function getInvData()
    {
        $invoice_data = OrderBilling::where('order', $this->id)->first();
        if ($invoice_data && $invoice_data->company) {
            return $invoice_data;
        }
        return null;
    }

    public function getWeight()
    {
        $total_weight = 0;
        if ($this->itemsRelation) {
            foreach ($this->itemsRelation as $item) {
                if ($item->itemRelation) {
                    $total_weight += $item->itemRelation->delivery * $item->quantity;
                }
            }
            return $total_weight;
        }
        return 0;
    }

    public function getPackages()
    {
        $total_packages = 0;
        if ($this->itemsRelation) {
            return $this->itemsRelation()->count();
        }
        return 1;
    }

    public function getTrackingLink()
    {
        if ($this->shipping) {
            $econt_link = 'https://www.econt.com/services/track-shipment/';
            $speedy_link = 'https://www.speedy.bg/bg/track-shipment?shipmentNumber=';
            $link = null;
            if ($this->tracking) {
                if ($this->getCourierName() == 'econt') {
                    $link = $econt_link . $this->tracking;
                } else if ($this->getCourierName() == 'speedy') {
                    $link = $speedy_link . $this->tracking;
                }

                return "<a href='" . $link . "' target='_blank'>" . $this->tracking . "</a>";
            }
            return  '<a type="button" class="btn btn-primary btn-sm locked-status" data-bs-toggle="modal" data-bs-target="#waybill_modal">Генерирай</a>';
        }
    }

    public function getStateName()
    {
        $state_name = $this->shipping->stateRelation;
        if ($state_name) {
            return $state_name->name;
        }
        return $this->shipping->state;
    }

    public function getHTMLStatus()
    {
        if ($this->status) {
            return '<span class="badge badge-' . $this->statusRelation->badge . '">' . $this->statusRelation->name . '</span>';
        }
        return '<span class="badge badge-dark">Чернова</span>';
    }

    public function getPromocodeName()
    {
        $data = DB::table('codes')->where('id', $this->code)->first();
        return $data ? $data->code : null;
    }

    public function getPromocodeValue(): float
    {
        if ($this->code) {
            $data = Discount::where('id', $this->code)->first();
            $total = $this->getProductsTotal();
            if ($data) {
                return $data->getDiscountValue($total);
            }
        }
        return 0;
    }

    public function createEventByAdmin($event)
    {
        $order_history = new OrderHistory;
        $order_history->orders = $this->id;
        $order_history->user = Auth::user()->id;
        $order_history->operation = $event;
        $order_history->date = Carbon::now()->timestamp;
        $order_history->save();
    }

    public function getDeliveryMethodKeyAndName()
    {
        $delivery = null;
        if ($this->b2b_delivery_method) {
            // if ($this->b2b_delivery_method == 1 || $this->b2b_delivery_method == 4) {
            $delivery['key'] = $this->b2b_delivery_method;
            $delivery['name'] = $this->getB2bDeliveryName();
            // }
        } elseif ($this->shipping) {
            if ($this->shipping->office) {
                $delivery['key'] = 'office';
                $delivery['name'] = 'Доставка до офис на куриер';
            } else {
                $delivery['key'] = 'address';
                $delivery['name'] = 'Доставка до адрес с куриер';
            }
        }
        return $delivery;
    }

    public function getCourierOfficeId()
    {
        if ($this->shipping && $this->shipping->office) {
            return unserialize($this->shipping->office)['id'];
        }
    }

    public function getOrderedDateAndTime()
    {
        return date('d.m.Y H:i', $this->date);
    }

    // Type 1 is %, type 2 is лв.
    public function getAdminDiscount()
    {
        if ($this->admin_discount) {
            return $this->admin_discount;
        }
        return 0;
    }

    public function getShippingCity()
    {
        return ($this->shipping && $this->shipping->city) ? $this->shipping->city : null;
    }

    public function getBillingCity()
    {
        return ($this->billing && $this->billing->city) ? $this->billing->city : null;
    }

    public function getShippingAddress()
    {
        return ($this->shipping && $this->shipping->address) ? $this->shipping->address : null;
    }

    public function getBillingAddress()
    {
        return ($this->billing && $this->billing->address) ? $this->billing->address : null;
    }

    public function getShippingZip()
    {
        return ($this->shipping && $this->shipping->zip) ? $this->shipping->zip : null;
    }

    public function getBillingZip()
    {
        return ($this->billing && $this->billing->zip) ? $this->billing->zip : null;
    }

    public function getCompany()
    {
        return ($this->billing && $this->billing->company) ? $this->billing->company : $this->orderUser->name . ' ' . $this->orderUser->surname;
    }

    public function getCityInvoice()
    {
        return $this->getBillingCity() ?? $this->getShippingCity();
    }

    public function getAddressInvoice()
    {
        return $this->getBillingAddress() ?? $this->getShippingAddress();
    }

    public function getZipInvoice()
    {
        return $this->getBillingZip() ?? $this->getShippingZip();
    }

    public function getName()
    {
        return $this->orderUser ? $this->orderUser->name . ' ' . $this->orderUser->surname : null;
    }

    public function getOrderEmail()
    {
        return $this->orderUser ? $this->orderUser->email : null;
    }

    public function getOrderPhone()
    {
        return $this->orderUser ? $this->orderUser->phone : null;
    }

    public function getCompanyVat()
    {
        if (! $this->billing || ! $this->billing->vat) {
            return null;
        }

        // Взимаме само цифрите от vat (премахваме всичко, което не е число)
        return preg_replace('/\D+/', '', $this->billing->vat);
    }

    public function getItemsForGensoft()
    {
        $items = [];
        foreach ($this->itemsRelation as $orderItem) {
            $items[] = [
                "Warehouse" => null,
                "Code" => $orderItem->itemRelation->code,
                "Quantity" => $orderItem->quantity,
                "TotalPriceWithVAT" => array(
                    "Amount" => $orderItem->getTotalPrice(),
                    // "Currency" => $this->currency
                    "Currency" => 'EUR'
                )
            ];
        }

        $deliveryPrice = $this->delivery_price;
        $items[] = [
            "Warehouse" => null,
            "Code" => 182910,
            "Quantity" => 1,
            "TotalPriceWithVAT" => array(
                "Amount" => number_format(((!empty($deliveryPrice) && $deliveryPrice > 0) ? $deliveryPrice : 0), 2),
                // "Currency" => $this->currency
                "Currency" => 'EUR'
            )
        ];

        return $items;
    }

    public function canEdit()
    {
        return $this->locked_to === null || $this->locked_to->isPast() || (!$this->locked_to->isPast() && $this->locked_by == Auth::id());
    }

    public function getTracking()
    {
        $courier = $this->getCourierName();
        $tracking = null;
        if ($courier == 'speedy') {
            $speedy = new SpeedyRest;
            $tracking = $speedy->getTracking($this->tracking);
            if (is_array($tracking) && isset($tracking['parcels'])) {
                $tracking = $tracking['parcels']; //[0]['operations'];
            }
            if (is_array($tracking) && isset($tracking[0]) && !isset($tracking[0]['error']) && isset($tracking[0]['operations'])) {
                $tracking = collect($tracking[0]['operations'])->map(function ($track) {
                    $time = new DateTime($track['dateTime']);
                    $time = $time->format('d.m.Y H:i');
                    return [
                        'time' => $time,
                        'location' => $track['place'] ?? $track['comment'] ?? null,
                        'description' => $track['description']
                    ];
                });
            } elseif (is_array($tracking) && isset($tracking[0]['error']['message'])) {
                $tracking = ['error' => $tracking[0]['error']['message']];
            } else {
                $tracking = ['error' => 'Няма налична информация за проследяване'];
            }
        } else if ($courier == 'econt') {
            $econt = new Econt;
            $tracking = $econt->getTracking($this->tracking);
            $tracking = isset($tracking['shipmentStatuses']) ? $tracking['shipmentStatuses'][0] : null;
            if (isset($tracking) && is_array($tracking) && isset($tracking['status'])) {
                $tracking = collect($tracking['status']['trackingEvents'])->map(function ($track) {
                    $timeInSeconds = $track['time'] / 1000;
                    $dateTime = (new DateTime())->setTimestamp($timeInSeconds);
                    $time = $dateTime->format('d.m.Y H:i');
                    return [
                        'time' => $time,
                        'location' => $track['cityName'],
                        'description' => ($track['destinationType'] == 'client') ? 'Доставена' : $track['destinationDetails']
                    ];
                });
            } elseif (isset($tracking) && is_array($tracking) && isset($tracking['error']['message'])) {
                $tracking = ['error' => $tracking['error']['message']];
            } else {
                $tracking = ['error' => 'Няма налична информация за проследяване'];
            }
        }
        return $tracking ?? [];
    }

    // It use Speedy and Econt delivery status to tell if the product was delivered
    public function isDeliveredByCourierStatus()
    {
        $courier = $this->getCourierName();
        $delivered = false;
        if ($courier) {
            if ($courier == 'speedy') {
                $speedy = new SpeedyRest;
                $trackingResponse = $speedy->getTracking($this->tracking);
                if (is_array($trackingResponse) && isset($trackingResponse['parcels'])) {
                    $tracking = $trackingResponse['parcels'];
                    if (is_array($tracking) && isset($tracking[0]['operations']) && is_array($tracking[0]['operations'])) {
                        $operations = $tracking[0]['operations'];
                        if (isset($operations[1]['operationCode']) && !empty($operations) && end($operations)['operationCode'] == -14) {
                            $delivered = true;
                        }
                    }
                }
            } else if ($courier == 'econt') {
                $econt = new Econt;
                $trackingResponse = $econt->getTracking($this->tracking);
                if (is_array($trackingResponse) && isset($trackingResponse['shipmentStatuses'][0])) {
                    $tracking = $trackingResponse['shipmentStatuses'][0];
                    if (is_array($tracking) && isset($tracking['status']['deliveryTime'])) {
                        $delivered = true;
                    }
                }
            }
        }
        return $delivered;
    }

    public function getCourier()
    {
        if ($this->deliveryRelation) {
            return $this->deliveryRelation->courier;
        }

        return $this->courier;
    }

    public function lock(): void
    {
        $this->locked_by = auth()->user()->id;
        $this->locked_at = now();

        $this->save();
    }

    public function unlock(): void
    {
        $this->locked_by = null;
        $this->locked_at = null;

        $this->save();
    }

    public function isLocked(): bool
    {
        return isset($this->locked_by, $this->locked_at);
    }

    public function isLockedByAnotherUser(): bool
    {
        return $this->isLocked() && $this->lockHolder->id !== auth()->user()->id;
    }
}
