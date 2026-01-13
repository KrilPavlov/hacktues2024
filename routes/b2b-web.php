<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\B2B\CheckoutController as B2bCheckoutController;
use App\Http\Controllers\B2B\DocumentController;
use App\Http\Controllers\B2B\HomeController as B2bHomeController;
use App\Http\Controllers\B2B\LoginController as B2bLoginController;
use App\Http\Controllers\B2B\PriceController as B2bPriceController;
use App\Http\Controllers\B2B\ProfileController as B2bProfileController;
use App\Http\Controllers\B2B\RegisterController as B2bRegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FavoriteControllerb2b;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileOrderController;
use App\Http\Controllers\Api\EcontController;
use App\Http\Controllers\Api\SpeedyController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\Data\BrandController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| B2B Domain Routes (b2b.paolo.ltd)
|--------------------------------------------------------------------------
|
| These routes are loaded for the B2B domain and contain all B2B-specific
| functionality. The domain separation ensures B2C content is not accessible
| on this domain.
|
*/

// Guest routes (login, register, password reset)
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.b2b.login');
    })->name('b2b.login');

    Route::get('/register', function () {
        return view('auth.b2b.register');
    })->name('b2b.register');

    Route::post('/login', [B2bLoginController::class, 'login'])->name('b2b.login.post');
    Route::post('/register', [B2bRegisterController::class, 'register'])->name('b2b.register.post');
});

// Password reset (available for all)
Route::get('/password', function () {
    return view('auth.password');
})->name('b2b.password');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendPasswordResetLink'])->name('b2b.password.send-reset');
Route::get('/password-reset', [ForgotPasswordController::class, 'resetPasswordForm'])->name('b2b.password.reset');
Route::post('/password-reset', [ForgotPasswordController::class, 'resetPassword']);

// Authenticated B2B routes
Route::middleware(['auth', 'b2b.auth'])->group(function () {
    // Home/Dashboard
    Route::get('/', [B2bHomeController::class, 'index'])->name('b2b.home');

    // Profile
    Route::get('/profil', function () {
        return view('auth.profile-b2b');
    })->name('b2b.profile');
    Route::get('/profil/danni', [ProfileController::class, 'personalInfo'])->name('b2b.personal_info');
    Route::post('/profil/update', [ProfileController::class, 'update'])->name('b2b.profile.update');

    // Documents
    Route::get('/documenti', [DocumentController::class, 'index'])->name('b2b.documenti');

    // Favorites
    Route::get('/lyubimi', [FavoriteControllerb2b::class, 'index'])->name('b2b.favorite');
    Route::get('/lyubimi/stranitsa/{page}', [FavoriteControllerb2b::class, 'index'])->name('b2b.favorite.page');

    // Orders
    Route::get('/profil/porachki', [ProfileOrderController::class, 'index'])->name('b2b.profile.orders');
    Route::get('/profil/porachki/{order}', [ProfileOrderController::class, 'show'])->name('b2b.profile.orders.show');
    Route::get('/profil/porachki/{order}/iztegli/', [ProfileOrderController::class, 'downloadPdf'])->name('b2b.profile.orders.pdf');
    Route::get('/profil/porachki/{order}/stock_bill/', [ProfileOrderController::class, 'downloadStockBill'])->name('b2b.profile.orders.stock_bill');
    Route::get('/profil/porachki/{order}/invoice/', [ProfileOrderController::class, 'downloadInvoice'])->name('b2b.profile.orders.invoice');

    // Address management
    Route::get('/profil/adresi', [AddressController::class, 'index'])->name('b2b.profile.address');
    Route::post('/profil/adresi', [AddressController::class, 'store'])->name('b2b.profile.address.store');
    Route::get('/profil/adresi/redaktiray/{type}/{address}', [AddressController::class, 'edit'])->name('b2b.profile.address.edit');
    Route::put('/profil/adresi/redaktiray/{type}/{address}', [AddressController::class, 'update'])->name('b2b.profile.address.update');
    Route::delete('/profil/adresi/delete/{type}/{address}', [AddressController::class, 'destroy'])->name('b2b.profile.address.destroy');

    // Checkout
    Route::get('/porachvane', [B2bCheckoutController::class, 'index'])->name('b2b.checkout');
    Route::post('/porachvane', [B2bCheckoutController::class, 'store'])->name('b2b.checkout.store');
    Route::get('/success/{order}', [B2bCheckoutController::class, 'success'])->name('b2b.success');

    // Products - B2B specific listings (names match view expectations)
    Route::get('/produkti/novi-predlozheniya', [ItemController::class, 'newB2b'])->name('products.new-b2b');
    Route::get('/produkti/novi-predlozheniya/stranitsa/{page}', [ItemController::class, 'newB2b'])->name('products.new-b2b.page');
    Route::get('/produkti/special', [ItemController::class, 'specialB2b'])->name('products.special-b2b');
    Route::get('/produkti/special/stranitsa/{page}', [ItemController::class, 'specialB2b'])->name('products.special-b2b.page');
    Route::get('/produkti/stock-again', [ItemController::class, 'stockAgain'])->name('products.stock-again');
    Route::get('/produkti/stock-again/stranitsa/{page}', [ItemController::class, 'stockAgain'])->name('products.stock-again.page');

    // Price cookies
    Route::post('/prices-cookie', [B2bPriceController::class, 'setPricesCookie'])->name('b2b.set-prices-cookie');
    Route::post('/remove-prices-cookie', [B2bPriceController::class, 'removePricesCookie'])->name('b2b.remove-prices-cookie');

    // Terms
    Route::get('/obshti-usloviya', function () {
        return view('infoPages.terms-b2b');
    })->name('b2b.terms');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('b2b.logout');

    // Za turgovci page (B2B profile/dashboard info)
    Route::get('/za-turgovci', [B2bProfileController::class, 'profile'])->name('b2b.za-turgovci');
});

// Cart routes (require auth for B2B)
Route::middleware(['auth', 'b2b.auth'])->group(function () {
    Route::get('/cart', [CartController::class, 'get']);
    Route::post('/cart/add/{item}', [CartController::class, 'add'])->name('b2b.cart.add');
    Route::post('/cart/add-favorites', [CartController::class, 'addFavorites'])->name('b2b.cart.add-favorites');
    Route::delete('/cart/remove', [CartController::class, 'remove'])->name('b2b.cart.remove');
    Route::put('/cart/remove-quantity', [CartController::class, 'removeQty'])->name('b2b.cart.remove-qty');
    Route::put('/cart/add-quantity', [CartController::class, 'addQty'])->name('b2b.cart.add-qty');
    Route::put('/cart/update-quantity', [CartController::class, 'updateQty'])->name('b2b.cart.update-qty');
});

// Delivery API routes (shared functionality)
Route::middleware(['auth', 'b2b.auth'])->group(function () {
    Route::get('/deliveries', [DeliveryController::class, 'getDeliveries'])->name('b2b.deliveries');
    Route::get('/deliveries/speedy-offices', [DeliveryController::class, 'getSpeedyOffices'])->name('b2b.deliveries.speedy-offices');
    Route::get('/deliveries/ekont-offices', [DeliveryController::class, 'getEkontOffices'])->name('b2b.deliveries.ekont-offices');
    Route::post('/econt/cities', [EcontController::class, 'cities'])->name('b2b.econt.cities');
    Route::post('/econt/offices', [EcontController::class, 'offices'])->name('b2b.econt.offices');
    Route::post('/econt/streets', [EcontController::class, 'streets'])->name('b2b.econt.streets');
    Route::post('/econt/delivery', [EcontController::class, 'calculateDelivery'])->name('b2b.econt.delivery');
    Route::post('/speedy/cities', [SpeedyController::class, 'cities'])->name('b2b.speedy.cities');
    Route::post('/speedy/offices', [SpeedyController::class, 'offices'])->name('b2b.speedy.offices');
    Route::post('/speedy/delivery', [SpeedyController::class, 'calculateDelivery'])->name('b2b.speedy.delivery');
    Route::post('/speedy/streets', [SpeedyController::class, 'streets'])->name('b2b.speedy.streets');
});

// Data API routes for select2, etc.
Route::middleware(['auth', 'b2b.auth'])->name('b2b.data.')->prefix('data')->group(function () {
    Route::name('select2.')->prefix('select2')->group(function () {
        Route::post('/brands', [BrandController::class, 'getSelectBrands'])->name('brands');
        Route::post('/models', [BrandController::class, 'getSelectModels'])->name('models');
        Route::post('/years', [BrandController::class, 'getSelectModelYears'])->name('years');
    });
});

// Product and category browsing (authenticated B2B users)
Route::middleware(['auth', 'b2b.auth'])->group(function () {
    // Products listing
    Route::get('/produkti', [ItemController::class, 'index'])->name('b2b.products');
    Route::get('/produkti/stranitsa/{page}', [ItemController::class, 'index'])->name('b2b.products.page');

    // Search
    Route::get('/tarsene/{query}', [ItemController::class, 'search'])->name('b2b.items.search');
    Route::get('/tarsene/{query}/stranitsa/{page}', [ItemController::class, 'search'])->name('b2b.items.search.page');

    // Favorites (like/unlike)
    Route::post('/items/like', [\App\Http\Controllers\FavoriteController::class, 'like'])->name('b2b.item.like');

    // Manufacturers
    Route::get('/proizvoditeli', [BrandController::class, 'index'])->name('b2b.manufacturers.index');
    Route::get('/proizvoditeli/{brand}', [BrandController::class, 'show'])->name('b2b.manufacturers.show');
    Route::get('/proizvoditeli/{brand}/stranitsa/{page}', [BrandController::class, 'show'])->name('b2b.manufacturers.show.page');

    // Categories
    Route::get('/{category}', [CategoryController::class, 'show'])->where('category', '^(?!pr-)[^\/]*')->name('b2b.categories.show');
    Route::get('/{category}/stranitsa/{page}', [CategoryController::class, 'show'])->where('category', '^(?!pr-)[^\/]*')->name('b2b.categories.show.page');

    // Items
    Route::get('/{item}', [ItemController::class, 'show'])->where('item', 'pr-[^\/]*')->name('b2b.items.show');
});
