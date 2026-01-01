<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance as Middleware;

class PreventRequestsDuringMaintenance extends Middleware
{
    /**
     * The URIs that should be reachable while maintenance mode is enabled.
     *
     * @var array
     */
    protected $except = [
        //
    ];

    /**
     * The IP addresses that should be allowed during maintenance mode.
     *
     * @var array
     */
    protected $allowedIps = [
        '46.10.148.13',
        '78.154.14.27',
        '46.232.156.159',
    ];

    /**
     * Determine if the request has a URI that should pass through.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return bool
     */
    protected function shouldPassThrough($request)
    {
        // Check if IP is in allowed list
        if (in_array($request->ip(), $this->allowedIps)) {
            return true;
        }

        return parent::shouldPassThrough($request);
    }
}
