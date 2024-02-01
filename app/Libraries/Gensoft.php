<?php


namespace App\Libraries;


use App\Models\Order;
use Illuminate\Support\Facades\Http;

class Gensoft
{
    private $db;
    private $user;
    private $password;
    private $base_url;

    public function __construct()
    {
        $this->db = config('gensoft.db');
        $this->user = config('gensoft.user');
        $this->password = config('gensoft.password');
        $this->base_url = config('gensoft.base_url');
    }

    // $lastSyncDT in format - 2020-10-18T22:00:00.000
    public function getProducts($lastSyncDT = null)
    {
        $url = $this->base_url.'/Articles';

        if ($lastSyncDT) {
            $url .= '?lastSyncDT='.$lastSyncDT;
        }

        /*$response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'ApiAuthentication' => '{ "database": "'.$this->db.'", "username": "'.$this->user.'", "password": "'.$this->password.'" }'
        ])->post($url, [
            'database' => $this->db,
            'username' => $this->user,
            'password' => $this->password
        ]);*/

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'ApiAuthentication' => '{ "database": "'.$this->db.'", "username": "'.$this->user.'", "password": "'.$this->password.'" }'
        ])->get($url);

        return $response->json();
    }

    public function getProductsByCodes(array $codes)
    {
        $url = $this->base_url.'/Articles';

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'ApiAuthentication' => '{ "database": "'.$this->db.'", "username": "'.$this->user.'", "password": "'.$this->password.'" }'
        ])->post($url, $codes);

        return $response->json();
    }

    public function sendOrder(Order $order)
    {
        $url = $this->base_url.'/Order';

        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'ApiAuthentication' => '{ "database": "'.$this->db.'", "username": "'.$this->user.'", "password": "'.$this->password.'" }'
        ])->post($url, [
            "PaymentType" => '1',
            "OrderNumber" => $order->number,
            "OrderDate" => strftime("%d-%m-%Y", $order->date),
            "WebURL" => 'https://maxauto24.com/',
            "Contragent" => [
                "Name" => $order->getCompany(),
                "Email" => $order->getOrderEmail(),
                "City" => $order->getCityInvoice(),
                "Address" => $order->getAddressInvoice(),
                "Phone" => $order->getOrderPhone(),
                "PostCode" => $order->getZipInvoice(),
                "Bulstat" => $order->getCompanyVat(),
                "MOL" => $order->getName(),
                "VATNumber" => $order->getCompanyVat()
            ],
            'OrderItems' => $order->getItemsForGensoft()
        ]);

        return $response->json();
    }
}
