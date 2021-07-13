<?php

namespace App\Http\Middleware;

use App\Models\Type;
use Closure;
use Illuminate\Http\Request;

class TypeSession
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if ($request->method() === 'GET') {
            $segment = $request->segment(1);

            $types = Type::published()->get()->pluck('url')->toArray();

            if (in_array($segment, $types)) {
                session(['type' => $segment]);
            }
        }

        return $next($request);
    }
}
