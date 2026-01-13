<?php

namespace App\Libraries;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class Recaptcha
{
    public function verify($response)
    {
        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret' => config('recaptcha.secret'),
            'response' => $response
        ];

        $client = new Client();
        $maxRetries = 3;
        $attempt = 0;
        
        while ($attempt < $maxRetries) {
            try {
                $httpResponse = $client->post($url, [
                    'form_params' => $data
                ]);
                
                return json_decode($httpResponse->getBody());
                
            } catch (ClientException $e) {
                Log::error('reCAPTCHA API Client Error', [
                    'message' => $e->getMessage(),
                    'attempt' => $attempt + 1
                ]);
                throw $e;
                
            } catch (ServerException $e) {
                $attempt++;
                $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 0;
                
                Log::warning('reCAPTCHA API Server Error', [
                    'status_code' => $statusCode,
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
                
                if (($statusCode === 503 || $statusCode === 500) && $attempt < $maxRetries) {
                    $delay = pow(2, $attempt) * 1000000;
                    usleep($delay);
                    continue;
                }
                
                throw $e;
                
            } catch (RequestException $e) {
                $attempt++;
                
                Log::error('reCAPTCHA API Request Error', [
                    'message' => $e->getMessage(),
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
                
                if ($attempt < $maxRetries) {
                    $delay = pow(2, $attempt) * 1000000;
                    usleep($delay);
                    continue;
                }
                
                throw $e;
            }
        }
        
        throw new \Exception('reCAPTCHA API временно недостъпен след ' . $maxRetries . ' опита.');
    }
}
