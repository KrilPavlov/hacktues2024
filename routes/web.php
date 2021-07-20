<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CompatabilityController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Data\BrandController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\Data\ItemController as DataItemController;
use App\Http\Controllers\LegacyController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/savmestimost', [CompatabilityController::class, 'index'])->name('compatibility');
Route::get('/savmestimost/{brand}', [CompatabilityController::class, 'brand'])->name('compatibility.brand');
Route::get('/savmestimost/{brand}/stranitsa/{page}', [CompatabilityController::class, 'brand'])->name('compatibility.brand.page');
Route::get('/savmestimost/{brand}/{brand_model}', [CompatabilityController::class, 'brandModel'])->name('compatibility.model');
Route::get('/savmestimost/{brand}/{brand_model}/stranitsa/{page}', [CompatabilityController::class, 'brandModel'])->name('compatibility.model.page');
Route::get('/savmestimost/{brand}/{brand_model}/{brand_model_year}', [CompatabilityController::class, 'year'])->name('compatibility.year');
Route::get('/savmestimost/{brand}/{brand_model}/{brand_model_year}/stranitsa/{page}', [CompatabilityController::class, 'year'])->name('compatibility.year.page');

Route::group(['prefix' => 'polezno'], function() {
    Route::get('/', function () {
        return view('infoPages.info');
    })->name('info');
    Route::get('/plashtaniya', function () {
        return view('infoPages.payments');
    })->name('payments');
    Route::get('/dostavki', function () {
        return view('infoPages.delivery');
    })->name('delivery');
    Route::get('/zamyana', function () {
        return view('infoPages.return');
    })->name('return');
    Route::get('/garantsii', function () {
        return view('infoPages.guarantee');
    })->name('guarantee');
    Route::get('/vaprosi', function () {
        return view('infoPages.faq');
    })->name('faq');
});

Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/stranitsa/{page}', [BlogController::class, 'index'])->name('blog.page');
Route::get('/blog/{blog}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/replacement', function () {
    return view('infoPages.replacement');
})->name('replacement');

Route::get('/profil', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::get('/profile', function () {
    return view('auth.profile');
})->name('profile');

Route::get('/bulletin', function () {
    return view('auth.bulletin ');
})->name('bulletin');
Route::get('/password', function () {
    return view('auth.password ');
})->name('password');
Route::get('/lyubimi', [FavoriteController::class, 'index'])->name('favorite');
Route::get('/personal_info', function () {
    return view('auth.personal_info ');
})->name('personal_info');
Route::get('/address', function () {
    return view('auth.address ');
})->name('address');
Route::get('/garage', function () {
    return view('auth.garage ');
})->name('garage');
Route::get('/purchases', function () {
    return view('auth.purchases');
})->name('purchases');
Route::get('/purchase', function () {
    return view('auth.purchase ');
})->name('purchase');

Route::get('/partnyorstvo', [PageController::class, 'partners'])->name('partners');
Route::get('/about_us', function () {
    return view('about.about_us ');
})->name('about_us');
Route::get('/kontakti', [ContactController::class, 'index'])->name('contacts');

Route::get('/kartanasaita', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/kartanasaita/stranitsa/{page}', [SitemapController::class, 'index'])->name('sitemap.page');
Route::get('/cookies', function () {
    return view('infoPages.cookies');
})->name('cookies');
Route::get('/terms', function () {
    return view('infoPages.terms');
})->name('terms');
Route::get('/privacy_policy', function () {
    return view('infoPages.privacy_policy');
})->name('privacy_policy');


Route::get('/cart', [CartController::class, 'get']);
Route::post('/cart/add/{item}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::put('/cart/remove-quantity', [CartController::class, 'removeQty'])->name('cart.remove-qty');
Route::put('/cart/add-quantity', [CartController::class, 'addQty'])->name('cart.add-qty');

Route::get('/porachvane', [CheckoutController::class, 'index'])->name('checkout');

Route::get('/proizvoditeli', [BrandController::class, 'index'])->name('manufacturers.index');
Route::get('/proizvoditeli/{brand}', [BrandController::class, 'show'])->name('manufacturers.show');
Route::get('/proizvoditeli/{brand}/stranitsa/{page}', [BrandController::class, 'show'])->name('manufacturers.show.page');
Route::get('/produkti', [ItemController::class, 'index'])->name('products');
Route::get('/produkti/novi-predlozheniya', [ItemController::class, 'new'])->name('products.new');

Route::group(['prefix' => TypesHelper::setType()], function() {
    Route::get('/{category}', [CategoryController::class, 'show'])->where('category', '^(?!pr-)[^\/]*')->name('categories.show');
    Route::get('/{category}/stranitsa/{page}', [CategoryController::class, 'show'])->where('category', '^(?!pr-)[^\/]*')->name('categories.show.page');
});

Route::get('/{item}', [ItemController::class, 'show'])->where('item', 'pr-[^\/]*')->name('items.show');

Route::name('data.')->prefix('data')->group(function() {
    Route::get('/items/{query}', [DataItemController::class, 'search']);
    Route::get('/brands', [BrandController::class, 'getBrands']);
    Route::get('/brands/{brand}/models', [BrandController::class, 'getModels']);
    Route::get('/models/{brand_model}/years', [BrandController::class, 'getYears']);
});
