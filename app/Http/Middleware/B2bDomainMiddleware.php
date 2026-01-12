<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class B2bDomainMiddleware
{
    /**
     * Handle an incoming request.
     *
     * This middleware enforces B2B-only access on the B2B domain.
     * - Unauthenticated users are redirected to B2B login
     * - Non-B2B users are logged out and shown an error
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Only apply on B2B domain
        if (!$this->isB2bDomain($request)) {
            return $next($request);
        }

        // Allow access to guest routes (login, register, password reset)
        if ($this->isGuestRoute($request)) {
            return $next($request);
        }

        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('b2b.login');
        }

        // Check if user is a B2B user
        $user = Auth::user();
        if (!$user->isB2b()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('b2b.login')
                ->withErrors(['email' => 'Този акаунт няма B2B достъп.']);
        }

        return $next($request);
    }

    /**
     * Check if the request is coming from the B2B domain.
     */
    protected function isB2bDomain(Request $request): bool
    {
        $b2bDomain = config('b2b.domain');
        return $request->getHost() === $b2bDomain;
    }

    /**
     * Check if the current route is a guest route (login, register, password reset).
     */
    protected function isGuestRoute(Request $request): bool
    {
        $guestRoutes = [
            'b2b.login',
            'b2b.login.post',
            'b2b.register',
            'b2b.register.post',
            'b2b.password',
            'b2b.password.send-reset',
            'b2b.password.reset',
        ];

        $currentRoute = $request->route()?->getName();

        return in_array($currentRoute, $guestRoutes);
    }
}
