<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Info;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function partners()
    {
        return view('about.partners ');
    }

    public function delivery()
    {
        $delivery = Info::find(17);
        $deliveries = Delivery::orderBy('courier')->orderBy('type')->orderBy('sort')->get();

        return view('infoPages.delivery', compact("delivery", "deliveries"));
    }
}
