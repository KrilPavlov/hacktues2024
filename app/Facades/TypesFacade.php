<?php


namespace App\Facades;


use Illuminate\Support\Facades\Facade;

class TypesFacade extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'types_helper';
    }
}
