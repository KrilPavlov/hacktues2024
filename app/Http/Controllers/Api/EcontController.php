<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Couriers\EcontCityResource;
use App\Http\Resources\Couriers\EcontOfficeResource;
use App\Http\Resources\Couriers\EcontStreetResource;
use App\Libraries\Econt;
use App\Models\EcontStreet;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

class EcontController extends Controller
{
    /**
     * @var Econt
     */
    private $econt, $sender_office;

    public function __construct()
    {
        $this->econt = new Econt;
        $this->sender_office = env('ECONT_SENDER_OFFICE_CODE', '1056');
    }

    public function cities(Request $request)
    {
        $cities = $this->econt->getCities();
        if ($request->has('q') && $request->q) {
            $cities = Arr::where($cities, function ($value, $key) use ($request) {
                return Str::contains(Str::lower($value['name']), Str::lower($request->q)) || Str::contains(Str::lower($value['nameEn']), Str::lower($request->q));
            });
        }

        return EcontCityResource::collection($cities);
    }
    public function streets(Request $request)
    {
        $streets = $this->econt->getStreets($request->siteId);
        if ($request->has('name') && $request->name) {
            $streets = Arr::where($streets, function ($value, $key) use ($request) {
                return Str::contains(Str::lower($value['name']), Str::lower($request->name)) || Str::contains(Str::lower($value['nameEn']), Str::lower($request->name));
            });
        }
        return EcontStreetResource::collection($streets);

    }

    public function offices(Request $request)
    {
        $offices = $this->econt->getOffices($request->city_id);
        if ($request->has('q') && $request->q) {
            $offices = Arr::where($offices, function ($value, $key) use ($request) {
                return Str::contains(Str::lower($value['name']), Str::lower($request->q)) || Str::contains(Str::lower($value['nameEn']), Str::lower($request->q)) || Str::contains(Str::lower($value['address']['fullAddress']), Str::lower($request->q));
            });
        }
        return EcontOfficeResource::collection($offices);
    }

    public function calculateDelivery(Request $request)
    {
        $weight = $request->has('weight') ? (float) $request->weight : 1;
        if ($weight <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Не е посочено тегло на пратката. Моля, уверете се, че количката съдържа продукти с зададено тегло за доставка.',
            ]);
        }

        try {
            if ($request->delivery_method == 'office') {
                $offices = $this->econt->getOffices($request->city_id);
                $offices = Arr::where($offices, function ($value, $key) use ($request) {
                    return $value['id'] == $request->office;
                });
                $office = $offices[array_keys($offices)[0]];
                do {
                    $label = $this->econt->claculateDeliveryOffice($office['code'], $weight, $request->amount, $this->sender_office, $request->free_delivery);
                } while (!$label);
            } else {
                $city_name = explode(' - ', $request->city);
                $city = $city_name[0];
                $postCode = $request->post_code;
                $street = $request->street;
                $num = $request->building;
                $quarter = $request->quarter;
                $other = $request->other;

                do {
                    $label = $this->econt->claculateDelivery($city, $postCode, $street, $num, $quarter, $other, $weight, $request->amount, $this->sender_office, $request->free_delivery);
                } while (!$label);
            }

            if (!array_key_exists('label', $label)) {
                // return error
                $errorMsg = '';
                while (!empty($label)) {
                    if (array_key_exists('message', $label)) {
                        $errorMsg .= $label['message'];
                    }
                    if (!empty($label['innerErrors'])) {
                        $label = $label['innerErrors'][0];
                    } else {
                        $label = [];
                    }
                }

                return response()->json(['success' => false, 'message' => trim($errorMsg)]);
            }

            if (count($label['label'])) {
                $price = $label['label']['totalPrice'] ?? 0;
                if ($label['label']['discountAmount']) {
                    $price += abs($label['label']['discountAmount']);
                }
                return response()->json(['success' => true, 'price' => priceFormat($price)]);
            }

            return response()->json(['success' => false, 'message' => 'Невалиден label', 'label_info' => $label]);
        } catch (\Exception $exception) {
            return response()->json(['success' => false, 'message' => $exception->getMessage()]);
        }
    }
}
