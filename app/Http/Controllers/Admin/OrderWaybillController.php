<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Libraries\Econt;
use App\Libraries\Speedy;
use App\Notifications\SentOrderNotification;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;



class OrderWaybillController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }


    public function store(Request $request, Order $order)
    {
        if ($order->courier == 'speedy') {
            $shipmentResponse = $this->generateSpeedyWaybill($request, $order);

            if (array_key_exists('error', $shipmentResponse)) {
                return redirect()->back()->with('error', 'Message: '.$shipmentResponse['error']['message'] . ' Context: ' . $shipmentResponse['error']['context']);
            }

            $parcelId = $shipmentResponse['parcels'][0]['id'];

            $order->waybill = $parcelId;
            $order->waybill_info = $shipmentResponse;
            $order->save();
        } else if ($order->courier == 'econt') {
            $labelResponse = $this->generateEcontWaybill($request, $order);

            if (array_key_exists('label', $labelResponse)) {
                $order->waybill = $labelResponse['label']['shipmentNumber'];
                $order->waybill_info = $labelResponse;
                $order->save();
            } else {
                // return error
                $errorMsg = '';
                while (!empty($labelResponse)) {
                    if (array_key_exists('message', $labelResponse)) {
                        $errorMsg .= $labelResponse['message'];
                    }
                    if (!empty($labelResponse['innerErrors'])) {
                        $labelResponse = $labelResponse['innerErrors'][0];
                    } else {
                        $labelResponse = [];
                    }
                }

                return redirect()->back()->with('error', 'Възникнаха грешки при издаване на товарителница с Еконт - '.$errorMsg);
            }
        }

        return redirect()->back()->with('success', 'Товарителницата беше създадена успешно');
    }

    public function show(Order $order)
    {
        if ($order->courier == 'speedy') {
            $speedy = new Speedy;
            $pdf = $speedy->printRequest($order->waybill);
            $name = $order->waybill.'.pdf';
            Storage::disk('void')->put('waybills/'.$name, $pdf);

            return response()->file(storage_path('app/void/waybills/'.$name));
        } else if ($order->courier == 'econt') {
            return redirect($order->waybill_info['label']['pdfURL']);
        }

        return null;
    }

    public function sendMail(Request $request, Order $order)
    {
        //$order->notify(new SentOrderNotification($request->mail));

        return redirect()->back()->with('success', 'Имейлът е изпратен');
    }

}
