<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSliderSetting;
use Illuminate\Http\Request;

class SliderSettingController extends Controller
{
    public function update(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            $sliderSetting = HomeSliderSetting::where('key', $key)->first();

            if (!$sliderSetting) {
                $sliderSetting = new HomeSliderSetting;
            }

            $sliderSetting->key = $key;
            $sliderSetting->value = $value;
            $sliderSetting->save();
        }

        return redirect()->back()->with('success', 'Настройките на слайдъра бяха обновени');
    }
}
