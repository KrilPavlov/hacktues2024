<?php


namespace App\Libraries;


use App\Models\Order;
use App\Traits\HttpRetryTrait;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Gensoft
{
    use HttpRetryTrait;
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

    public function getAllProducts()
    {
        $url = $this->base_url.'/Articles';

        $response = $this->makeHttpRequestWithRetry(function() use ($url) {
            return Http::timeout(30)
                ->connectTimeout(10)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'ApiAuthentication' => '{ "database": "'.$this->db.'", "username": "'.$this->user.'", "password": "'.$this->password.'" }'
                ])->post($url);
        }, 'Gensoft', '/Articles');

        return $response->json();
    }

    // $lastSyncDT in format - 2020-10-18T22:00:00.000
    public function getProducts($lastSyncDT)
    {
        $url = $this->base_url.'/Articles';

        if ($lastSyncDT) {
            $url .= '?lastSyncDT='.$lastSyncDT;
        }

        $response = $this->makeHttpRequestWithRetry(function() use ($url) {
            return Http::timeout(30)
                ->connectTimeout(10)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'ApiAuthentication' => '{ "database": "'.$this->db.'", "username": "'.$this->user.'", "password": "'.$this->password.'" }'
                ])->get($url);
        }, 'Gensoft', '/Articles');

        return $response->json();
    }

    public function getProductsByCodes(array $codes)
    {
        $url = $this->base_url.'/Articles';

        $response = $this->makeHttpRequestWithRetry(function() use ($url, $codes) {
            return Http::timeout(30)
                ->connectTimeout(10)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'ApiAuthentication' => '{ "database": "'.$this->db.'", "username": "'.$this->user.'", "password": "'.$this->password.'" }'
                ])->post($url, $codes);
        }, 'Gensoft', '/Articles');

        return $response->json();
    }

    public function sendOrder(Order $order)
    {
        $url = $this->base_url.'/Order';

        if ($order->getInvData()) {
            $company = $order->getCompany();
            $email = $order->getOrderEmail();
            $phone = $order->getOrderPhone();
            $city = $order->getCityInvoice();
            $name = $order->getName();
            $address = $order->getAddressInvoice();
        } else {
            if ((isset($order->shipping) && $order->shipping == "econt") || $order->getCourier() == 1) {
                $company = 'ЕКОНТ ЕКСПРЕС ДРЕБНО';
                $name = 'ЕКОНТ ЕКСПРЕС ДРЕБНО';
                $email = 'contact@maxauto24.com';
                $phone = '0895536988';
                $city = '';
                $address = '';
            } else if ((isset($order->shipping) && $order->shipping == "speedy") || $order->getCourier() == 2) {
                $company = 'СПИДИ ДРЕБНО';
                $name = 'СПИДИ ДРЕБНО';
                $email = 'info@maxauto24.com';
                $phone = '0887092850';
                $city = '';
                $address = '';
            }
        }

        $data = [
            "PaymentType" => '1',
            "OrderNumber" => $order->number,
            "OrderDate" => strftime("%d-%m-%Y", $order->date),
            "WebURL" => 'https://maxauto24.com/',
            "Contragent" => [
                "Name" => $company,
                "Email" => $email,
                "City" => $city,
                "Address" => $address,
                "Phone" => $phone,
                "PostCode" => $order->getZipInvoice(),
                "Bulstat" => $order->getCompanyVat(),
                "MOL" => $name,
                // "VATNumber" => $order->getCompanyVat()
            ],
            'OrderItems' => $order->getItemsForGensoft()
        ];

        Log::channel('gensoft')->debug('Order data: '.print_r($data, true));

        $response = $this->makeHttpRequestWithRetry(function() use ($url, $data) {
            return Http::timeout(30)
                ->connectTimeout(10)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'ApiAuthentication' => '{ "database": "'.$this->db.'", "username": "'.$this->user.'", "password": "'.$this->password.'" }'
                ])->post($url, $data);
        }, 'Gensoft', '/Order');

        return $response->json();
    }
}
