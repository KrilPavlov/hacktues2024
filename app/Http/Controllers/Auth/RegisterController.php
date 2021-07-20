<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\NewRegistrationNotification;
use App\Notifications\WelcomeNotification;
use App\Traits\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class RegisterController extends Controller
{
    use Settings;

    public function register(Request $request)
    {
        dd($request->all());

        $pass = md5($request->mail . md5($request->password));

        $user = new User;
        $user->email = $request->mail;
        $user->password = $pass;
        $user->name = $request->name;
        $user->surname = $request->surname;
        $user->phone = $request->phone;
        $user->date = time();
        $user->save();

        Auth::login($user);

        // Mail to maxauto
        Notification::route('mail', $this->getSettings('email')['send']['mail'])->notify(new NewRegistrationNotification($user));
        // Mail to user
        $user->notify(new WelcomeNotification($request->password));
    }
}
