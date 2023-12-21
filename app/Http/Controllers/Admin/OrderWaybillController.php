<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Libraries\Econt;
use App\Libraries\Speedy;
use App\Libraries\SpeedyRest;
use App\Notifications\SentOrderNotification;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;



class OrderWaybillController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }


    public function store(Request $request, Order $order)
    {
        if ($request->courier == 'speedy') {
            $shipmentResponse = $this->generateSpeedyWaybill($request, $order);
            //dd($shipmentResponse);

            if (array_key_exists('error', $shipmentResponse)) {
                return redirect()->back()->with('error', 'Message: ' . $shipmentResponse['error']['message'] . ' Context: ' . $shipmentResponse['error']['context']);
            }

            $parcelId = $shipmentResponse['parcels'][0]['id'];
            $order->tracking = $parcelId;
            //$order->waybill_info = $shipmentResponse;
            $order->save();
            $order->shipping->courier = 'speedy';
            $order->shipping->save();
        } else if ($order->courier == 'econt') {
            $labelResponse = $this->generateEcontWaybill($request, $order);
            if (array_key_exists('label', $labelResponse)) {
                $order->waybill = $labelResponse['label']['shipmentNumber'];
                $order->waybill_info = $labelResponse;
                $order->save();
            } else {
                // return error
                $errorMsg = '';
                while (!empty($labelResponse)) {
                    if (array_key_exists('message', $labelResponse)) {
                        $errorMsg .= $labelResponse['message'];
                    }
                    if (!empty($labelResponse['innerErrors'])) {
                        $labelResponse = $labelResponse['innerErrors'][0];
                    } else {
                        $labelResponse = [];
                    }
                }

                return redirect()->back()->with('error', 'Възникнаха грешки при издаване на товарителница с Еконт - ' . $errorMsg);
            }
        }

        //return redirect()->back()->with('success', 'Товарителницата беше създадена успешно');
        return redirect()->route('admin.order-waybills.show', $order);
    }

    private function generateEcontWaybill($request, $order)
    {
        $econt = new Econt;

        if ($request->delivery_method == 'office') {
            $office = EcontOfficе::find($request->office);

            $juridicalEntity = true;
            $labelResponse = $econt->createLabelToOffice($request->sender_name, $request->sender_phone, $request->sender_agent, $juridicalEntity, $request->client_name, $request->phone, $office->code, $order->getWeight(), $request->amount, $request->send_date, $order->hasFreeDelivery(), $request->description);
        } else {
            $cities = $econt->getCities();
            $cities = Arr::where($cities, function ($value, $key) use ($request) {
                return $value['id'] == $request->city;
            });
            $cityArray = $cities[array_keys($cities)[0]];
            $city = $cityArray['name'];
            $postCode = $cityArray['postCode'];
            $street = $request->street_text;
            $num = $request->street_number;

            $juridicalEntity = true;
            $labelResponse = $econt->createLabel($request->sender_name, $request->sender_phone, $request->sender_agent, $juridicalEntity, $request->client_name, $request->phone, $city, $postCode, $street, $num, $order->getWeight(), $request->amount, $request->send_date, $order->hasFreeDelivery(), $request->description);
        }

        return $labelResponse;
    }

    private function generateSpeedyWaybill($request, $order)
    {
        if ($request->has('legal_person') && $request->legal_person == 1) {
            $privatePerson = false;
        } else {
            $privatePerson = true;
        }

        $speedy = new SpeedyRest;

        $recipient = [
            'clientName' => $request->client_name,
            'phone1' => [
                'number' => $request->phone
            ],
            'privatePerson' => $privatePerson
        ];

        if (!$request->private_person) {
            $recipient['contactName'] = $request->contact_name;
        }

        if ($request->delivery_method == 'office') {
            $recipient['pickupOfficeId'] = $request->office;
        } else {
            $recipientAddress = [
                'siteId' => $request->city,
                'streetId' => $request->street,
                'streetNo' => $request->street_number,
                'addressNote' => $request->address_note
            ];

            $recipient['address'] = $recipientAddress;
        }

        $service = [
            'autoAdjustPickupDate' => true,
            // TODO change dynamically ?
            'serviceId' => 505,
            'additionalServices' => [
                'cod' => [
                    'amount' => doubleval($request->amount)
                ],
                'declaredValue' => [
                    'amount' => doubleval($request->declared_value),
                    'fragile' => true
                ],
                'obpd' => [
                    'option' => 'OPEN',
                    // TODO change dynamically ?
                    'returnShipmentServiceId' => 505,
                    "returnShipmentPayer" => 'SENDER'
                ]
            ]
        ];

        $content = [
            'parcelsCount' => 1,
            'totalWeight' => $request->weight ?? 1,
            'contents' => $request->content ?? 'Автоаксесоари',
            'package' => 'BAG'
        ];

        $payment = [
            'courierServicePayer' => $request->courier_payer,
            // 'senderBankAccount' => env('BANK_IBAN', null)
        ];

        $shipmentResponse = $speedy->createShipment($recipient, $service, $content, $payment, $request->address_note);
        return $shipmentResponse;
    }

    public function show(Order $order)
    {
        //dd($order->getCourierName());
        if ($order->getCourierName() == 'speedy') {
            $speedy = new SpeedyRest;
            $pdf = $speedy->printRequest($order->tracking);
            $name = $order->tracking . '.pdf';
            Storage::disk('void')->put('waybills/' . $name, $pdf);

            return response()->file(storage_path('app/void/waybills/' . $name));
        } else if ($order->courier == 'econt') {
            return redirect($order->waybill_info['label']['pdfURL']);
        }

        return null;
    }

    public function sendMail(Request $request, Order $order)
    {
        //$order->notify(new SentOrderNotification($request->mail));

        return redirect()->back()->with('success', 'Имейлът е изпратен');
    }
}
