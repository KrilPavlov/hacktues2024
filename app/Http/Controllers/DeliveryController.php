<?php

namespace App\Http\Controllers;

use App\Http\Resources\SpeedyOffice;
use App\Libraries\SpeedyRest;
use App\Models\Delivery;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DeliveryController extends Controller
{
    public function getDeliveries()
    {
        return response()->json(Delivery::all());
    }

    public function getSpeedyOffices(Request $request)
    {
        $speedyRest = new SpeedyRest();

        // getOffices requires: $search, $city, $city_id
        // Using empty values for city and city_id when only search term is provided
        $offices = collect($speedyRest->getOffices($request->term ?? '', '', ''));

        $offices = $offices->filter(function ($office) {
            return $office['type'] === "OFFICE";
        });

        return SpeedyOffice::collection($offices);
//        return response()->json($offices);
    }

    public function getEkontOffices(Request $request)
    {
        $username = config('ekont.user');
        $password = config('ekont.pass');
        $url = config('ekont.base_url');

        $xmlRequest = new \SimpleXMLElement('<?xml version="1.0" encoding="utf-8"?><request/>');

        $client = $xmlRequest->addChild('client');
        $client->addChild('username', $username);
        $client->addChild('password', $password);

        $xmlRequest->addChild('request_type', 'offices');

        $maxRetries = 3;
        $attempt = 0;
        $response = null;
        
        while ($attempt < $maxRetries) {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HEADER, 0);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, array('xml' => $xmlRequest->asXML()));
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);

            $result = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            
            curl_close($ch);
            
            if ($result === false || !empty($error)) {
                $attempt++;
                Log::warning('Econt API cURL Error', [
                    'endpoint' => 'getEkontOffices',
                    'error' => $error,
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
                
                if ($attempt < $maxRetries) {
                    $delay = pow(2, $attempt) * 1000000;
                    usleep($delay);
                    continue;
                }
                
                throw new \Exception('Econt API временно недостъпен след ' . $maxRetries . ' опита.');
            }
            
            if ($httpCode >= 500 && $httpCode < 600) {
                $attempt++;
                Log::warning('Econt API Server Error', [
                    'endpoint' => 'getEkontOffices',
                    'status_code' => $httpCode,
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
                
                if ($attempt < $maxRetries) {
                    $delay = pow(2, $attempt) * 1000000;
                    usleep($delay);
                    continue;
                }
                
                throw new \Exception('Econt API временно недостъпен (HTTP ' . $httpCode . ').');
            }
            
            $response = simplexml_load_string($result);
            if ($response === false) {
                $attempt++;
                Log::error('Econt API XML Parse Error', [
                    'endpoint' => 'getEkontOffices',
                    'attempt' => $attempt,
                    'max_retries' => $maxRetries
                ]);
                
                if ($attempt < $maxRetries) {
                    $delay = pow(2, $attempt) * 1000000;
                    usleep($delay);
                    continue;
                }
                
                throw new \Exception('Econt API върна невалиден XML отговор.');
            }
            
            break;
        }
        
        if ($response === null) {
            throw new \Exception('Econt API временно недостъпен след ' . $maxRetries . ' опита.');
        }

        $search = $request->input('q');

        $allResults = [];

        foreach($response->offices->e as $info) {
            $get = $this->xml2array($info);

            if($get['country_code'] == 'BGR'){
                $text = mb_strtolower($get['post_code'] . ' ' . $get['name'] . ', ' . $get['hub_name'] . ((is_array($get['address'])) ? '' : ', ' . $get['address']),'UTF-8');
                $text_en = mb_strtolower($get['post_code'] . ' ' . $get['name_en'] . ', ' . $get['hub_name_en'] . ((is_array($get['address_en'])) ? '' : ', ' . $get['address_en']),'UTF-8');

                if($search && (strpos($text, mb_strtolower($search,'UTF-8')) !== false || strpos($text_en, mb_strtolower($search,'UTF-8')) !== false)){

                    $allResults[] = array(
                        "id" => $get['office_code'], // id
                        "zip" => $get['post_code'],
                        "type" => '',
                        "name" => $this->buildEcontOfficeName($get),
                        "municipality" => $get['hub_name'],
                        "region" => $get['city_name'],
                        "address" => $get['address']
                    );
                }
            }
        }

        return response()->json(['data' => $allResults]);
    }

    private function xml2array($xmlObject, $out = array())
    {
        foreach((array) $xmlObject as $index => $node) $out[$index] = (is_object($node)) ? $this->xml2array($node) : $node;

        return $out;
    }

    private function buildEcontOfficeName($office)
    {
        $name = '';

        if (array_key_exists('post_code', $office) && $office['post_code']) {
            $name .= $office['post_code'] . ', ';
        }

        $name .= $office['name'];

        if (array_key_exists('address', $office) && $office['address']) {
            $name .= $office['address'];
        }

        if (array_key_exists('municipality', $office) && $office['municipality']) {
            $name .= ' ' . $office['municipality'];
        }

        if (array_key_exists('region', $office) && $office['region']) {
            $name .= ' ' . $office['region'];
        }

        return $name;
    }

    public function calculateDelivery(Request $request)
    {
        try {
            $econt = new \App\Libraries\Econt();
            
            if ($request->delivery_method == 'office') {
                $offices = $econt->getOffices();
                $offices = Arr::where($offices, function($value, $key) use ($request) {
                    return $value['id'] == $request->office;
                });

                $office = $offices[array_keys($offices)[0]];
                $city = $office['address']['city']['name'];
                $postCode = $office['address']['city']['postCode'];
                $street = $office['address']['street'];
                $num = $office['address']['num'];
            } else {
                $city = $request->city;
                $postCode = $request->post_code;
                $street = $request->street;
                $num = $request->building;
            }

            $label = $econt->claculateDelivery($city, $postCode, $street, $num, null, null, $request->weight, 0, env('ECONT_SENDER_OFFICE_CODE', '6406'));

            if (count($label['label']['services'])) {
                return response()->json(['success' => true, 'price' => priceFormat($label['label']['services'][0]['price'])]);
            }

            return response()->json(['success' => false, 'message' => 'Невалиден label', 'label_info' => $label]);
        } catch (\Exception $exception) {
            return response()->json(['success' => false, 'message' => $exception->getMessage()]);
        }

    }
}
