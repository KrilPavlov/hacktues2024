<?php


namespace App\Libraries;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use App\Traits\HttpRetryTrait;
use Illuminate\Support\Facades\Http;

class Econt
{
    use HttpRetryTrait;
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
        $response = $this->makeHttpRequestWithRetry(function() {
            return Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Nomenclatures/NomenclaturesService.getCountries.json');
        }, 'Econt', 'getCountries');
        
        return $response ? $response->json() : null;
    }

    public function getCities()
    {
        $data = [
            'countryCode' => $this->country
        ];

        $response = $this->makeHttpRequestWithRetry(function() use ($data) {
            return Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Nomenclatures/NomenclaturesService.getCities.json', $data);
        }, 'Econt', 'getCities');
        
        return $response ? ($response->json()['cities'] ?? []) : [];
    }

    public function getOffice($id, $cityId = null)
    {
        $data = [
            'countryCode' => $this->country,
            'cityID' => $cityId
        ];

        $response = $this->makeHttpRequestWithRetry(function() use ($data) {
            return Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Nomenclatures/NomenclaturesService.getOffices.json', $data);
        }, 'Econt', 'getOffice');
        
        $offices = $response ? ($response->json()['offices'] ?? []) : [];
        
        // array_values is used to reset the keys of the array
        return array_values(Arr::where($offices, function ($value, $key) use ($id) {
            return $value['id'] == $id;
        }));
    }

    public function getOffices($cityId = null)
    {
        $data = [
            'countryCode' => $this->country,
            'cityID' => $cityId
        ];

        $response = $this->makeHttpRequestWithRetry(function() use ($data) {
            return Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Nomenclatures/NomenclaturesService.getOffices.json', $data);
        }, 'Econt', 'getOffices');
        
        return $response ? ($response->json()['offices'] ?? []) : [];
    }

    public function getStreets($cityId)
    {
        $data = [
            'cityID' => $cityId
        ];

        $response = $this->makeHttpRequestWithRetry(function() use ($data) {
            return Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Nomenclatures/NomenclaturesService.getStreets.json', $data);
        }, 'Econt', 'getStreets');

        return $response ? ($response->json()['streets'] ?? []) : [];
    }

    public function claculateDelivery($city, $postCode, $street, $num, $quarter, $other, $weight, $amount, $sender_office, $free_delivery = false)
    {
        $weight = (float) $weight ?? 1;
        if ($weight <= 0) {
            throw new \InvalidArgumentException('Не е посочено тегло на пратката.');
        }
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
                'weight' => $weight,
                'shipmentDescription' => 'Автомобилни аксесоари',
                'services' => [
                    'cdAmount' => $amount,
                    'smsNotification' => true,
                    'payAfterAccept' => 1,
                    'declaredValueAmount' => $amount,
                    'declaredValueCurrency' => 'EUR',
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

        $response = $this->makeHttpRequestWithRetry(function() use ($data) {
            return Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Shipments/LabelService.deleteLabels.json', $data);
        }, 'Econt', 'destroy');
        
        return $response ? $response->json() : null;
    }

    public function claculateDeliveryOffice($officeCode, $weight, $amount, $sender_office, $free_delivery = false)
    {
        $weight = (float) $weight ?? 1;
        if ($weight <= 0) {
            throw new \InvalidArgumentException('Не е посочено тегло на пратката.');
        }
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
                'weight' => $weight,
                'shipmentDescription' => 'Автомобилни аксесоари',
                'services' => [
                    'cdAmount' => $amount,
                    'smsNotification' => true,
                    'payAfterAccept' => 1,
                    'declaredValueAmount' => $amount,
                    'declaredValueCurrency' => 'EUR',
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

        $response = $this->makeHttpRequestWithRetry(function() use ($data) {
            return Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Shipments/LabelService.createLabel.json', $data);
        }, 'Econt', 'claculateDeliveryOffice');

        return $response ? $response->json() : null;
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
                    'declaredValueCurrency' => 'EUR',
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
        
        $response = $this->makeHttpRequestWithRetry(function() use ($data) {
            return Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Shipments/LabelService.createLabel.json', $data);
        }, 'Econt', 'createLabel');
        
        return $response ? $response->json() : null;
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
                    'declaredValueCurrency' => 'EUR',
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
        
        $response = $this->makeHttpRequestWithRetry(function() use ($data) {
            return Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Shipments/LabelService.createLabel.json', $data);
        }, 'Econt', 'createLabelToOffice');

        return $response ? $response->json() : null;
    }

    public function getTracking($tracking_number)
    {
        $data['shipmentNumbers'] = ["$tracking_number"];
        
        $response = $this->makeHttpRequestWithRetry(function() use ($data) {
            return Http::withBasicAuth($this->user, $this->password)->post($this->url . 'Shipments/ShipmentService.getShipmentStatuses.json', $data);
        }, 'Econt', 'getTracking');
        
        return $response ? $response->json() : null;
    }
}
