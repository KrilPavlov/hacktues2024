<?php

namespace App\Libraries;

use GuzzleHttp\Client;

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
        $response = $client->post($url, [
            'form_params' => $data
        ]);

        return json_decode($response->getBody());
    }
}
