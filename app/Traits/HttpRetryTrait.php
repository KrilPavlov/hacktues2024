<?php

namespace App\Traits;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

trait HttpRetryTrait
{
    /**
     * Make HTTP request with retry logic
     *
     * @param callable $requestCallback Callback that returns Http response
     * @param string $serviceName Name of the service for logging
     * @param string $endpoint Endpoint name for logging
     * @param int $maxRetries Maximum number of retries
     * @return mixed
     */
    protected function makeHttpRequestWithRetry(callable $requestCallback, string $serviceName, string $endpoint = '', int $maxRetries = 3)
    {
        $attempt = 0;
        
        while ($attempt < $maxRetries) {
            try {
                $response = $requestCallback();
                
                // Check if response is successful
                if ($response->successful()) {
                    return $response;
                }
                
                $statusCode = $response->status();
                $attempt++;
                
                // Retry on 5xx errors (server errors)
                if ($statusCode >= 500 && $statusCode < 600 && $attempt < $maxRetries) {
                    Log::warning("{$serviceName} API Server Error", [
                        'endpoint' => $endpoint,
                        'status_code' => $statusCode,
                        'body' => substr($response->body(), 0, 500),
                        'attempt' => $attempt,
                        'max_retries' => $maxRetries
                    ]);
                    
                    $delay = pow(2, $attempt - 1) * 1000000; // Exponential backoff in microseconds
                    usleep($delay);
                    continue;
                }
                
                // Don't retry on 4xx errors (client errors)
                Log::error("{$serviceName} API Client Error", [
                    'endpoint' => $endpoint,
                    'status_code' => $statusCode,
                    'body' => substr($response->body(), 0, 500),
                    'attempt' => $attempt
                ]);
                
                return $response;
                
            } catch (RequestException $e) {
                $attempt++;
                
                Log::error("{$serviceName} API Request Error", [
                    'endpoint' => $endpoint,
                    'message' => $e->getMessage(),
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
                
                // Retry on connection errors
                if ($attempt < $maxRetries) {
                    $delay = pow(2, $attempt - 1) * 1000000; // Exponential backoff in microseconds
                    usleep($delay);
                    continue;
                }
                
                throw $e;
                
            } catch (\Exception $e) {
                Log::error("{$serviceName} API Unexpected Error", [
                    'endpoint' => $endpoint,
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                
                throw $e;
            }
        }
        
        // If we get here, all retries failed
        Log::error("{$serviceName} API Failed After Retries", [
            'endpoint' => $endpoint,
            'max_retries' => $maxRetries
        ]);
        
        throw new \Exception("{$serviceName} API временно недостъпен след {$maxRetries} опита. Моля опитайте отново по-късно.");
    }
}
