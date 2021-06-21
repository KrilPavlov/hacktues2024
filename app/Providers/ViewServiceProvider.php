<?php

namespace App\Providers;

use App\Models\Item;
use App\Models\Setting;
use App\Models\Type;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        View::composer('partials.header', function ($view) {
            $types = Type::published()->orderBy('sort')->with('parentCategories.children')->get();
            $phones = Setting::where('name', 'phone')->first();
            $phones = unserialize($phones->value);
            $social = Setting::where('name', 'social')->first();
            $social = unserialize($social->value);

            $view->with('types', $types);
            $view->with('phones', $phones);
            $view->with('social', $social);
        });

        View::composer('partials.home.special-offers', function ($view) {
            $items = Item::inRandomOrder()->limit(8)->get();
            $view->with('items', $items);
        });

        View::composer('partials.home.new-offers', function ($view) {
            $items = Item::limit(8)->orderByDesc('id')->get();
            $view->with('items', $items);
        });
    }
}
