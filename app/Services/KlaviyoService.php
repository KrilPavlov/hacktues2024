<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KlaviyoService
{
    private $apiKey;
    private $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.klaviyo.base_url');
        $this->apiKey = config('services.klaviyo.api_key');
    }

    public function addSubscriber($subscriberData)
    {
        $subscriberData = $subscriberData->toArray();

        $requestData = [
            'data' => [
                'type' => 'profile',
                'attributes' => [
                    'email' => $subscriberData['email']
                ]
            ]
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Klaviyo-API-Key ' . $this->apiKey,
            'Accept' => 'application/vnd.api+json',
            'Content-Type' => 'application/vnd.api+json',
            'revision' => '2024-10-15'
        ])->post("{$this->baseUrl}/profiles", $requestData);

        if (!$response->successful()) {
            Log::error('Klaviyo API Error', [
                'status' => $response->status(),
                'response' => $response->json(),
                'email' => $subscriberData['email']
            ]);
        }

        return response()->json(['success' => true, 'message' => 'User successfully sent to Klaviyo!']);
    }

    public function suppressProfile($email)
    {
        $requestData = [
            'data' => [
                'type' => 'profile-suppression-bulk-create-job',
                'attributes' => [
                    'profiles' => [
                        'data' => [
                            [
                                'type' => 'profile',
                                'attributes' => [
                                    'email' => $email
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Klaviyo-API-Key ' . $this->apiKey,
            'Accept' => 'application/vnd.api+json',
            'Content-Type' => 'application/vnd.api+json',
            'revision' => '2024-10-15'
        ])->post("{$this->baseUrl}/profile-suppression-bulk-create-jobs", $requestData);

        if (!$response->successful()) {
            Log::error('Klaviyo API Error', [
                'status' => $response->status(),
                'response' => $response->json(),
                'email' => $email
            ]);
        }

        return response()->json(['success' => true, 'message' => 'User suppressed in Klaviyo list!']);
    }

}
