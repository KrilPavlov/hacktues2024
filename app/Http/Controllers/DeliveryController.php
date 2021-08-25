<?php

namespace App\Http\Controllers;

use App\Libraries\SpeedyRest;
use App\Models\Delivery;
use Illuminate\Http\Request;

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
    }
}
