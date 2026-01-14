<?php


namespace App\Libraries;


use App\Traits\HttpRetryTrait;
use Illuminate\Support\Facades\Http;

class SpeedyRest
{
    use HttpRetryTrait;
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
        $response = $this->makeHttpRequestWithRetry(function() use ($name, $siteId) {
            return Http::post($this->base_url . '/location/street', [
                'userName' => $this->user,
                'password' => $this->pass,
                'siteId' => intval($siteId),
                'name' => $name,
            ]);
        }, 'SpeedyRest', 'streets');

        return $response ? ($response->json()['streets'] ?? []) : [];
    }
    public function cities($query, $region = null)
    {
        $response = $this->makeHttpRequestWithRetry(function() use ($query, $region) {
            return Http::post($this->base_url . '/location/site', [
                'userName' => $this->user,
                'password' => $this->pass,
                'countryId' => $this->countryId,
                'name' => $query,
                'region' => $region
            ]);
        }, 'SpeedyRest', 'cities');
        
        return $response ? ($response->json()['sites'] ?? []) : [];
    }

    public function createShipment(array $recipient, array $service, array $content, array $payment, $comment)
    {
        $response = $this->makeHttpRequestWithRetry(function() use ($recipient, $service, $content, $payment, $comment) {
            return Http::post($this->base_url . '/shipment', [
                'userName' => $this->user,
                'password' => $this->pass,
                'recipient' => $recipient,
                'service' => $service,
                'content' => $content,
                'payment' => $payment,
                'shipmentNote' => $comment
            ]);
        }, 'SpeedyRest', 'createShipment');

        return $response ? $response->json() : null;
    }

    public function getOffices($search = '', $city, $city_id)
    {
        $url = $this->base_url . '/location/office';

        $response = $this->makeHttpRequestWithRetry(function() use ($url, $search, $city, $city_id) {
            return Http::post($url, [
                'userName' => $this->user,
                'password' => $this->pass,
                'name' => $search,
                'siteName ' => $city,
                'siteId' => $city_id
            ]);
        }, 'SpeedyRest', 'getOffices');
        
        return $response ? ($response->json()['offices'] ?? []) : [];
    }

    public function calculateDelivery($deliveryMethod, $officeId, $siteId, $postCode, $amount, $weight, $declared_value, $packages_count = 1, $free_delivery)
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
                    'siteId' => intval($siteId),
                    'postCode' => intval($postCode),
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
                        'amount' => $amount,
                        "processingType" => "POSTAL_MONEY_TRANSFER",
                    ],
                    'declaredValue' => [
                        'amount' => $declared_value ?? $amount,
                        'fragile' => true
                    ]
                ]
            ],
            'content' => [
                'parcelsCount' => 1, // intval($packages_count),
                'totalWeight' => $weight
            ]
        ];

        $data['payment']['courierServicePayer'] = 'SENDER';
        // if ($free_delivery) {
        //     $data['payment']['courierServicePayer'] = 'SENDER';
        // } else {
        //     $data['payment']['courierServicePayer'] = 'RECIPIENT';
        // }

        $response = $this->makeHttpRequestWithRetry(function() use ($data) {
            return Http::post($this->base_url . '/calculate', $data);
        }, 'SpeedyRest', 'calculateDelivery');
        
        return $response ? $response->json() : null;
    }

    public function printRequest($parcelId)
    {
        $printRequest = [
            'userName' => $this->user,
            'password' => $this->pass,
            'paperSize' => 'A6',
            'parcels' => []
        ];

        if(is_array($parcelId)){
            foreach($parcelId as $parcel){
                array_push($printRequest['parcels'], ['parcel' => ['id' => $parcel['id']]]);
            }
        }
        else{
            $printRequest['parcels'][] = ['parcel' => ['id' => $parcelId]];
        }
        
        $response = $this->makeHttpRequestWithRetry(function() use ($printRequest) {
            return Http::post($this->base_url . '/print', $printRequest);
        }, 'SpeedyRest', 'printRequest');
        
        return $response ? $response->body() : null;
    }

    public function destroy($parcelId)
    {
        $destroyRequest = [
            'userName' => $this->user,
            'password' => $this->pass,
            "shipmentId" => $parcelId,
            "comment" => "Изтриване на поръчка."
        ];
        
        $response = $this->makeHttpRequestWithRetry(function() use ($destroyRequest) {
            return Http::post($this->base_url . '/shipment/cancel', $destroyRequest);
        }, 'SpeedyRest', 'destroy');
        
        return $response ? $response->json() : null;
    }

    public function getTracking($tracking_number)
    {
        $url = $this->base_url . '/track';
        
        $response = $this->makeHttpRequestWithRetry(function() use ($url, $tracking_number) {
            return Http::post($url, [
                'userName' => $this->user,
                'password' => $this->pass,
                'parcels' => [["id" => $tracking_number]],
                // "lastOperationOnly" => true
            ]);
        }, 'SpeedyRest', 'getTracking');
        
        return $response ? $response->json() : null;
    }
}
