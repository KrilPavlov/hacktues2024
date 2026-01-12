<?php


namespace App\Libraries;


use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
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
//        $this->privateKey = config('borica.private_key_file');
        $this->privateKey = '-----BEGIN RSA PRIVATE KEY-----
MIIEpAIBAAKCAQEAqcyh8iiOSMY/bCqmw0Y3OntGdM4j0yKI0FzsWBTKbRCIBKi/
6R874SQQynrafmM2z6V6/UJWfGpaF6I99Ge4tHmwZZTi/+zgisWJDBiT1JyE/8sV
s5G/YHU6WMWD9pc/TZf905KBEKHLnJePF743ZAMYAPRMS9fm5iQyH9ViEfRvndVW
Z5XZ+C2ejU1PVXOzuKw8NSMPgCtznAFoMyZ6RbvVi47NECqoB8WIhqIlOe08O6kz
uj6EnFoKbjCaMJ+h12jgAAT0OnVMYmH8+LW9T9FjUuC4hokUQ3ix8VOnPNGP5qAr
SrXAq6B7KL8g+fHqKL0irP8V/bn3CzAQ97Ix0QIDAQABAoIBABbHdRJfjncE4Y1J
S4X27YHS9+jDntq8T05kqPBIGb/378dwPA6yOf5CMF55jMZX2QqSUKWZOLEIM33o
LheTspvDl36JMsrSpGz5gyE0SuDC/rSyMf8dFmeCUomGNeXm9H8cXNj9VoM8sWwY
iQHOau/n2liGbZXfKQLG6FKM9dMil8WuIc0RsdnyggPUmGwe0jnYFbqWf9nbpm4x
bd/XrWNZ6qniBjeLQmBsfMrziw99GfYOWFJC2nACKq3aKi9CDdc3zaxQX8MtKltk
sHl9Iv+Ce/K17LcaB+9pcYjUcVt9D2tnL9R4NWSdbg7Z2L6FblrJFSIIgeR0gHNQ
UE8g4AECgYEA0d3Tt6pKTz0CofH+2HlphS825Iagl6kMGKzrWolL+ts1Kfz/hWUp
w/YHCY4MvspX53sl3ikHUyiQFpQU4bZZNiyBcZXIaFuLmvQOIDH8Z0UQ761h0u+K
TdCaTnIqYNwROKG6AzsGH7z2/1pvqH0t24v2nGqIZ1ldVmjfPPD9WUECgYEAzyAJ
yb1tHdexRvZtFqKGno+uMSs96byyzBawm0Deic9orcaPvjAznZ1OxCuWY8kG9o19
jtpEGdeV7cuGZ9bchI4Wk1UYjhjFbSnfDB2uBj3WtpTnCYyMqcFUOm7qFbIX119D
AUl0LMnGhe450bE68mukSOfrRTWHlA+KuXzFpJECgYEAsBhxQUibh7eK0PZsv5nI
x99hMQoiEH/hTYczCMnxvjFXf77xbS4AiJSVPRg7a4//iJWVpb9JjSaZGMjyaJ6I
ZuObTgK/oYlHMCMfAzbOMp0KZAJY9hTXOQoToEU9d/7QWHOj0HgjYFg/7O4miPtY
kkL0EDV39ThQEGR5BPq1qsECgYEAn5k9UZE/+kXQmTCbQFy9xIJMJCEA1RGM6Ev3
i7oBgEksjPK6oj88FpA3OFupx3wIfITsId43qX4ATjqMd4kNZKqj5KUmhZ+6yPIB
p7Fa/f46a3fzSt1dKhUJVPlQMKWJT3BdDinOdhCIg3zcWqLpHBErhu4F0M99h+4t
492r4bECgYBx7NSnudm15ZCE3tJoBUFT/WO1eobsjCgHcz36ZJZM0EfNS1tHiCNV
T6zWYbAB6Q2g9nGIPoCMFRCdUZXQe764TU/dVKxPpZ/l0ZbLSnOb2pdH4Gf/mHgh
Fn6imDKzCWpqAspOj4VPBuB0f36wZWDGB8zO1UZlcTIdxxlsPv5RgQ==
-----END RSA PRIVATE KEY-----';
//        $this->privateKeyPassword = config('borica.private_key_password');
        $this->privateKeyPassword = '';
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

        $maxRetries = 3;
        $attempt = 0;
        
        while ($attempt < $maxRetries) {
            try {
                $response = $client->request('POST', '/cgi-bin/cgi_link', [
                    'form_params' => $data
                ]);

                return json_decode($response->getBody());
                
            } catch (ServerException $e) {
                $attempt++;
                $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 0;
                
                Log::warning('Borica API Server Error', [
                    'endpoint' => 'makePayment',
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
                
                Log::error('Borica API Request Error', [
                    'endpoint' => 'makePayment',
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
            } catch (\Exception $e) {
                Log::error('Borica API Unexpected Error', [
                    'endpoint' => 'makePayment',
                    'message' => $e->getMessage()
                ]);
                throw $e;
            }
        }
        
        throw new \Exception('Borica API временно недостъпен след ' . $maxRetries . ' опита.');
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
//        return $this->readKey($this->privateKey);
        return $this->privateKey;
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
