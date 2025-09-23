<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;

class RedirectIfMatched
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, Closure $next)
    {
        $currentPath =  ltrim(urldecode($request->path()));

        $redirect = Redirect::where('old', $currentPath)
            ->orWhere('old', $currentPath  . '/')->first();
        if ($redirect) {
            if(($redirect->code != 403 || $redirect->code != 404)){
                return redirect($redirect->new, $redirect->code);
            }
            else{
                abort($redirect->code);
            }
        }
        return $next($request);
    }
}
