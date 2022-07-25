<?php


namespace App\Libraries;

use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class Econt
{
    private $url;
    private $user;
    private $password;
    private $country;

    public function __construct()
    {
        $this->url = config('econt.url');
        $this->user = config('econt.user');
        $this->password = config('econt.password');
        $this->country = 'BGR';
    }

    public function getCountries()
    {
        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url.'Nomenclatures/NomenclaturesService.getCountries.json');

        dd($response->body());
    }

    public function getCities()
    {
        $data = [
            'countryCode' => $this->country
        ];

        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url.'Nomenclatures/NomenclaturesService.getCities.json', $data);

        return $response->json()['cities'];
    }

    public function getOffices($cityId = null)
    {
        $data = [
            'countryCode' => $this->country,
            'cityID' => $cityId
        ];

        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url.'Nomenclatures/NomenclaturesService.getOffices.json', $data);

        return $response->json()['offices'];
    }

    public function getStreets($cityId)
    {
        $data = [
            'cityID' => $cityId
        ];

        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url.'Nomenclatures/NomenclaturesService.getStreets.json', $data);

        return $response->json()['streets'];
    }

    public function claculateDelivery($city, $postCode, $street, $num, $quarter, $other, $weight)
    {
        $data = [
            'label' => [
                'senderClient' => [
                    'name' => 'ПАОЛО',
                    'phones' => ['0888888888']
                ],
                'senderAddress' => [
                    'city' => [
                        'country' => [
                            'code3' => 'BGR'
                        ],
                        'name' => 'София',
                        'postCode' => '1000'
                    ],
                    'street' => 'ул. Проф. Георги Брадистилов',
                    'num' => '6'
                ],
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
                    'street' => $street,
                    'num' => $num,
                    'quarter' => $quarter,
                    'other' => $other
                ],
                'packCount' => 1,
                'shipmentType' => 'PACK',
                'weight' => (float) $weight,
                'shipmentDescription' => 'Автомобилни аксесоари'
            ],
            'mode' => 'calculate'
        ];

        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url.'Shipments/LabelService.createLabel.json', $data);

        return $response->json();
    }

    public function claculateDeliveryOffice($officeCode, $weight)
    {
        $data = [
            'label' => [
                'senderClient' => [
                    'name' => 'ПАОЛО',
                    'phones' => ['0888888888']
                ],
                'senderAddress' => [
                    'city' => [
                        'country' => [
                            'code3' => 'BGR'
                        ],
                        'name' => 'София',
                        'postCode' => '1000'
                    ],
                    'street' => 'ул. Проф. Георги Брадистилов',
                    'num' => '6'
                ],
                'receiverClient' => [
                    'name' => 'Иван Иванов',
                    'phones' => ['0888888888']
                ],
                'receiverOfficeCode' => $officeCode,
                'packCount' => 1,
                'shipmentType' => 'PACK',
                'weight' => (float) $weight,
                'shipmentDescription' => 'Автомобилни аксесоари'
            ],
            'mode' => 'calculate'
        ];

        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url.'Shipments/LabelService.createLabel.json', $data);

        return $response->json();
    }

    public function createLabel($senderName, $senderPhone, $clientName, $clientPhone, $city, $postCode, $street, $num, $weight, $amount, $sendDate)
    {
        $sendDate = Carbon::createFromFormat('d-m-Y', $sendDate);

        $data = [
            'label' => [
                'senderClient' => [
                    'name' => $senderName,
                    'phones' => [$senderPhone]
                ],
                'senderAddress' => [
                    'city' => [
                        'country' => [
                            'code3' => 'BGR'
                        ],
                        'name' => 'София',
                        'postCode' => '1000'
                    ],
                    'street' => 'ул. Проф. Георги Брадистилов',
                    'num' => '6'
                ],
                'sendDate' => $sendDate->format('Y-m-d'),
                'receiverClient' => [
                    'name' => $clientName,
                    'phones' => [$clientPhone]
                ],
                'receiverAddress' => [
                    'city' => [
                        'country' => [
                            'code3' => 'BGR'
                        ],
                        'name' => 'София',
                        'postCode' => $postCode
                    ],
                    'street' => $street,
                    'num' => $num,
                    'other' => ''
                ],
                'packCount' => 1,
                'shipmentType' => 'PACK',
                'weight' => (float) $weight,
                'shipmentDescription' => 'Автомобилни аксесоари',
                'services' => [
                    'cdAmount' => $amount
                ]
            ],
            'mode' => 'create'
        ];

        $response = Http::withBasicAuth($this->user, $this->password)->post($this->url.'Shipments/LabelService.createLabel.json', $data);

        return $response->json();
    }
}
