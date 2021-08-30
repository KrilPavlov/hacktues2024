<?php


namespace App\Libraries;


use Illuminate\Support\Facades\Http;

class SpeedyRest
{
    private $base_url;
    private $user;
    private $pass;

    public function __construct()
    {
        $this->base_url = config('speedy.base_url');
        $this->user = config('speedy.user');
        $this->pass = config('speedy.pass');
    }

    public function getOffices($search = '')
    {
        $url = $this->base_url.'/location/office';

        $response = Http::post($url, [
            'userName' => $this->user,
            'password' => $this->pass,
            'name' => $search
        ]);

        return $response->json()['offices'];
    }
}
