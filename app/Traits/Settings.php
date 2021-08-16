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

    function getEmail()
    {
        $settings = Setting::where('name', 'email')->first();
        $settings = unserialize($settings->value);

        if(!empty($settings->sales->mail)) {
            return $settings->sales->mail;
        }
        else if(!empty($settings->send->mail)) {
            return $settings->send->mail;
        }
        else if(!empty($settings->support->mail)) {
            return $settings->support->mail;
        }
        else if(!empty($settings->deliveries->mail)) {

            return $settings->deliveries->mail;
        }

        return '';
    }

    function getPhone()
    {
        $settings = Setting::where('name', 'email')->first();
        $settings = unserialize($settings->value);

        if(!empty($settings->sales->mail)) {
            return $settings->sales->mail;
        }
        else if(!empty($settings->send->mail)) {
            return $settings->send->mail;
        }
        else if(!empty($settings->support->mail)) {
            return $settings->support->mail;
        }
        else if(!empty($settings->deliveries->mail)) {

            return $settings->deliveries->mail;
        }

        return '';
    }
}
