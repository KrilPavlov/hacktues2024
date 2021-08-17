<?php


namespace App\Libraries;


use GuzzleHttp\Client;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Borica
{
    const PAYMENT_TRTYPE = 1;
    const AUTH_TRTYPE = 12;
    const FINISH_AUTH_TRTYPE = 21;
    const CANCEL_AUTH_TRTYPE = 22;
    const CANCEL_PAYMENT_TRTYPE = 24;
    const CHECK_TRANSACTION_TRTYPE = 90;

    private $gatewayURL = 'https://3dsgate.borica.bg/';
    private $testGatewayURL = 'https://3dsgate-dev.borica.bg/';
    private $terminalID;
    private $privateKey;
    private $privateKeyPassword;
    private $currency;
    private $merchantUrl;
    private $merchantID;
    private $country;
    private $order;
    private $amount;
    private $backRef;
    private $email;
    private $description;
    private $merchantName;
    private $nonce;

    public function __construct()
    {
        $this->terminalID = config('borica.terminal_id');
        $this->privateKey = config('borica.private_key_file');
        $this->privateKeyPassword = config('borica.private_key_password');
        $this->currency = config('borica.currency');
        $this->merchantUrl = config('borica.merch_url');
        $this->merchantName = config('borica.merchant_name');
        $this->merchantID = config('borica.merchant_id');
        $this->country = config('borica.country');
        $this->nonce = strtoupper(bin2hex(openssl_random_pseudo_bytes(16)));
    }

    /**
     * URL на търговеца за изпращане на резултата от авторизацията
     *
     * @param string $url
     */
    public function setBackRef(string $url)
    {
        $this->backRef = $url;
    }

    /**
     * Сумата ан поръчката заедно с десетичната точка (Пример: 10.20)
     *
     * @param float $amount
     */
    public function setAmount(float $amount)
    {
        $this->amount = $amount;
    }

    /**
     * Съдържа само цифри
     *
     * @param string $order
     */
    public function setOrder(string $order)
    {
        $this->order = $order;
    }

    /**
     * Имейл на търговеца за ъпдейт на статус на плащане
     *
     * @param string $email
     */
    public function setEmail(string $email)
    {
        $this->email = $email;
    }

    /**
     * Описание на поръчката
     *
     * @param string $description
     */
    public function setDescription(string $description)
    {
        $this->description = $description;
    }

    public function getData($trType = 1)
    {
        $timestamp = now()->timezone('UTC')->format('YmdHis');

        $pSign = $this->signMessage($this->getSignData(self::PAYMENT_TRTYPE, $timestamp));
        $adCustBorOrderId = $this->order . Str::upper(Str::random(16));

        $data = [
            'TRTYPE' => $trType,
            'AMOUNT' => $this->amount,
            'CURRENCY' => $this->currency,
            'ORDER' => $this->order,
            'DESC' => $this->description,
            'MERCH_URL' => $this->merchantUrl,
            'MERCH_NAME' => $this->merchantName,
            'MERCHANT' => $this->merchantID,
            'MERCH_GMT' => '+02',
            'TERMINAL' => $this->terminalID,
            'EMAIL' => $this->email,
            'COUNTRY' => $this->country,
            'TIMESTAMP' => $timestamp,
            'NONCE' => $this->nonce,
            'BACKREF' => $this->backRef,
            'P_SIGN' => $pSign,
            'AD.CUST_BOR_ORDER_ID' => $adCustBorOrderId,
            'ADDENDUM' => 'AD,TD'
        ];

        return $data;
    }

    public function makePayment()
    {
        $data = $this->getData(1);

        $client = new Client([
            'base_uri' => $this->gatewayURL
        ]);

        $response = $client->request('POST', '/cgi-bin/cgi_link', [
            'form_params' => $data
        ]);

        return json_decode($response->getBody());
    }

    /**
     * Read a key / certificate file and return its contents.
     *
     * @param $key
     * @return string
     */
    public function readKey($key)
    {
        $read = Storage::disk('certificates')->get($key);

        return $read;
    }

    /**
     * Read the private key contents and return it.
     *
     * @return string
     */
    public function getPrivateKey()
    {
        return $this->readKey($this->privateKey);
    }

    /**
     * Sign the message with the private key of the merchant.
     *
     * @param $message
     * @return mixed
     */
    public function signMessage($data)
    {
        $signature = null;

        $pkeyid = openssl_get_privatekey($this->getPrivateKey(), $this->privateKeyPassword);
        openssl_sign($data, $signature, $pkeyid, OPENSSL_ALGO_SHA256);
        openssl_free_key($pkeyid);

        return strtoupper(bin2hex($signature));
    }

    public function getSignData($trType, $timestamp)
    {
        if ($trType == 1) {
            $data = strlen($this->terminalID).$this->terminalID;
            $data .= strlen($trType).$trType;
            $data .= strlen($this->amount).$this->amount;
            $data .= strlen($this->currency).$this->currency;
            $data .= strlen($this->order).$this->order;
            $data .= strlen($this->merchantID).$this->merchantID;
            $data .= strlen($timestamp).$timestamp;
            $data .= strlen($this->nonce).$this->nonce;
        }

        return $data;
    }
}
