<?php


namespace App\Libraries;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

class Econt
{
    private $url;
    private $user;
    private $password;
    private $country;

    const SENDER_AGENT = 'MaxAuto24.Com';

    public function __construct()
    {
        $this->url = config('econt.url');
        $this->user = config('econt.user');
        $this->password = config('econt.password');
        $this->country = 'BGR';
    }

    public function getCountries()
    {
        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Nomenclatures/NomenclaturesService.getCountries.json');
    }

    public function getCities()
    {
        $data = [
            'countryCode' => $this->country
        ];

        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Nomenclatures/NomenclaturesService.getCities.json', $data);
        return $response->json()['cities'];
    }

    public function getOffice($id, $cityId = null)
    {
        $data = [
            'countryCode' => $this->country,
            'cityID' => $cityId
        ];

        $response = null;
        do {
            $response = Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Nomenclatures/NomenclaturesService.getOffices.json', $data);
        } while (!isset($response->json()['offices']));


        // array_values is used to reset the keys of the array
        return array_values(Arr::where($response->json()['offices'], function ($value, $key) use ($id) {
            return $value['id'] == $id;
        }));
    }

    public function getOffices($cityId = null)
    {
        $data = [
            'countryCode' => $this->country,
            'cityID' => $cityId
        ];

        do {
            $response = Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Nomenclatures/NomenclaturesService.getOffices.json', $data);
        } while (!$response->json());
        return $response->json()['offices'];
    }

    public function getStreets($cityId)
    {
        $data = [
            'cityID' => $cityId
        ];

        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Nomenclatures/NomenclaturesService.getStreets.json', $data);

        return $response->json()['streets'];
    }

    public function claculateDelivery($city, $postCode, $street, $num, $quarter, $other, $weight, $amount, $sender_office, $free_delivery = false)
    {
        $sender_name = env('SENDER_NAME', 'ПАОЛО ЕООД');
        $data = [
            'label' => [
                'senderClient' => [
                    'name' => $sender_name,
                    'phones' => ['0888888888']
                ],
                'senderOfficeCode' => $sender_office,
                'receiverClient' => [
                    'name' => 'Иван Иванов',
                    'phones' => ['0888888888']
                ],
                'receiverAddress' => [
                    'city' => [
                        'country' => [
                            'code3' => 'BGR'
                        ],
                        'name' => $city,
                        'postCode' => $postCode
                    ],
                    'other' => $street
                ],
                'packCount' => 1,
                'shipmentType' => 'PACK',
                'weight' => (float) $weight,
                'shipmentDescription' => 'Автомобилни аксесоари',
                'services' => [
                    'cdAmount' => $amount,
                    'smsNotification' => true,
                    'payAfterAccept' => 1,
                    'declaredValueAmount' => $amount,
                    'declaredValueCurrency' => 'BGN',
                    'cdPayOptionsTemplate' => "CD206040"
                ],
            ],
            'mode' => 'calculate'
        ];
        // if ($free_delivery) {
        $data['label']['paymentSenderMethod'] = 'cash';
        // } else {
        //     $data['label']['paymentReceiverMethod'] = 'cash';
        // }

        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Shipments/LabelService.createLabel.json', $data);

        return $response->json();
    }

    public function destroy($parcelId)
    {
        $data['shipmentNumbers'] = [$parcelId];

        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Shipments/LabelService.deleteLabels.json', $data);
        return $response->json();
    }

    public function claculateDeliveryOffice($officeCode, $weight, $amount, $sender_office, $free_delivery = false)
    {
        $sender_name = env('SENDER_NAME', 'ПАОЛО ЕООД');
        $data = [
            'label' => [
                'senderClient' => [
                    'name' => $sender_name,
                    'phones' => ['0888888888']
                ],
                'senderOfficeCode' => $sender_office,
                'receiverClient' => [
                    'name' => 'Иван Иванов',
                    'phones' => ['0888888888']
                ],
                'receiverOfficeCode' => $officeCode,
                'packCount' => 1,
                'shipmentType' => 'PACK',
                'weight' => (float) $weight,
                'shipmentDescription' => 'Автомобилни аксесоари',
                'services' => [
                    'cdAmount' => $amount,
                    'smsNotification' => true,
                    'payAfterAccept' => 1,
                    'declaredValueAmount' => $amount,
                    'declaredValueCurrency' => 'BGN',
                    'cdPayOptionsTemplate' => "CD206040"
                ],
            ],
            'mode' => 'calculate'
        ];

        // if ($free_delivery) {
        $data['label']['paymentSenderMethod'] = 'cash';
        // } else {
        //     $data['label']['paymentReceiverMethod'] = 'cash';
        // }

        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Shipments/LabelService.createLabel.json', $data);

        return $response->json();
    }

    public function createLabel($senderName, $senderPhone, $senderAgent, $juridicalEntity, $clientName, $clientPhone, $city, $postCode, $street, $weight, $amount, $description, $address_note, $declared, $sender_office, $delivery_payer, $contact_name, $packages_count = 1, $mode = "create")
    {
        $sendDate = Carbon::now();

        $data = [
            'label' => [
                'senderClient' => [
                    'name' => $senderName,
                    'phones' => [$senderPhone],
                    'clientNumber' => 'ДГ0068'
                ],

                'senderAgent' => [
                    'name' => $senderAgent,
                    'phones' => [$senderPhone],
                ],
                'senderOfficeCode' => $sender_office,
                'sendDate' => $sendDate->format('Y-m-d'),
                "holidayDeliveryDay" => "workday",
                'receiverClient' => [
                    'name' => $clientName,
                    'phones' => [$clientPhone],
                    'smsNo' => $clientPhone
                ],
                'receiverAddress' => [
                    'city' => [
                        'country' => [
                            'code3' => 'BGR'
                        ],
                        'name' => $city,
                        'postCode' => $postCode
                    ],
                    "other" => $street,
                ],
                'packCount' => intval($packages_count),
                'shipmentType' => 'PACK',
                'weight' => (float) $weight,
                'shipmentDescription' => $description,
                'services' => [
                    'cdAmount' => $amount,
                    'smsNotification' => true,
                    'declaredValueAmount' => $declared,
                    'declaredValueCurrency' => 'BGN',
                    'cdPayOptionsTemplate' => "CD206040"
                ],
                'payment' => [
                    'side' => 'SENDER',
                    'method' => 'CREDIT',
                    'key_word' => 'ДГ0068',
                ],
                'payAfterAccept' => 1,
                'packingListType' => 'digital',
                'packingList' => [
                    [
                        'inventoryNum' => $description,
                        'description' => 'Автоаксесоари',
                        'weight' => (float) $weight,
                        'count' => 1,
                        'price' => $amount
                    ]
                ]
            ],
            'mode' => $mode
        ];
        if ($juridicalEntity) {
            $data['label']['juridicalEntity'] = true;
            $data['label']['receiverAgent']['name'] = $contact_name;
            $data['label']['receiverAgent']['phones'] = [$clientPhone];
        } else {
            $data['label']['juridicalEntity'] = false;
        }
        if ($delivery_payer == "SENDER") {
            $data['label']['paymentSenderMethod'] = "credit";
            $data['label']['method'] = 'ДГ0068';
        } else {
            $data['label']['paymentReceiverMethod'] = "cash";
        }
        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Shipments/LabelService.createLabel.json', $data);
        return $response->json();
    }

    public function createLabelToOffice($senderName, $senderPhone, $senderAgent, $juridicalEntity, $clientName, $clientPhone, $office, $weight, $amount, $description, $declared, $delivery_payer, $sender_office, $contact_name, $packages_count = 1, $mode = 'create')
    {
        $sendDate = Carbon::now();
        $data = [
            'label' => [
                'senderClient' => [
                    'name' => $senderName,
                    'phones' => [$senderPhone],
                    'clientNumber' => 'ДГ0068'
                ],
                'senderAgent' => [
                    'name' => $senderAgent,
                    'phones' => [$senderPhone],
                ],
                'senderOfficeCode' => $sender_office,
                'sendDate' => $sendDate->format('Y-m-d'),
                'receiverClient' => [
                    'name' => $clientName,
                    'phones' => [$clientPhone],
                    'smsNo' => $clientPhone
                ],
                'receiverOfficeCode' => $office,
                'packCount' => intval($packages_count),
                'shipmentType' => 'PACK',
                'weight' => (float) $weight,
                'shipmentDescription' => $description,
                'services' => [
                    'cdAmount' => $amount,
                    'smsNotification' => true,
                    'declaredValueAmount' => $declared,
                    'declaredValueCurrency' => 'BGN',
                    'cdPayOptionsTemplate' => "CD206040"
                ],
                'payAfterAccept' => 1,
                'packingListType' => 'digital',
                'packingList' => [
                    [
                        'inventoryNum' => $description,
                        'description' => 'Автоаксесоари',
                        'weight' => (float) $weight,
                        'count' => 1,
                        'price' => $amount
                    ]
                ]
            ],
            'mode' => $mode
        ];

        if ($juridicalEntity) {
            $data['label']['juridicalEntity'] = true;
            $data['label']['receiverAgent']['name'] = $contact_name;
            $data['label']['receiverAgent']['phones'] = [$clientPhone];
        } else {
            $data['label']['juridicalEntity'] = false;
        }
        if ($delivery_payer == "SENDER") {
            $data['label']['paymentSenderMethod'] = "credit";
            $data['label']['method'] = 'ДГ0068';
        } else {
            $data['label']['paymentReceiverMethod'] = "cash";
        }
        do {
            $response = Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Shipments/LabelService.createLabel.json', $data);
        } while (!$response->json());

        return $response->json();
    }

    public function getTracking($tracking_number)
    {
        $data['shipmentNumbers'] = ["$tracking_number"];
        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Shipments/ShipmentService.getShipmentStatuses.json', $data);
        return $response->json();
    }
}
