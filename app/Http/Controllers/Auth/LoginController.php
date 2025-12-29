<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return view('auth.profile');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $pass = md5($request->mail . md5($request->pass));

        $user = User::where([
            ['email', $request->mail],
            ['password', $pass],
            ['wholesale', 0]
        ])->first();

        if ($user) {
            Auth::login($user);
            if ($user->isB2b()) {
                Cart::destroy();
            }

            $user->last_login = now();
            $user->save();

            // Authentication passed...
            /*if($user->is_admin == 1){
                return redirect()->route('admin.home');
            }*/
            if ($request->ajax()) {
                return 'success';
            }
            if (
                (Auth::user()->hasRole('admin') || Auth::user()->admin) ||
                Auth::user()->hasPermission('shop') ||
                Auth::user()->hasPermission('marketing') ||
                Auth::user()->hasPermission('content') ||
                Auth::user()->hasPermission('user')
            ) {
                return redirect()->intended('/admin/products');
            }
            return redirect()->intended('profile');
        }

        if ($request->ajax()) {
            return 'error 2';
        }

        return redirect()->back()->withErrors(['email' => 'Грешен имейл или парола']);
    }

    /**
     * Handle an authentication attempt.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        // Clear B2B login cookie and session if exists
        if (Session::has('b2b-login') || Cookie::has('b2b-login')) {
            Session::forget('b2b-login');
            Cookie::queue(Cookie::forget('b2b-login'));
        }

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
