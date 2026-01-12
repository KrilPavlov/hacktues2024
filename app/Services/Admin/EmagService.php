<?php

namespace App\Services\Admin;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;


class EmagService
{

    protected $client;
    private $baseUrl;
    private $hash;

    public function __construct()
    {
        $this->client = new Client();
        $this->baseUrl = config('emag.baseUrl');
        $username = config('emag.username');
        $password = config('emag.password');
        $this->hash = base64_encode($username . ':' . $password);
    }

    public function makeApiRequest($method, $endpoint, $options = [], $maxRetries = 3)
    {
        $url = $this->baseUrl . $endpoint;
        $defaultOptions = [
            'headers' => [
                'Authorization' => 'Basic ' . $this->hash,
                'Content-Type' => 'application/json',
            ],
        ];
        $options = array_merge($defaultOptions, $options);
        
        $attempt = 0;
        while ($attempt < $maxRetries) {
            try {
                $response = $this->client->request($method, $url, $options);
                return json_decode($response->getBody(), true);
            } catch (ClientException $e) {
                $response = $e->getResponse();
                $statusCode = $response ? $response->getStatusCode() : 0;
                $body = $response ? $response->getBody()->getContents() : 'No response body';
                
                Log::error('eMAG API Client Error', [
                    'endpoint' => $endpoint,
                    'status_code' => $statusCode,
                    'body' => $body,
                    'attempt' => $attempt + 1
                ]);
                
                if ($statusCode === 403) {
                    return ['isError' => true, 'messages' => ['Нямате достъп до услугите на eMAG: ' . $body]];
                } else {
                    return ['isError' => true, 'messages' => ['Грешка с eMAG: ' . $body]];
                }
            } catch (ServerException $e) {
                $response = $e->getResponse();
                $statusCode = $response ? $response->getStatusCode() : 0;
                $body = $response ? $response->getBody()->getContents() : 'No response body';
                
                $attempt++;
                
                Log::warning('eMAG API Server Error', [
                    'endpoint' => $endpoint,
                    'status_code' => $statusCode,
                    'body' => substr($body, 0, 500), // Truncate long HTML responses
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
                
                // Retry on 503 (Service Unavailable) and 500 (Internal Server Error)
                if (($statusCode === 503 || $statusCode === 500) && $attempt < $maxRetries) {
                    $delay = pow(2, $attempt) * 1000000; // Exponential backoff in microseconds
                    usleep($delay);
                    continue;
                }
                
                return ['isError' => true, 'messages' => ['eMAG API временно недостъпен (HTTP ' . $statusCode . '). Моля опитайте отново по-късно.']];
            } catch (RequestException $e) {
                $attempt++;
                
                Log::error('eMAG API Request Error', [
                    'endpoint' => $endpoint,
                    'message' => $e->getMessage(),
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
                
                // Retry on connection errors
                if ($attempt < $maxRetries) {
                    $delay = pow(2, $attempt) * 1000000; // Exponential backoff in microseconds
                    usleep($delay);
                    continue;
                }
                
                return ['isError' => true, 'messages' => ['Грешка при свързване с eMAG API: ' . $e->getMessage()]];
            } catch (\Exception $e) {
                Log::error('eMAG API Unexpected Error', [
                    'endpoint' => $endpoint,
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                
                return ['isError' => true, 'messages' => ['Неочаквана грешка при извикване на eMAG API: ' . $e->getMessage()]];
            }
        }
        
        return ['isError' => true, 'messages' => ['eMAG API временно недостъпен след ' . $maxRetries . ' опита. Моля опитайте отново по-късно.']];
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

    public function readAllCategories($page)
    {
        $options = [
            'json' => [
                'data' => [
					'currentPage' => $page,
                ],
            ],
        ];
        $response = $this->makeApiRequest('POST', "/category/read", $options);
        return $response;
    }
}
