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
            // Check domain first - if on B2B domain, redirect to B2B login
            if ($request->getHost() === config('b2b.domain')) {
                return route('b2b.login');
            }

            // Check if there was a B2B session or cookie (for main domain)
            // Redirect to B2B domain login page using full URL
            if (Session::has('b2b-login') || Cookie::has('b2b-login')) {
                Session::forget('b2b-login');
                // Redirect to B2B domain login
                if ($b2bUrl = config('b2b.url')) {
                    return $b2bUrl . '/login';
                }
            }

            return route('login');
        }
    }
}
