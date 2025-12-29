<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            // Check if there was a B2B session or cookie
            if (Session::has('b2b-login') || Cookie::has('b2b-login')) {
                Session::forget('b2b-login');
                // Don't delete cookie here, let it expire naturally or be cleared on logout
                return route('b2b.login');
            }
            
            return route('login');
        }
    }
}
