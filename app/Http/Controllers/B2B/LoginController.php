<?php

namespace App\Http\Controllers\B2B;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $pass = md5($request->mail . md5($request->pass));

        $user = User::where([
            ['email', $request->mail],
            ['password', $pass],
            ['wholesale', 1]
        ])->first();

        dd($user);

        if ($user) {
            Auth::login($user);

            $user->last_login = now();
            $user->save();

            if ($request->ajax()) {
                return 'success';
            }
            return redirect()->intended('za-turgovci');
        }

        if ($request->ajax()) {
            return 'error 2';
        }

        return redirect()->back()->withErrors(['email' => 'Грешен имейл или парола']);
    }
}
