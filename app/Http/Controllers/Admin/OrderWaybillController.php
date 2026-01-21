<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Libraries\Econt;
use App\Libraries\Speedy;
use App\Libraries\SpeedyRest;
use App\Notifications\SentOrderNotification;
use App\Models\Order;
use App\Notifications\StatusNotification;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Throwable;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;


class OrderWaybillController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }
    public function store(Request $request, Order $order)
    {
        if ($order->tracking) {
            return redirect()->back()->with('error', 'Вече има създадена товарителница за тази поръчка.');
        }
        if ($request->courier == 'speedy') {
            $shipmentResponse = $this->generateSpeedyWaybill($request, $order);
            if (!$shipmentResponse) {
                return redirect()->back()->with('error', 'Неуспешно създаване на товарителница.');
            }
            if (array_key_exists('error', $shipmentResponse)) {
                return redirect()->back()->with('error', 'Message: ' . $shipmentResponse['error']['message'] . ' Context: ' . $shipmentResponse['error']['context']);
            }

            $parcelId = $shipmentResponse['id']; //['parcels'][0]['id'];
            if (array_key_exists('parcels', $shipmentResponse)) {
                $order->speedy_parcels = serialize($shipmentResponse['parcels']);
            }
            $order->tracking = $parcelId;
            // $order->delivery_price = 0;
            // if (!$order->free_delivery) {
            //     $order->delivery_price = $shipmentResponse['price']['total'];
            // }
            $order->status = 4;
            $order->save();
            $order->shipping->courier = 'speedy';
            $order->shipping->save();
            $order->createEventByAdmin('Създаване на товарителница: <strong style="color:#ff00ff; text-decoration:none;">' . $parcelId . '</strong>');
        } else if ($request->courier == 'econt') {
            $labelResponse = null;
            do {
                $labelResponse = $this->generateEcontWaybill($request, $order);
            } while (!$labelResponse);

            if ($labelResponse && !array_key_exists('label', $labelResponse)) {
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

            $order->tracking = isset($labelResponse['label']) ? $labelResponse['label']['shipmentNumber'] : null;
            $order->shipping->waybill = $labelResponse;
            $order->shipping->courier = 'econt';
            $order->shipping->save();
            // $order->delivery_price = 0;
            // if (!$order->free_delivery) {
            //     $order->delivery_price = $labelResponse['label']['totalPrice'];
            // }
            $order->createEventByAdmin('Създаване на товарителница: <strong style="color:#ff00ff; text-decoration:none;">' . $labelResponse['label']['shipmentNumber'] . '</strong>');
            $order->status = 4;
            $order->save();
        }
        $order->updateAmount();
        if ($request->send_notification_2 == 1) {
            try {
                Notification::route('mail', $order->orderUser->email)->notify(new StatusNotification($order, $order->statusRelation->name));
            } catch (\Throwable $e) {
                Log::error('Failed to send status notification email (waybill)', [
                    'order_id' => $order->id,
                    'order_number' => $order->number,
                    'customer_email' => $order->orderUser->email ?? null,
                    'error' => $e->getMessage(),
                ]);
            }
        }
        return redirect()->back()->with('success', 'Товарителницата беше създадена успешно');
        //        return redirect()->route('admin.order-waybills.show', $order);
    }

    public function destroy(Order $order)
    {
        if ($order->tracking) {
            $label = null;
            if ($order->getCourierName() == 'speedy') {
                $label = new SpeedyRest;
            } else {
                $label = new Econt;
            }
            $response = $label->destroy($order->tracking);
            if (isset($response['error'])) {
                return response()->json(['success' => false, 'message' => $response['error']['message']]);
            }
            if ($order->getCourierName() == 'speedy' || ($order->getCourierName() == 'econt' && $response['results'][0]['error'] == null)) {
                $text = "Изтриване на товарителница: " . $order->tracking;
                $order->createEventByAdmin($text);
                $order->tracking = null;
                $order->save();
                return response()->json(['success' => true, 'message' => 'Товарителницата е отказана.']);
            }

            return response()->json(['success' => false, 'message' => 'Неуспешно изтриване']);
        }
        return response()->json(['success' => false, 'message' => 'Товарителницата не е открита.']);
    }

    private function generateEcontWaybill(Request $request, $order)
    {
        $econt = new Econt;
        $sender_office = env('ECONT_SENDER_OFFICE_CODE', '6406');
        $sender_name = env('SENDER_NAME', 'ПАОЛО ЕООД');
        $sender_phone = env('SENDER_PHONE', '0895536988');
        $sender_agent = Econt::SENDER_AGENT;

        $juridicalEntity = $request->has('legal_person') ? 1 : null;
        if ($request->delivery_method == 'office') {
            $office = $econt->getOffice(intval($request->office));
            if (!$office) {
                return ['message' => 'Не е намерен офис с този идентификатор'];
            }
            $labelResponse = $econt->createLabelToOffice($sender_name, $sender_phone, $sender_agent, $juridicalEntity, $request->client_name, $request->phone, $office[0]['code'], $request->weight, $request->amount, $request->waybill_content, $request->declared_value, $request->courier_payer, $sender_office, $request->contact_name, $request->packages_count);
        } else {
            $cities = $econt->getCities();
            $cities = Arr::where($cities, function ($value, $key) use ($request) {
                return $value['id'] == $request->city;
            });
            $cityArray = $cities[array_keys($cities)[0]];
            $city = $cityArray['name'];
            $postCode = $cityArray['postCode'];
            $street = $request->street;
            $num = $request->street_number;
            $juridicalEntity = $request->has('legal_person') ? 1 : null;
            $labelResponse = $econt->createLabel($sender_name, $sender_phone, $sender_agent, $juridicalEntity, $request->client_name, $request->phone, $city, $postCode, $street, $request->weight, $request->amount, $request->waybill_content, $request->address_note, $request->declared_value, $sender_office, $request->courier_payer, $request->contact_name, $request->packages_count);
        }
        return $labelResponse;
    }

    private function generateSpeedyWaybill($request, $order)
    {
        $office_id = null;
        try {
            $unserializedData = unserialize($request->office);
            $office_id = $unserializedData['id'];
        } catch (Throwable $e) {
            $office_id = $request->office;
        }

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
            $recipient['pickupOfficeId'] = $office_id;
        } else {
            $recipientAddress = [
                'siteId' => $request->city,
                //'streetName' => $request->street,
                'addressNote' => $request->street
            ];

            $recipient['address'] = $recipientAddress;
        }

        $amount = doubleval($request->amount);

        /*if ($request->courier_payer == "SENDER" && $order->free_delivery != 1) {
            $delivery_price = $speedy->calculateDelivery($request->delivery_method, $office_id, $request->city, $request->post_code, $request->amount, $request->weight, $request->declared_value ?? null, true);
            if (!isset($delivery_price['calculations'][0])) {
                return $delivery_price;
            }
            $amount += $delivery_price['calculations'][0]['price']['total'];
        }*/
        $service = [
            'autoAdjustPickupDate' => true,
            // TODO change dynamically ?
            'serviceId' => 505,
            'additionalServices' => [
                'cod' => [
                    'amount' => $amount,
                    "processingType" => "POSTAL_MONEY_TRANSFER",
                    // "includeShippingPrice" => true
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

        // if (intval($request->packages_count) > 1) {
        //     for ($i = 1; intval($request->packages_count) >= $i; ++$i) {

        //         $content[] =
        //             [
        //                 "seqNo" => $i,
        //                 "weight" => $request->weight / intval($request->packages_count)
        //             ];
        //     }
        //     $content['contents'] =  $request->waybill_content ?? 'Автоаксесоари';
        //     $content['package'] = 'пакет';

        // } else {
        $content = [
            'parcelsCount' => intval($request->packages_count),
            'totalWeight' => $request->weight ?? 1,
            'contents' => $request->waybill_content ?? 'Автоаксесоари',
            'package' => 'пакет'
        ];
        // }

        $payment = [
            'courierServicePayer' => $request->courier_payer,
            // 'senderBankAccount' => env('BANK_IBAN', null)
        ];

        $shipmentResponse = $speedy->createShipment($recipient, $service, $content, $payment, $request->address_note);
        return $shipmentResponse;
    }

    public function show(Order $order)
    {
        if ($order->getCourierName() == 'speedy') {
            $speedy = new SpeedyRest;
            $tracking = $order->tracking;
            if ($order->speedy_parcels) {
                $tracking = unserialize($order->speedy_parcels);
            }
            $pdf = $speedy->printRequest($tracking);
            $name = $order->tracking . '.pdf';
            Storage::disk('void')->put('waybills/' . $name, $pdf);
            return response()->file(storage_path('app/void/waybills/' . $name));
        } else if ($order->getCourierName() == 'econt') {
            return redirect(json_decode($order->shipping->waybill, true)['label']['pdfURL']);
        }
        return null;
    }

    public function sendMail(Request $request, Order $order)
    {
        //$order->notify(new SentOrderNotification($request->mail));

        return redirect()->back()->with('success', 'Имейлът е изпратен');
    }

    public function getEcontDeliveryPrice(Request $request, Order $order = null)
    {
        $econt = new Econt;
        $sender_office = env('ECONT_SENDER_OFFICE_CODE', '6406');
        $sender_name = env('SENDER_NAME', 'ПАОЛО ЕООД');
        $sender_phone = env('SENDER_PHONE', '0895536988');
        $sender_agent = Econt::SENDER_AGENT;
        $juridicalEntity = $request->legal_person ? $request->legal_person : null;
        $amount = $request->amount;
        if ($request->delivery_method == 'office') {
            $office = $econt->getOffice(intval($request->office));
            if (!$office) {
                return 0;
            }
            if (!isset($econt->createLabelToOffice($sender_name, $sender_phone, $sender_agent, $juridicalEntity, $request->client_name, $request->phone, $office[0]['code'], $request->weight, $request->amount, $request->waybill_content, $request->declared_value, $request->courier_payer, $sender_office, $request->contact_name, $request->packages_count, "calculate")['label']['totalPrice'])) {
                return response()->json(['success' => false]);
            }
            $labelResponse = $econt->createLabelToOffice($sender_name, $sender_phone, $sender_agent, $juridicalEntity, $request->client_name, $request->phone, $office[0]['code'], $request->weight, $amount, $request->waybill_content, $request->declared_value, $request->courier_payer, $sender_office, $request->contact_name, $request->packages_count, "calculate");
            
            $responseData = ['success' => true, 'price' => $labelResponse['label']['totalPrice']];
            
            // Add expectedDeliveryDate if available
            if (isset($labelResponse['label']['expectedDeliveryDate'])) {
                $responseData['expectedDeliveryDate'] = $labelResponse['label']['expectedDeliveryDate'];
            }
            
            // Add delayedDeliveryWarning if available and not empty
            if (isset($labelResponse['label']['delayedDeliveryWarning']) && !empty($labelResponse['label']['delayedDeliveryWarning'])) {
                $responseData['delayedDeliveryWarning'] = $labelResponse['label']['delayedDeliveryWarning'];
            }
            
            return response()->json($responseData);
        } else {
            $cities = $econt->getCities();
            $cities = Arr::where($cities, function ($value, $key) use ($request) {
                return $value['id'] == $request->city;
            });
            $cityArray = $cities[array_keys($cities)[0]];
            $city = $cityArray['name'];
            $postCode = $cityArray['postCode'];
            $street = $request->street;
            $juridicalEntity = $request->legal_person ? $request->legal_person : null;
            if (!isset($econt->createLabel($sender_name, $sender_phone, $sender_agent, $juridicalEntity, $request->client_name, $request->phone, $city, $postCode, $street, $request->weight, $request->amount, $request->waybill_content, $request->address_note, $request->declared_value, $sender_office, $request->courier_payer, $request->contact_name, $request->packages_count,  "calculate")['label']['totalPrice'])) {
                return response()->json(['success' => false]);
            }
            if ((isset($request->free_delivery) && $request->free_delivery) || (isset($order->free_delivery) && !$order->free_delivery)) {
                $amount += $econt->createLabel($sender_name, $sender_phone, $sender_agent, $juridicalEntity, $request->client_name, $request->phone, $city, $postCode, $street, $request->weight, $request->amount, $request->waybill_content, $request->address_note, $request->declared_value, $sender_office, $request->courier_payer, $request->contact_name, $request->packages_count, "calculate")['label']['totalPrice'];
            }
            $labelResponse = $econt->createLabel($sender_name, $sender_phone, $sender_agent, $juridicalEntity, $request->client_name, $request->phone, $city, $postCode, $street, $request->weight, $amount, $request->waybill_content, $request->address_note, $request->declared_value, $sender_office, $request->courier_payer, $request->contact_name, $request->packages_count, "calculate");
        }
        
        $responseData = ['success' => true, 'price' => $labelResponse['label']['totalPrice']];
        
        // Add expectedDeliveryDate if available
        if (isset($labelResponse['label']['expectedDeliveryDate'])) {
            $responseData['expectedDeliveryDate'] = $labelResponse['label']['expectedDeliveryDate'];
        }
        
        // Add delayedDeliveryWarning if available and not empty
        if (isset($labelResponse['label']['delayedDeliveryWarning']) && !empty($labelResponse['label']['delayedDeliveryWarning'])) {
            $responseData['delayedDeliveryWarning'] = $labelResponse['label']['delayedDeliveryWarning'];
        }
        
        return response()->json($responseData);
    }
    public function getSpeedyDeliveryPrice(Request $request, Order $order)
    {
        $office_id = null;
        try {
            $unserializedData = unserialize($request->office);
            $office_id = $unserializedData['id'];
        } catch (Throwable $e) {
            $office_id = $request->office;
        }
        $speedy = new SpeedyRest;
        $amount = $request->amount;
        if (!isset($speedy->calculateDelivery($request->delivery_method, $office_id, $request->city, $request->post_code, $request->amount, $request->weight, $request->declared_value ?? null, $request->packages_count, true)["calculations"][0]["price"])) {
            return response()->json(['success' => false]);
        }
        $calculationResponse = $speedy->calculateDelivery($request->delivery_method, $office_id, $request->city, $request->post_code, $request->amount, $request->weight, $request->declared_value ?? null, $request->packages_count, true);
        
        if ((isset($request->free_delivery) && $request->free_delivery) || (isset($order->free_delivery) && !$order->free_delivery)) {
            $amount += $calculationResponse["calculations"][0]["price"]["total"];
            $calculationResponse = $speedy->calculateDelivery($request->delivery_method, $office_id, $request->city, $request->post_code, $amount, $request->weight, $request->declared_value ?? null, $request->packages_count, true);
        }
        
        $responseData = ['success' => true, 'price' => $calculationResponse["calculations"][0]["price"]["total"]];
        
        // Add expectedDeliveryDate if available
        if (isset($calculationResponse["calculations"][0]["expectedDeliveryDate"])) {
            $responseData['expectedDeliveryDate'] = $calculationResponse["calculations"][0]["expectedDeliveryDate"];
        }
        
        // Add delayedDeliveryWarning if available and not empty
        if (isset($calculationResponse["calculations"][0]["delayedDeliveryWarning"]) && !empty($calculationResponse["calculations"][0]["delayedDeliveryWarning"])) {
            $responseData['delayedDeliveryWarning'] = $calculationResponse["calculations"][0]["delayedDeliveryWarning"];
        }
        
        return response()->json($responseData);
    }
}
