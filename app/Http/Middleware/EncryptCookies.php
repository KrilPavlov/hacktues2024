<?php

namespace App\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;
use Illuminate\Support\Str;

class EncryptCookies extends Middleware
{
    /**
     * The names of the cookies that should not be encrypted.
     *
     * @var array
     */
    protected $except = [
        'shows',
        'types',
        'order',
        'manufacturer',
        'brand',
        'model',
        'years',
        'reating',
        'tprice',
        'fprice',
        'b2b-login'
    ];

    public function isDisabled($name)
    {
        if (Str::startsWith($name, 'f')) {
            return true;
        }

        return parent::isDisabled($name);
    }
}
