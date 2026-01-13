<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;

class B2bAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * This middleware should be used AFTER auth middleware.
     * It ensures that B2B users have the b2b-login session flag set,
     * and redirects non-B2B users away from B2B routes.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // This middleware assumes user is already authenticated (should be used after auth middleware)
        if (!Auth::check()) {
            // If not authenticated but has b2b-login session, redirect to B2B login
            if (Session::has('b2b-login')) {
                Session::forget('b2b-login');
            }
            return redirect()->route('b2b.login');
        }

        // Check if user is B2B
        $user = Auth::user();
        if ($user && $user->isB2b()) {
            // Ensure b2b-login session flag and cookie are set
            Session::put('b2b-login', true);
            // Set cookie if not already set (for remember me scenarios)
            if (!Cookie::has('b2b-login')) {
                Cookie::queue('b2b-login', '1', 43200);
            }
            return $next($request);
        }

        // If user is not B2B but has b2b-login session, clear it and redirect
        if (Session::has('b2b-login')) {
            Session::forget('b2b-login');
        }

        // Redirect non-B2B users away from B2B routes
        // On B2B domain, logout and redirect to B2B login with error
        if ($request->getHost() === config('b2b.domain')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('b2b.login')
                ->withErrors(['email' => 'Този акаунт няма B2B достъп.']);
        }

        return redirect()->route('home');
    }
}

