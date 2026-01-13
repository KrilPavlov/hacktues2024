<?php

namespace App\Services;

use App\Traits\HttpRetryTrait;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class KlaviyoService
{
    use HttpRetryTrait;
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

        $response = $this->makeHttpRequestWithRetry(function() use ($requestData) {
            return Http::withHeaders([
                'Authorization' => 'Klaviyo-API-Key ' . $this->apiKey,
                'Accept' => 'application/vnd.api+json',
                'Content-Type' => 'application/vnd.api+json',
                'revision' => '2024-10-15'
            ])->post("{$this->baseUrl}/profiles", $requestData);
        }, 'Klaviyo', 'addSubscriber');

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

        $response = $this->makeHttpRequestWithRetry(function() use ($requestData) {
            return Http::withHeaders([
                'Authorization' => 'Klaviyo-API-Key ' . $this->apiKey,
                'Accept' => 'application/vnd.api+json',
                'Content-Type' => 'application/vnd.api+json',
                'revision' => '2024-10-15'
            ])->post("{$this->baseUrl}/profile-suppression-bulk-create-jobs", $requestData);
        }, 'Klaviyo', 'suppressProfile');

        return response()->json(['success' => true, 'message' => 'User suppressed in Klaviyo list!']);
    }

}
