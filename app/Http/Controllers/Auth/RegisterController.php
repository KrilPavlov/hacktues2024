<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use App\Models\User;
use App\Notifications\NewRegistrationNotification;
use App\Notifications\WelcomeNotification;
use App\Traits\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    use Settings;

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mail' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:250',
                Rule::unique('users', 'email')->where(function ($query) {
                    return $query->whereNull('deleted_at');
                })
            ],
            'password' => 'required|string|max:250',
            'name' => 'required|string|max:250',
            'phone' => 'required|string|max:20'
        ]);

        if ($validator->fails()) {
            return 'error 1';
        }

        $pass = md5($request->mail . md5($request->password));

        //        list($name, $surname) = explode(" ", $request->name, 2);
        $names = explode(' ', $request->name, 2);

        $user = new User;
        $user->email = $request->mail;
        $user->password = $pass;
        $user->name = $names[0];
        if (array_key_exists(1, $names)) {
            $user->surname = $names[1];
        }
        $user->phone = $request->phone;
        $user->date = time();
        $user->save();

        // Register for newsletter
        if ($request->newsletter == 'add') {
            $newsletter = Newsletter::where('email', $request->mail)->first();
            if ($newsletter) {
                if ($newsletter->status != 1) {
                    $newsletter->active = 1;
                    $newsletter->save();
                }
            } else {
                $newsletter = new Newsletter;
                $newsletter->email = $request->mail;
                $newsletter->save();
            }
        }

        Auth::login($user);

        // Mail to maxauto
        try {
            Notification::route('mail', $this->getSettings('email')['send']['mail'])->notify(new NewRegistrationNotification($user));
        } catch (\Throwable $e) {
            Log::error('Failed to send registration notification email to admin', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'error' => $e->getMessage(),
            ]);
        }

        // Mail to user
        try {
            $user->notify(new WelcomeNotification($request->password));
        } catch (\Throwable $e) {
            Log::error('Failed to send welcome email to user', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'error' => $e->getMessage(),
            ]);
        }

        return 'success';
    }
}
