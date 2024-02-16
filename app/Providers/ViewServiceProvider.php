<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\Message;
use App\Models\Order;
use App\Models\OrderFast;
use App\Models\Setting;
use App\Models\Type;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Route;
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
        View::composer('partials.messages', function ($view) {
            $now = time();
            $message = Message::where(function ($query) use ($now) {
                $query->where('fdate', '<=', $now)
                    ->where('tdate', '>=', $now);
            })->orWhere(function ($query) {
                $query->whereNull('fdate')
                    ->whereNull('tdate');
            })->inRandomOrder()
                ->first();

            $messageDate = null;
            if ($message) {
                $messageDate = Carbon::createFromTimestamp($message->tdate)->format('F d, Y H:i:s');
            }

            $view->with('message', $message);
            $view->with('messageDate', $messageDate);
        });

        $blackFridayBtn = Category::where('id', 293)->where('published', 1)->first();
        $christmas = Category::where('id', 318)->where('published', 1)->first();

        View::composer('partials.header', function ($view) use ($blackFridayBtn) {
            $types = Type::published()->orderBy('sort')->with('parentCategories.children')->get();
            $phones = Setting::where('name', 'phone')->first();
            $phones = unserialize($phones->value);
            $social = Setting::where('name', 'social')->first();
            $social = unserialize($social->value);

            if (Route::is('items.search')) {
                $search = request()->route('query');
            } else {
                $search = null;
            }

            $specialB2b = Category::where('id', 312)->where('published', 1)->first();

            $view->with('types', $types);
            $view->with('blackFridayBtn', $blackFridayBtn);
            $view->with('specialB2b', $specialB2b);
            $view->with('phones', $phones);
            $view->with('social', $social);
            $view->with('search', $search);
        });
        View::composer('partials.header', function ($view) use ($christmas) {
            $types = Type::published()->orderBy('sort')->with('parentCategories.children')->get();
            $phones = Setting::where('name', 'phone')->first();
            $phones = unserialize($phones->value);
            $social = Setting::where('name', 'social')->first();
            $social = unserialize($social->value);

            if (Route::is('items.search')) {
                $search = request()->route('query');
            } else {
                $search = null;
            }

            $specialB2b = Category::where('id', 312)->where('published', 1)->first();

            $view->with('types', $types);
            $view->with('christmas', $christmas);
            $view->with('specialB2b', $specialB2b);
            $view->with('phones', $phones);
            $view->with('social', $social);
            $view->with('search', $search);
        });



        View::composer('partials.footer', function ($view) use ($blackFridayBtn) {
            $view->with('blackFridayBtn', $blackFridayBtn);
        });
        View::composer('partials.footer', function ($view) use ($christmas) {
            $view->with('christmas', $christmas);
        });

        View::composer('partials.home.special-offers', function ($view) {
            $items = Item::inRandomOrder()->limit(8)->get();
            $view->with('items', $items);
        });

        View::composer('partials.home.new-offers', function ($view) {
            $items = Item::limit(8)->orderByDesc('id')->get();
            $view->with('items', $items);
        });

        View::composer('partials.home.brands-slider', function ($view) {
            $brands = Brand::where([['type', 1], ['class', 0]])->orderBy('name')->get();

            $brandsGrouped = Brand::where([['type', 1], ['class', 1]])->orderBy('name')->get();
            $brandsGrouped = $brandsGrouped->groupBy(function ($brand, $key) {
                return mb_substr($brand->name, 0, 1, "UTF-8");
            });

            $view->with('brands', $brands);
            $view->with('brandsGrouped', $brandsGrouped);
        });

        View::composer('partials.featured-offers', function ($view) {
            $items = Item::inRandomOrder()->limit(8)->get();
            $view->with('items', $items);
        });
        /*View::composer('partials.products.sorting', function ($view) {
            $showOptions = [20, 40, 60];
            $show = Cookie::get('shows') ?? 20;

            $view->with('showOptions', $showOptions);
            $view->with('show', $show);
        });*/

        View::composer('partials.admin.sidebar', function ($view) {
            $new_orders_count = Order::where('type', 0)->where('status', 6)->count();

            $view->with('new_orders_count', $new_orders_count);
        });
        View::composer('partials.admin.sidebar', function ($view) {
            $new_fast_orders_count  = OrderFast::where('finish', 0)->count();
            $view->with('new_fast_orders_count', $new_fast_orders_count );
        });
    }
}
