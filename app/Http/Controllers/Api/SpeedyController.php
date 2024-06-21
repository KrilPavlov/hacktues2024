<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Couriers\SpeedyOfficeResource;
use App\Http\Resources\Couriers\SpeedySiteResource;
use App\Http\Resources\Couriers\SpeedyStreetResource;
use App\Http\Resources\SpeedyOffice;
use App\Libraries\SpeedyRest;
use App\Services\SpeedyCalculationService;
use DateTime;
use Illuminate\Http\Request;

class SpeedyController extends Controller
{
    /**
     * @var SpeedyRest
     */
    private $speedy;
    /** 
     * @var SpeedyCalculationService
     */
    private $speedyCalculationService;

    public function __construct(SpeedyCalculationService $speedyCalculationService)
    {
        $this->speedy = new SpeedyRest;
        $this->speedyCalculationService = $speedyCalculationService;
    }

    public function cities(Request $request)
    {
        return SpeedySiteResource::collection($this->speedy->cities($request->q, $request->region));
    }

    // public function streets(Request $request) {
    //     return $this->speedy->streets($request->siteId, $request->name);
    // }
    public function streets(Request $request)
    {
        return SpeedyStreetResource::collection($this->speedy->streets($request->name, $request->siteId));
    }

    public function offices(Request $request)
    {
        $city_id = null;
        if (isset($request->city_id)) {
            $city_id = intval($request->city_id);
        }
        $offices = collect($this->speedy->getOffices($request->q, $request->city ?? null, $city_id));

        $offices = $offices->filter(function ($office) {
            return $office['type'] === "OFFICE";
        });

        return SpeedyOfficeResource::collection($offices);
    }

    public function calculateDelivery(Request $request)
    {
        try {
            $calculations = $this->speedy->calculateDelivery($request->delivery_method, $request->office, $request->site_id, $request->post_code, $request->amount, $request->weight, $request->declared_value ?? null, $request->packages_count, $request->free_delivery);
            if (array_key_exists('error', $calculations)) {
                return response()->json(['success' => false, 'message' => $calculations['error']['message'], 'calculations' => $calculations]);
            }

            if (array_key_exists('error', $calculations['calculations'][0])) {
                return response()->json(['success' => false, 'message' => $calculations['calculations'][0]['error']['message'], 'calculations' => $calculations]);
            }

            // calculate based on scheme
            $additionalPrice = $this->speedyCalculationService->calculateAdditionalDeliveryPrice($request->weight);
            $finalPrice = $calculations['calculations'][0]['price']['total'] + $additionalPrice;
            return response()->json(['success' => true, 'price' => priceFormat($finalPrice), 'calculations' => $calculations]);
        } catch (\Exception $exception) {
            return response()->json(['success' => false, 'message' => $exception->getMessage()]);
        }
    }

    public function tracking($tracking_number)
    {
        // $tracking = $this->speedy->getTracking($tracking_number)['parcels'][0]['operations'];
        // // dd($tracking);
        // $tracking = collect($tracking)->map(function ($track) {
        //     $time = new DateTime($track['dateTime']);
        //     $time = $time->format('d.m.Y H:i');
        //     return [
        //         'time' => $time,
        //         'location' => $track['place'] ?? null,
        //         'description' => $track['comment'] ?? $track['description']
        //     ];
        // });
    }
}
