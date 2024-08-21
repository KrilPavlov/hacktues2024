<?php

namespace App\Services\Admin;

use GuzzleHttp\Client;

class EmagService
{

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
                'data' => [],
            ],
        ];
        $response = $this->makeApiRequest('POST', "/vat/read", $options);
        //dd($response);
        return $response;
    }

    public function uploadProduct($item)
    {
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
                'vendor_category_id' => $item->getFirstCategory()->name,
                'name' => $item->name,
                'stock' => [
                    [
                        'warehouse_id' => 1,
                        'value' => $item->getQty()
                    ]
                ],

                'characteristics' => [
                    [
                        'id' => 5704,
                        'value' => 'Аксесоар',
                    ]
                ],
                'sale_price' => $item->priceForEmag(),
                'vat_id' => 6,
                'brand' => $item->getBrandName(),
                'ean' => [$item->ean],
                'part_number' => $item->code,
                'description' => $item->description,
                'images' => $images,
                'source_language' => 'bg_BG',
                'handling_time' => [
                    [
                        'warehouse_id' => 1,
                        'value' => 3
                    ]
                ],
                'status' => 1

            ]
        ];
        $options = [
            'json' => [
                'data' => $payload
            ]
        ];

        $response = $this->makeApiRequest('POST', $endpoint, $options);
        return $response;
    }

    public function updateProduct($item)
    {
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
                'name' => $item->name,
                'stock' => [
                    [
                        'warehouse_id' => 1,
                        'value' => $item->getQty()
                    ]
                ],
                'sale_price' => $item->priceForEmag(),
                'vat_id' => 6,
                'brand' => $item->getBrandName(),
                'ean' => [$item->ean],
                'part_number' => $item->code,
                'description' => $item->description,
                'images' => $images,
                'source_language' => 'bg_BG',
                'status' => 1
            ]
        ];
        $options = [
            'json' => [
                'data' => $payload
            ]
        ];
        $response = $this->makeApiRequest('POST', $endpoint, $options);
        return $response;
    }

    public function updateStock($item)
    {
        $endpoint = "/offer_stock/$item->id";
        $payload = [
            [
                'stock' => [
                    [
                        'warehouse_id' => 1,
                        'value' => $item->getQty()
                    ]
                ],
            ]
        ];
        $options = [
            'json' => [
                'data' => $payload
            ]
        ];

        $response = $this->makeApiRequest('POST', $endpoint, $options);
        return $response;
    }

    public function makeInactive($item)
    {
        $endpoint = "/product_offer/save";

        $payload = [
            [
                'id' => $item->id,
                'status' => 0           // Status inactive
            ]
        ];
        $options = [
            'json' => [
                'data' => $payload
            ]
        ];
        $response = $this->makeApiRequest('POST', $endpoint, $options);
        return $response;
    }

    public function updateProductPrice($item)
    {
        $endpoint = "/product_offer/save";

        $payload = [
            [
                'id' => $item->id,
                'sale_price' => $item->priceForEmag(),
            ]
        ];
        $options = [
            'json' => [
                'data' => $payload
            ]
        ];
        $response = $this->makeApiRequest('POST', $endpoint, $options);
        return $response;
    }

}
