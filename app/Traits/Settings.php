<?php


namespace App\Traits;


use App\Models\Setting;

trait Settings
{
    function getSettings($key)
    {
        $settings = Setting::where('name', $key)->first();
        $settings = unserialize($settings->value);

        return $settings;
    }
}
