<?php

namespace App\Services\Admin;
use GuzzleHttp\Client;

class EmagService {

    protected $client;
    private $baseUrl;
    private $hash;

public function __construct()
{
    $this->client = new Client();
    $this->baseUrl = 'https://marketplace-api.emag.bg/api-3';
    $username = 'contact@maxauto24.com';
    $password = '1S5Ocbx';
    $this->hash = base64_encode($username . ':' . $password);
}

    public function makeApiRequest($method, $endpoint, $options = [])
    {
        $url = $this->baseUrl . $endpoint;
        $defaultOptions = [
            'headers' => [
                'Authorization' => 'Basic ' . $this->hash,
                'Content-Type' => 'application/json',
            ],
        ];
        $options = array_merge($defaultOptions, $options);
        $response = $this->client->request($method, $url, $options);
        return json_decode($response->getBody(), true);
    }

    public function readCategory($categoryId)
    {
        $options = [
            'json' => [
                'data' => [
                    'id' => $categoryId,
                ],
            ],
        ];
        $response = $this->makeApiRequest('POST', "/category/read", $options);
        //dd($response);
        return $response;
    }

    public function readVat()
    {
        $options = [
            'json' => [
                'data' => [
                ],
            ],
        ];
        $response = $this->makeApiRequest('POST', "/vat/read", $options);
        //dd($response);
        return $response;
    }

    public function uploadProduct($item) {

        $endpoint = "/product_offer/save";
        $images = [];

        foreach ($item->media->sortBy('sort') as $image) {
            $images[] = [
                'url' => 'https://maxauto24.com/Images/Items/Big/' . $image->image,
            ];
        }

        $payload = [
            [
                'id' => $item->id,
                'category_id' => 3950,
                'name' => 'Тестов продукт с цел интеграция на API-то',
                'stock' => [
                    [
                        'warehouse_id' => 1,
                        'value' => $item->getQty()
                    ]
                ],
                'characteristics' => [
                 ['id' => 5704,
                  'value' => 'Аксесоар',
                     ]
                ],
                'sale_price' => $item->priceForEmag(),
                'vat_id' => 6,
                'brand' => 'Paolo',
                'ean' => [$item->ean],
                'part_number' => $item->code,
                'description' => $item->description,
                'images' => $images,
            ]
        ];
        $options = [
            'json' => [
                'data' => $payload
            ]
        ];

        $response = $this->makeApiRequest('POST', $endpoint, $options);

        //dd($response);

        return $response;
    }

}
