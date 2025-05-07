<?php

namespace App\Http\Controllers\B2B;

use App\Http\Controllers\Controller;
use App\Models\RegisterRequest;
use App\Http\Requests\B2B\RegisterRequest as B2bRegisterRequest;
use App\Notifications\B2B\RegisterNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class RegisterController extends Controller
{
    public function register(B2bRegisterRequest $request)
    {
        $regRequest = new RegisterRequest;
        $regRequest->name = $request->first_name;
        $regRequest->surname = $request->last_name;
        $regRequest->phone = $request->phone;
        $regRequest->mail = $request->mail;
        $regRequest->company = $request->company;
        $regRequest->vat = $request->vat;
        $regRequest->date = time();
        $regRequest->save();

        // send mail to admin
        Notification::route('mail', [
            config('b2b.email_2') => config('b2b.name'),
        ])->notify(new RegisterNotification($regRequest));

        return redirect()->route('home')->with('success', 'Успешно изпращане на заявка за регистрация');
    }
}
