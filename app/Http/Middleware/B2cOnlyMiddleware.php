<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class B2cOnlyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * This middleware blocks access to B2C-only routes when accessed from the B2B domain.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->getHost() === config('b2b.domain')) {
            abort(404);
        }

        return $next($request);
    }
}
