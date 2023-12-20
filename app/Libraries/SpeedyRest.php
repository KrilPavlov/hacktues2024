<?php


namespace App\Libraries;


use Illuminate\Support\Facades\Http;

class SpeedyRest
{
    private $base_url;
    private $user;
    private $pass;
    private $countryId; 

    public function __construct()
    {
        $this->base_url = config('speedy.base_url');
        $this->user = config('speedy.user');
        $this->pass = config('speedy.pass');
        $this->countryId = 100;
    }

    public function streets($name, $siteId)
    {
        $response = Http::post($this->base_url.'/location/street', [
            'userName' => $this->user,
            'password' => $this->pass,
            'siteId' => intval($siteId),
            'name' => $name,
        ]);

        return $response->json()['streets'];
    }
    public function cities($query, $region = null)
    {
        $response = Http::post($this->base_url.'/location/site', [
            'userName' => $this->user,
            'password' => $this->pass,
            'countryId' => $this->countryId,
            'name' => $query,
            'region' => $region
        ]);
        return $response->json()['sites'];
    }

    public function getOffices($search = '', $city, $city_id)
    {
        $url = $this->base_url.'/location/office';

        $response = Http::post($url, [
            'userName' => $this->user,
            'password' => $this->pass,
            'name' => $search,
            'siteName ' => $city ,
            'siteId' => $city_id
        ]);
        return $response->json()['offices'];
    }

    public function calculateDelivery($deliveryMethod, $officeId, $siteId, $postCode, $amount, $weight, $total_price)
    {
        if ($deliveryMethod == 'office') {
            $recipient = [
                'privatePerson' => true,
                'pickupOfficeId' => $officeId,
            ];
        } else {
            $recipient = [
                'privatePerson' => true,
                'addressLocation' => [
                    'siteId' => $siteId,
                    'postCode' => $postCode
                ],
            ];
        }

        $data = [
            'userName' => $this->user,
            'password' => $this->pass,
            'recipient' => $recipient,
            'service' => [
                'autoAdjustPickupDate' => true,
                'serviceIds' => [505],
                'additionalServices' => [
                    'cod' => [
                        'amount' => $amount
                    ],
                    'declaredValue' => [
                        'amount' => $total_price ?? $amount,
                        'fragile' => true
                    ]
                ]
            ],
            'content' => [
                'parcelsCount' => 1,
                'totalWeight' => $weight
            ],
            'payment' => [
                'courierServicePayer' => 'RECIPIENT'
            ]
        ];

        $response = Http::post($this->base_url.'/calculate', $data);

        return $response->json();
    }
}
