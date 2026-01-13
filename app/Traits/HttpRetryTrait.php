<?php

namespace App\Traits;

use Illuminate\Http\Client\ConnectionException;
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
     * @param int $timeout Timeout in seconds (default: 30)
     * @param int $connectTimeout Connection timeout in seconds (default: 10)
     * @return mixed
     */
    protected function makeHttpRequestWithRetry(
        callable $requestCallback, 
        string $serviceName, 
        string $endpoint = '', 
        int $maxRetries = 3,
        int $timeout = 30,
        int $connectTimeout = 10
    ) {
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
                
            } catch (ConnectionException $e) {
                $attempt++;
                
                $errorMessage = $e->getMessage();
                $isTimeoutError = $this->isTimeoutError($errorMessage);
                
                Log::warning("{$serviceName} API Connection Error", [
                    'endpoint' => $endpoint,
                    'message' => $errorMessage,
                    'is_timeout' => $isTimeoutError,
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
                
                // Retry on connection errors (timeouts, connection refused, etc.)
                if ($attempt < $maxRetries) {
                    $delay = pow(2, $attempt - 1) * 1000000; // Exponential backoff in microseconds
                    usleep($delay);
                    continue;
                }
                
                // After all retries failed, throw a user-friendly exception
                throw new \Exception(
                    "{$serviceName} API е временно недостъпен. " . 
                    ($isTimeoutError 
                        ? "Времето за изчакване изтече. Моля опитайте отново по-късно." 
                        : "Възникна проблем с връзката. Моля опитайте отново по-късно."),
                    0,
                    $e
                );
                
            } catch (RequestException $e) {
                $attempt++;
                
                $errorMessage = $e->getMessage();
                $isTimeoutError = $this->isTimeoutError($errorMessage);
                
                Log::error("{$serviceName} API Request Error", [
                    'endpoint' => $endpoint,
                    'message' => $errorMessage,
                    'is_timeout' => $isTimeoutError,
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
                
                // Retry on connection/timeout errors
                if ($isTimeoutError && $attempt < $maxRetries) {
                    $delay = pow(2, $attempt - 1) * 1000000; // Exponential backoff in microseconds
                    usleep($delay);
                    continue;
                }
                
                // For non-timeout request errors, don't retry
                throw $e;
                
            } catch (\Exception $e) {
                $attempt++;
                
                $errorMessage = $e->getMessage();
                $isTimeoutError = $this->isTimeoutError($errorMessage);
                
                Log::error("{$serviceName} API Unexpected Error", [
                    'endpoint' => $endpoint,
                    'message' => $errorMessage,
                    'is_timeout' => $isTimeoutError,
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries,
                    'trace' => $e->getTraceAsString()
                ]);
                
                // Retry on timeout errors even if it's a generic exception
                if ($isTimeoutError && $attempt < $maxRetries) {
                    $delay = pow(2, $attempt - 1) * 1000000;
                    usleep($delay);
                    continue;
                }
                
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
    
    /**
     * Check if the error message indicates a timeout error
     *
     * @param string $errorMessage
     * @return bool
     */
    private function isTimeoutError(string $errorMessage): bool
    {
        $timeoutPatterns = [
            'Connection timed out',
            'cURL error 7',
            'cURL error 28',
            'Failed to connect',
            'Connection refused',
            'timeout',
            'timed out',
            'Operation timed out'
        ];
        
        foreach ($timeoutPatterns as $pattern) {
            if (stripos($errorMessage, $pattern) !== false) {
                return true;
            }
        }
        
        return false;
    }
}
