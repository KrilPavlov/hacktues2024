<?php

namespace App\Http\Controllers\B2B;

use App\Http\Controllers\Controller;
use App\Libraries\Recaptcha;
use App\Models\RegisterRequest;
use App\Http\Requests\B2B\RegisterRequest as B2bRegisterRequest;
use App\Notifications\B2B\RegisterNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class RegisterController extends Controller
{
    public function register(B2bRegisterRequest $request)
    {
        $recaptcha = new Recaptcha;
        $response = $recaptcha->verify($request->recaptcha);

        if (!$response->success) {
            Log::debug('Recaptcha error');
            Log::debug($response);
            return redirect()->back()->with('error', 'Възникна грешка при валидацията. Моля, опитайте отново.');
        }

        $regRequest = new RegisterRequest;
        $regRequest->name = $request->first_name;
        $regRequest->surname = $request->last_name;
        $regRequest->phone = $request->phone;
        $regRequest->mail = $request->mail;
        $regRequest->company = $request->company;
        $regRequest->vat = $request->vat;
        $regRequest->date = time();
        $regRequest->city = $request->city;
        $regRequest->save();

        // send mail to admin
        Notification::route('mail', [
            config('b2b.email_2') => config('b2b.name'),
        ])->notify(new RegisterNotification($regRequest));

        return redirect()->route('home')->with('success', 'Успешно изпращане на заявка за регистрация');
    }
}
