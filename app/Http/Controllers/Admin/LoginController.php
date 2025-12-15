<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest');
    }

    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function store(Request $request)
    {
        $pass = md5($request->mail . md5($request->pass));

        $user = User::where([
            ['email', $request->mail],
            ['password', $pass],
        ])->first();

        if (!$user) {
            abort(403); // или return false / redirect
        }
        if (
            ($user->hasRole('admin') || $user->admin) ||
            $user->hasPermission('shop') ||
            $user->hasPermission('marketing') ||
            $user->hasPermission('content') ||
            $user->hasPermission('user')
        ) {
            Auth::login($user);
            $user->last_login = now();
            $user->save();

            return redirect()->intended('/admin/products');
        }
        return redirect()->back()->withErrors(['email' => 'Грешен имейл или парола']);
    }
}
