<?php

namespace App\Libraries\TBI;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\Exception\RequestException;
use App\Libraries\TBI\Cryptor;
use App\Models\Item;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Jenssegers\Agent\Agent;
use Illuminate\Support\Facades\URL;


class TBI
{

    public $mod_version = '2.2.3';
    public $is4m;
    /**
     * @var bool
     */
    public $is4m_pv;
    /**
     * @var bool
     */
    public $is6m;
    /**
     * @var bool
     */
    public $is6m_pv;
    /**
     * @var bool
     */
    public $is9m;
    /**
     * @var bool
     */
    public $is9m_pv;
    public $is5m;
    public $is5m_pv;

    protected $basic_url = "https://beta.tbibank.support/api/";
    protected $reseller_code = '';
    protected $reseller_key = '';
    protected $encryption_key = '';

    public $amount;
    public $downpayment;
    public $category_id;
    protected $client;
    protected $cryptor;
    protected $item;

    public function __construct(Item $item = null, $downpayment = 0, $category_id = "")
    {
        if ($item) {
            $this->amount = $item->getFinalPrice();
            $this->downpayment = $downpayment;
            if($item->getFirstCategory()){
                $this->category_id = $item->getFirstCategory()->id;
            }
            $this->item = $item;
        }

        $this->cryptor = new Cryptor();
        $this->reseller_code = config('tbi.reseller_code');
        $this->reseller_key = config('tbi.reseller_key');
        $this->encryption_key = config('tbi.encryption_key');

        $this->client = new Client();
    }

    public function getSchemes()
    {
        try {
            $data = [
                'reseller_code' => $this->reseller_code,
                'reseller_key' => $this->reseller_key,
                'amount' => $this->amount,
            ];
            $request = json_encode($data);
            $ch = curl_init();
            curl_setopt_array($ch, array(
                CURLOPT_URL => "https://beta.tbibank.support/api/GetCalculations",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => $request,
                CURLOPT_HTTPHEADER => array(
                    "Content-Type: application/json",
                ),
            ));

            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            $server_output = curl_exec($ch);
            $error = curl_error($ch);
            curl_close($ch);
            return json_decode($server_output);

            if ($response->getStatusCode() >= 200) {
                return json_decode($response->getBody(), true);
            } else {
                throw new \Exception("Error in fetching data from server");
            }
        } catch (\Exception $e) {
            throw new \Exception("Could not get schemes. " . $e->getMessage());
        }
    }
    public function registerApplication($data)
    {
        $encryptedData = $this->cryptor->encryptString(json_encode($data), $this->encryption_key);

        $requestData = [
            'reseller_code' => $this->reseller_code,
            'reseller_key' => $this->reseller_key,
            'data' => $encryptedData,
            'currency' => 'EUR'
        ];

        $maxRetries = 3;
        $attempt = 0;
        
        while ($attempt < $maxRetries) {
            try {
                $response = $this->client->request('POST', $this->basic_url . "RegisterApplication", [
                    'json' => $requestData,
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ],
                ]);

                if ($response->getStatusCode() >= 200) {
                    return json_decode($response->getBody(), true);
                } else {
                    throw new \Exception("Error in fetching data from server");
                }
            } catch (ServerException $e) {
                $attempt++;
                $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 0;
                
                Log::warning('TBI API Server Error', [
                    'endpoint' => 'RegisterApplication',
                    'status_code' => $statusCode,
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
                
                if (($statusCode === 503 || $statusCode === 500) && $attempt < $maxRetries) {
                    $delay = pow(2, $attempt) * 1000000;
                    usleep($delay);
                    continue;
                }
                
                throw new \Exception("Could not register application. " . $e->getMessage());
            } catch (RequestException $e) {
                $attempt++;
                
                Log::error('TBI API Request Error', [
                    'endpoint' => 'RegisterApplication',
                    'message' => $e->getMessage(),
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
                
                if ($attempt < $maxRetries) {
                    $delay = pow(2, $attempt) * 1000000;
                    usleep($delay);
                    continue;
                }
                
                throw new \Exception("Could not register application. " . $e->getMessage());
            } catch (\Exception $e) {
                Log::error('TBI API Unexpected Error', [
                    'endpoint' => 'RegisterApplication',
                    'message' => $e->getMessage()
                ]);
                throw new \Exception("Could not register application. " . $e->getMessage());
            }
        }
        
        throw new \Exception("TBI API временно недостъпен след {$maxRetries} опита.");
    }    public function getApplicationStatus($orderId, $token)
    {
        $queryData = [
            'reseller_code' => $this->reseller_code,
            'reseller_key' => $this->reseller_key,
            'order_id' => $orderId,
            'token' => $token
        ];

        $response = $this->client->request('POST', "https://beta.tbibank.support/api/GetApplicationStatus", [
            'query' => $queryData
        ]);

        return json_decode($response->getBody(), true);
    }
    public function UpdateSchemes()
    {
        try {
            $schemes = json_encode($this->GetSchemes(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

            // Encrypt the data before storing
            $encrypted_schemes = $this->cryptor->encryptString($schemes, $this->encryption_key);

            Storage::disk('local')->put('tbischemes.json', $encrypted_schemes);
        } catch (\Exception $e) {
            throw new \Exception("Could not update schemes. " . $e->getMessage());
        }
    }
    public function ListSchemes()
    {
        try {
            $encrypted_schemes = Storage::disk('local')->get('tbischemes.json');

            // Decrypt the data before returning
            $schemes = $this->cryptor->decryptString($encrypted_schemes, $this->encryption_key);

            return response()->json(json_decode($schemes), 200, [], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        } catch (\Exception $e) {
            throw new \Exception("Could not list schemes. " . $e->getMessage());
        }
    }
    public function GetReadyTable($amount = "", $downpayment = 0, $category_id = "")
    {
        $loan_amount = $amount - $downpayment;
        $this->amount = $loan_amount;
        $this->downpayment = $downpayment;
        // $this->category_id = $category_id;

        $schemes = $this->getSchemes();
        $months = [];
        if (is_array($schemes)) {
            foreach ($schemes as $scheme) {
                $monthly_installment = number_format($scheme->installment_factor * $loan_amount, 2, ".", "");
                $total_due = number_format($monthly_installment * $scheme->period, 2, ".", "");
                $months[$scheme->period] = ['months' => $scheme->period, 'installmentAmount' => $monthly_installment, 'totalCreditAmount' => $this->amount, 'totalRepaymentAmount' => $total_due, 'APR' => $scheme->apr, 'glp' => $scheme->nir];
            }
        }

        return $months;
        // return view('schemes.table', compact('amount', 'downpayment', 'category_id', 'schemes', 'loan_amount'));
    }
    public function getTbiData($order, $period, $downPayment = 0)
    {
        $products = $this->getItemData($order->itemsRelation);
        if ($downPayment > 0) {
            // Post-EUR: downPayment is already in EUR
            $downPaymentEur = abs($downPayment);
            $products[] = ['name' => 'Самоучастие', 'qty' => 1, 'price' => -abs($downPaymentEur), 'category' => 0];
        }
        if(!$order->free_delivery && $order->delivery_price){
            // Post-EUR: delivery_price is already in EUR
            $deliveryPriceEur = $order->delivery_price;
            $products[] = ['name' => 'Доставка', 'qty' => 1, 'price' => $deliveryPriceEur, 'category' => 0];
        }

        $data = [
            'orderid' => strval($order->number),
            'firstname' => strval($order->orderUser->name),
            'lastname' => strval($order->orderUser->surname),
            'email' => strval($order->orderUser->email),
            'phone' => strval($order->orderUser->phone),
            'items' => $products,
            'period' => $period,
            'successRedirectURL' => URL::signedRoute('success',  $order->number),
            'failRedirectURL' => redirect()->back(),
            'currency' => 'EUR'
        ];

        return $data;
    }
    public function showTbi()
    {
        // TODO this is temp
        return true;
    }

    public function showTable()
    {
        return true;
    }
    public function showSpanTitle()
    {
        return false;
    }

    public function isZeroInterest()
    {
        return false;
    }

    public function getButtonPosition()
    {
        return 3;
    }
    public function getBtnColor()
    {
        return '#2b7953;';
    }
    public function getParams()
    {
        return [
            'tbi_btn_theme' => 'tbi',
            'tbi_custom_button_status' => 'No',
            'tbi_container_status' => 'No',
            'tbi_zastrahovka_select' => 'n'
        ];
    }

    public function getVnoska($amount = 0)
    {
        $scheme = $this->GetReadyTable($amount ?? $this->amount);
        return isset($scheme[48]) ? $scheme[48]['installmentAmount'] : (isset($scheme[12]) ? $scheme[12]['installmentAmount'] : 0);
    }
    public function getTheme()
    {
        return "style1.css";
    }
    public function getTpurcent()
    {
        return 12;
    }

    public function getProductQuantity()
    {
        return 1;
    }

    public function getPrice()
    {
        return $this->item->getFinalPrice();
    }

    public function getIs101()
    {
        return 0;
    }
    public function getIs81()
    {
        return 0;
    }
    public function getIs112()
    {
        return 0;
    }
    public function getIs13()
    {
        return 0;
    }
    public function getIsTaksaString()
    {
        return 0;
    }

    public function getItemId()
    {
        return $this->item->id;
    }
    public function getItemName()
    {
        return $this->item->name;
    }

    public function getCalculation($price)
    {
        return $this->GetReadyTable($price);
    }
    private function getItemData($items)
    {
        $result = [];
        foreach ($items as $item) {
            $result[] = $this->constructTbiOrderProduct($item);
        }
        return $result;
    }

    // This method is for OrderItem
    private function constructTbiOrderProduct($order_item)
    {
        // Post-EUR: price is already in EUR
        return [
            'name' => $order_item->itemRelation->name,
            'qty' => $order_item->quantity,
            'price' => $order_item->price,
            'category' => $order_item->itemRelation->getFirstCategory()->id,
            'imageLink' => $order_item->itemRelation->getImagePath(),
            'currency' => 'EUR'
        ];
    }

    //This method is for Item
    public function  constructTbiProduct(Item $item, $price, $quantity)
    {
        // Post-EUR: price is already in EUR
        return [
            'name' => $item->name,
            'qty' => $quantity,
            'price' => $price,
            'category' => $item->getFirstCategory()->id,
            'imageLink' => $item->getImagePath()
        ];
    }

    public function getApplicationData(Order $order)
    {
        $queryData = [
            'reseller_code' => $this->reseller_code,
            'reseller_key' => $this->reseller_key,
            'order_id' => $order->leasing_id,
            'token' =>  $order->leasing_token
        ];

        $maxRetries = 3;
        $attempt = 0;
        
        while ($attempt < $maxRetries) {
            try {
                $response = $this->client->request('POST', $this->basic_url . "GetApplicationData", [
                    'query' => $queryData,
                ]);

                if ($response->getStatusCode() >= 200) {
                    return json_decode($response->getBody(), true);
                } else {
                    throw new \Exception("Error in fetching data from server");
                }
            } catch (ServerException $e) {
                $attempt++;
                $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 0;
                
                Log::warning('TBI API Server Error', [
                    'endpoint' => 'GetApplicationData',
                    'status_code' => $statusCode,
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
                
                if (($statusCode === 503 || $statusCode === 500) && $attempt < $maxRetries) {
                    $delay = pow(2, $attempt) * 1000000;
                    usleep($delay);
                    continue;
                }
                
                throw new \Exception("Could not get application data. " . $e->getMessage());
            } catch (RequestException $e) {
                $attempt++;
                
                Log::error('TBI API Request Error', [
                    'endpoint' => 'GetApplicationData',
                    'message' => $e->getMessage(),
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
                
                if ($attempt < $maxRetries) {
                    $delay = pow(2, $attempt) * 1000000;
                    usleep($delay);
                    continue;
                }
                
                throw new \Exception("Could not get application data. " . $e->getMessage());
            } catch (\Exception $e) {
                Log::error('TBI API Unexpected Error', [
                    'endpoint' => 'GetApplicationData',
                    'message' => $e->getMessage()
                ]);
                throw new \Exception("Could not get application data. " . $e->getMessage());
            }
        }
        
        throw new \Exception("TBI API временно недостъпен след {$maxRetries} опита.");
    }

}
