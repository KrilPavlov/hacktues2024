<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PreventRefresh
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
        if($request->session()->has('refresh') && $request->session()->get('refresh') == 'denied') {
            $request->session()->forget('refresh');
            return redirect()->back();
        }
        return $next($request);
    }
}
