<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $emails = Setting::where('name', 'email')->first();
        $emails = unserialize($emails->value);

        $phones = Setting::where('name', 'phone')->first();
        $phones = unserialize($phones->value);

        if(!empty($phones['call'])) $phone = $phones['call'];
        elseif(!empty($phones['gsm'])) $phone = $phones['gsm'];
        elseif(!empty($phones['stationary'])) $phone = $phones['stationary'];
        elseif(!empty($phones['fax'])) $phone = $phones['fax'];

        if(!empty($emails['send']['mail'])) $email = $emails['send']['mail'];
        elseif(!empty($emails['sales']['mail'])) $email = $emails['sales']['mail'];
        elseif(!empty($emails['support']['mail'])) $email = $emails['support']['mail'];
        elseif(!empty($emails['deliveries']['mail'])) $email = $emails['deliveries']['mail'];

        return view('contacts.contacts', compact("email", "phones", "phone", "emails"));
    }
}
