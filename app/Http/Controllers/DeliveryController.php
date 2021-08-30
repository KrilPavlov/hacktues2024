<?php

namespace App\Http\Controllers;

use App\Http\Resources\SpeedyOffice;
use App\Libraries\SpeedyRest;
use App\Models\Delivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DeliveryController extends Controller
{
    public function getDeliveries()
    {
        return response()->json(Delivery::all());
    }

    public function getSpeedyOffices(Request $request)
    {
        $speedyRest = new SpeedyRest();

        $offices = collect($speedyRest->getOffices($request->term));

        $offices = $offices->filter(function ($office) {
            return $office['type'] === "OFFICE";
        });

        return SpeedyOffice::collection($offices);
//        return response()->json($offices);
    }

    public function getEkontOffices(Request $request)
    {
        $username = config('ekont.user');;
        $password = config('ekont.pass');;
        $url = config('ekont.base_url');

        // add this to env
        //EKONT_USER='paolo eood'
        //EKONT_PASS=5656

        $xmlRequest = new \SimpleXMLElement('<?xml version="1.0" encoding="utf-8"?><request/>');

        $client = $xmlRequest->addChild('client');
        $client->addChild('username', $username);
        $client->addChild('password', $password);

        $xmlRequest->addChild('request_type', 'offices');

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_FRESH_CONNECT, TRUE);
        curl_setopt($ch, CURLOPT_POSTFIELDS, array('xml' => $xmlRequest->asXML()));

        $response = simplexml_load_string(curl_exec($ch));

        curl_close($ch);

        $search = $request->input('q');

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
}
