<?php

namespace App\Http\Middleware;

use App\Models\Redirect;
use Closure;
use Illuminate\Http\Request;
use Debugbar;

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
//        Debugbar::startMeasure('redirect_check', 'Проверка за redirect');
//
//        $currentPath =  ltrim(urldecode($request->path()));
//
//        $redirect = cache()->remember("redirect_{$currentPath}", 300, function () use ($currentPath) {
//            return Redirect::where('old', $currentPath)
//                ->orWhere('old', $currentPath . '/')->first();
//        });
//        if ($redirect) {
//            if (!in_array($redirect->code, [403, 404])) {
//                return redirect($redirect->new, $redirect->code);
//            } else {
//                abort($redirect->code);
//            }
//        }
//        Debugbar::stopMeasure('redirect_check');

        return $next($request);
    }
}
