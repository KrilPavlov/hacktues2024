<?php

namespace App\Http\Controllers;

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

        $offices = $speedyRest->getOffices($request->term);

        return response()->json($offices['offices']);
    }

    public function getEkontOffices(Request $request)
    {
        // TODO ?
        $user = 'iasp-dev';
        $pass = 'iasp-dev';


        $url = 'http://demo.econt.com/ee/services/';

        $response = Http::post($url, [
            'username' => $user,
            'password' => $pass
        ]);


        return response()->json([$response]);
    }
}
