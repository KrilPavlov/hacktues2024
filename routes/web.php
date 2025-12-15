<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\LinsonmotoProductsController;
use App\Http\Controllers\Admin\ProductSliderController as AdminProductSliderController;
use App\Http\Controllers\Admin\SliderController as AdminSliderController;
use App\Http\Controllers\Admin\SliderSettingController;
use App\Http\Controllers\Admin\StatusController as AdminStatusController;
use App\Http\Controllers\Api\EcontController;
use App\Http\Controllers\Api\SpeedyController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\B2B\DocumentController;
use App\Http\Controllers\BlackFridayController;
use App\Http\Controllers\Admin\BlackFridayController as AdminBlackFridayController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BoricaController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\B2B\CheckoutController as B2bCheckoutController;
use App\Http\Controllers\CheckoutControllerb2b;
use App\Http\Controllers\CompatabilityController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\Data\BrandController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\FavoriteControllerb2b;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\Data\ItemController as DataItemController;
use App\Http\Controllers\ItemXmlController;
use App\Http\Controllers\JoomlaExportController;
use App\Http\Controllers\LeasingController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderEditRequestController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileOrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SitemapController;
use App\Jobs\LinsonmotoImportJob;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\B2B\ProfileController as B2bProfileController;
use App\Http\Controllers\B2B\PriceController as B2bPriceController;

use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductMassUpdateController as AdminProductMassUpdateController;
use App\Http\Controllers\Admin\ChangePasswordController;
use App\Http\Controllers\Admin\WysiwygMediaController;
use App\Http\Controllers\Admin\LoginController as AdminLoginController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\DropzoneImageController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CategoryTypeController as AdminCategoryTypeController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\DiscountController as AdminDiscountController;
use App\Http\Controllers\Admin\FastOrderController as AdminFastOrderController;
use App\Http\Controllers\Admin\OrderWaybillController;
use App\Http\Controllers\Admin\OrderMassUpdateController as AdminOrderMassUpdateController;
use App\Http\Controllers\Admin\CategoryMassUpdateController as AdminCategoryMassUpdateController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Admin\ManufacturerController as AdminManufacturerController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\BrandModelController as AdminBrandModelController;
use App\Http\Controllers\Admin\HiddenPageController as AdminHiddenPageController;
use App\Http\Controllers\Admin\ModelYearController as AdminModelYearController;
use App\Http\Controllers\Admin\StatisticController as AdminStatisticController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\GuarantyController;
use App\Http\Controllers\PromocodeController;
use App\Http\Controllers\Admin\GuarantyController as AdminGuarantyController;
use App\Http\Controllers\CarmediaController;
use App\Http\Controllers\Admin\FreeDeliveryController as AdminFreeDeliveryController;
use App\Models\HiddenPage;
use App\Models\Item;
use App\Services\Admin\EmagService;
use App\Http\Controllers\Admin\QuantityDiscountController as AdminQuantityDiscountController;
use App\Models\QuantityDiscount;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\LinsonmotoController;
use App\Http\Controllers\Admin\RedirectController as AdminRedirectController;
use App\Models\LinsonmotoProduct;
use Illuminate\Support\Facades\Artisan;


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

Route::get('/debug-sentry', function () {
    \Sentry\captureMessage('Това е тестово съобщение');
});

Route::get('/linson-moto-test/{category}', function ($category) {
    $items = LinsonmotoProduct::where('category', 'like', "%{$category}%")->get();
});
// Route::get('/linsonmoto/products-xml', function () {
//     $path = storage_path('app/linson/products.xml');
//     return response()->file($path);
// });
Route::get('/linsonmoto/products-xml', function () {
    $path = storage_path('app/linson/products.xml');

    $reader = new XMLReader();
    $reader->open($path);

    $output = '<?xml version="1.0" encoding="UTF-8"?><products>';

    $count = 0;

    while ($reader->read()) {
        if ($reader->nodeType === XMLReader::ELEMENT && $reader->name === 'product') {
            $output .= $reader->readOuterXML();
            $count++;

            // if ($count >= 5000) {
            //     break;
            // }
        }
    }

    $output .= '</products>';

    return response($output, 200)
        ->header('Content-Type', 'application/xml');
});

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('joomla-export', [JoomlaExportController::class, 'index']);
Route::get('joomla-export/prices', [JoomlaExportController::class, 'prices']);
Route::get('/facebook', [ExportController::class, 'facebook']);
//Route::get('/export.php', [ExportController::class, 'index']);
/*Route::get('/facebook.php', [ExportController::class, 'facebook']);
*/
Route::get('/googleads', [ExportController::class, 'googleads']);
Route::get('/savmestimost', [CompatabilityController::class, 'index'])->name('compatibility');
Route::get('/savmestimost/{brand}', [CompatabilityController::class, 'brand'])->name('compatibility.brand');
Route::get('/savmestimost/{brand}/stranitsa/{page}', [CompatabilityController::class, 'brand'])->name('compatibility.brand.page');
Route::get('/savmestimost/{brand}/{brand_model}', [CompatabilityController::class, 'brandModel'])->name('compatibility.model');
Route::get('/savmestimost/{brand}/{brand_model}/stranitsa/{page}', [CompatabilityController::class, 'brandModel'])->name('compatibility.model.page');
Route::get('/savmestimost/{brand}/{brand_model}/{brand_model_year}', [CompatabilityController::class, 'year'])->name('compatibility.year');
Route::get('/savmestimost/{brand}/{brand_model}/{brand_model_year}/stranitsa/{page}', [CompatabilityController::class, 'year'])->name('compatibility.year.page');

Route::group(['prefix' => 'polezno'], function () {
    Route::view('/', 'infoPages.info')->name('info');
    Route::view('/plashtaniya', 'infoPages.payments')->name('payments');
    Route::get('/dostavki', [PageController::class, 'delivery'])->name('delivery');
    Route::view('/otkaz', 'infoPages.return')->name('return');
    Route::view('/garantsii', 'infoPages.guarantee')->name('guarantee');
    Route::get('/vaprosi', [FaqController::class, 'index'])->name('faq');
    Route::view('/zamyana', 'infoPages.replacement')->name('replacement');
});

Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/stranitsa/{page}', [BlogController::class, 'index'])->name('blog.page');
Route::get('/blog/{blog}', [BlogController::class, 'show'])->name('blog.show');

Route::post('/change-currency', [CurrencyController::class, 'changeCurrency'])->name('change-currency');
Route::post('/change-discounts', [DiscountController::class, 'changeDiscount'])->name('change-discounts');

/*Route::get('/replacement', function () {
    return view('infoPages.replacement');
})->name('replacement');*/

Route::get('/profil', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/profil', [LoginController::class, 'login'])->name('login');
Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
//Route::get('/profil', [ProfileController::class, 'index'])->name('profile');

Route::get('/profil/e-byuletin/', [NewsletterController::class, 'edit'])->name('newsletter.edit');
Route::put('/profil/e-byuletin/', [NewsletterController::class, 'update'])->name('newsletter.update');
Route::get('/password', function () {
    return view('auth.password');
})->name('password');
Route::get('/lyubimi', [FavoriteController::class, 'index'])->name('favorite');
Route::get('/lyubimi/stranitsa/{page}', [FavoriteController::class, 'index'])->name('favorite.page');
Route::get('/profil/danni', [ProfileController::class, 'personalInfo'])->name('personal_info');
Route::post('/profil/update', [ProfileController::class, 'update'])->name('profile.update');
Route::get('/profil/adresi', [AddressController::class, 'index'])->name('profile.address');
Route::post('/profil/adresi', [AddressController::class, 'store'])->name('profile.address.store');
Route::get('/profil/adresi/redaktiray/{type}/{address}', [AddressController::class, 'edit'])->name('profile.address.edit');
Route::put('/profil/adresi/redaktiray/{type}/{address}', [AddressController::class, 'update'])->name('profile.address.update');
Route::delete('/profil/adresi/delete/{type}/{address}', [AddressController::class, 'destroy'])->name('profile.address.destroy');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendPasswordResetLink'])->name('password.send-reset');
Route::get('/password-reset', [ForgotPasswordController::class, 'resetPasswordForm'])->name('password.reset');
Route::post('/password-reset', [ForgotPasswordController::class, 'resetPassword'])->name('password.reset');

Route::get('pages/{url}', [AdminHiddenPageController::class, 'show'])->name('page_show');


// b2b Links

Route::get('/profil-b2b', function () {
    return view('auth.profile-b2b');
})->name('profile-b2b');

Route::get('/lyubimi-b2b', [FavoriteControllerb2b::class, 'index'])->name('favorite-b2b');

Route::get('/obshti-usloviya-b2b', function () {
    return view('infoPages.terms-b2b');
})->name('terms-b2b');


Route::get('/documenti', [DocumentController::class, 'index'])->name('documenti');
require __DIR__ . '/b2b-auth.php';
Route::get('/za-turgovci', [B2bProfileController::class, 'profile'])->name('b2b.profile');

Route::post('/b2b/prices-cookie', [B2bPriceController::class, 'setPricesCookie'])->name('b2b.set-prices-cookie');
Route::post('/b2b/remove-prices-cookie', [B2bPriceController::class, 'removePricesCookie'])->name('b2b.remove-prices-cookie');

// b2b Links end

Route::get('/garage', function () {
    return view('auth.garage ');
})->name('garage');
Route::get('/profil/porachki', [ProfileOrderController::class, 'index'])->name('profile.orders');
Route::get('/profil/porachki/{order}', [ProfileOrderController::class, 'show'])->name('profile.orders.show');
Route::get('/profil/porachki/{order}/iztegli/', [ProfileOrderController::class, 'downloadPdf'])->name('profile.orders.pdf');
Route::get('/profil/porachki/{order}/stock_bill/', [ProfileOrderController::class, 'downloadStockBill'])->name('profile.orders.stock_bill');
Route::get('/profil/porachki/{order}/invoice/', [ProfileOrderController::class, 'downloadInvoice'])->name('profile.orders.invoice');
Route::get('/profil/porachki/{order:id}/edit-request/', [OrderEditRequestController::class, 'store'])->name('profile.order-edits.store');

Route::post('/items/{item}/review', [ReviewController::class, 'store'])->name('reviews.store');
Route::post('/items/like', [FavoriteController::class, 'like'])->name('item.like');
Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');

Route::get('/partnyorstvo', [PageController::class, 'partners'])->name('partners');
Route::view('/za-nas', 'about.about_us ')->name('about_us');
Route::get('/kontakti', [ContactController::class, 'index'])->name('contacts');
Route::post('/kontakti', [ContactController::class, 'store'])->name('contacts.store');

Route::get('/kartanasaita', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/kartanasaita/stranitsa/{page}', [SitemapController::class, 'index'])->name('sitemap.page');
Route::get('/biskvitki', function () {
    return view('infoPages.cookies');
})->name('cookies');
Route::get('/obshti-usloviya', function () {
    return view('infoPages.terms');
})->name('terms');
Route::get('/poveritelnost', function () {
    return view('infoPages.privacy_policy');
})->name('privacy_policy');

Route::get('/success/{order}', [CheckoutController::class, 'success'])->name('success');
Route::get('/success-b2b/{order}', [B2bCheckoutController::class, 'success'])->name('b2b.success');

Route::get('/cart', [CartController::class, 'get']);
Route::post('/cart/add/{item}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/add-favorites', [CartController::class, 'addFavorites'])->name('cart.add-favorites');
Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::put('/cart/remove-quantity', [CartController::class, 'removeQty'])->name('cart.remove-qty');
Route::put('/cart/add-quantity', [CartController::class, 'addQty'])->name('cart.add-qty');
Route::put('/cart/update-quantity', [CartController::class, 'updateQty'])->name('cart.update-qty');

Route::get('/porachvane', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/porachvane', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/has-free-delivery-product', [CheckoutController::class, 'hasFreeDeliveryProduct']);
Route::post('/b2b/porachvane', [B2bCheckoutController::class, 'store'])->name('checkout.store-b2b');
Route::get('/deliveries', [DeliveryController::class, 'getDeliveries'])->name('deliveries');
Route::get('/deliveries/speedy-offices', [DeliveryController::class, 'getSpeedyOffices'])->name('deliveries.speedy-offices');
Route::get('/deliveries/ekont-offices', [DeliveryController::class, 'getEkontOffices'])->name('deliveries.ekont-offices');
Route::post('/econt/cities', [EcontController::class, 'cities'])->name('econt.cities');
Route::post('/econt/offices', [EcontController::class, 'offices'])->name('econt.offices');
Route::post('/econt/streets', [EcontController::class, 'streets'])->name('econt.streets');
Route::post('/econt/delivery', [EcontController::class, 'calculateDelivery'])->name('econt.delivery');
Route::post('/speedy/cities', [SpeedyController::class, 'cities'])->name('speedy.cities');
Route::post('/speedy/offices', [SpeedyController::class, 'offices'])->name('speedy.offices');
Route::post('/speedy/delivery', [SpeedyController::class, 'calculateDelivery'])->name('speedy.delivery');
Route::post('/speedy/streets', [SpeedyController::class, 'streets'])->name('speedy.streets');
Route::post('/porachvane/deliveries', [CheckoutController::class, 'deliveries'])->name('checkout.deliveries');
Route::post('/porachvane/9', [BoricaController::class, 'pay'])->name('borica-pay');
Route::get('/speedy/tracking/{tracking_number}', [SpeedyController::class, 'tracking'])->name('speedy.tracking');

Route::get('/proizvoditeli', [BrandController::class, 'index'])->name('manufacturers.index');
Route::get('/proizvoditeli/{brand}', [BrandController::class, 'show'])->name('manufacturers.show');
Route::get('/proizvoditeli/{brand}/stranitsa/{page}', [BrandController::class, 'show'])->name('manufacturers.show.page');
Route::get('/produkti', [ItemController::class, 'index'])->name('products');
Route::post('/product/tbi-schemes', [LeasingController::class, 'getTbiVariants'])->name('products.tbi-calculation');
Route::post('/product//tbi/form-submit', [LeasingController::class, 'tbiFormSubmit'])->name('products.tbi-form-submit');
Route::get('/produkti/stranitsa/{page}', [ItemController::class, 'index'])->name('products.page');
Route::get('/produkti/novi-predlozheniya', [ItemController::class, 'new'])->name('products.new');
Route::get('/produkti/novi-predlozheniya/stranitsa/{page}', [ItemController::class, 'new'])->name('products.new.page');
Route::post('/promocode-get', [PromocodeController::class, 'getPromoCode']);

// B2B
Route::get('/produkti-b2b/novi-predlozheniya', [ItemController::class, 'newB2b'])->name('products.new-b2b');
Route::get('/produkti-b2b/novi-predlozheniya/stranitsa/{page}', [ItemController::class, 'newB2b'])->name('products.new-b2b.page');

Route::get('/produkti-b2b/special', [ItemController::class, 'specialB2b'])->name('products.special-b2b');
Route::get('/produkti-b2b/special/stranitsa/{page}', [ItemController::class, 'specialB2b'])->name('products.special-b2b.page');

Route::get('/produkti-b2b/stock-again', [ItemController::class, 'stockAgain'])->name('products.stock-again');
Route::get('/produkti-b2b/stock-again/stranitsa/{page}', [ItemController::class, 'stockAgain'])->name('products.stock-again.page');

Route::get('/tarsene/{query}', [ItemController::class, 'search'])->name('items.search');
Route::get('/tarsene/{query}/stranitsa/{page}', [ItemController::class, 'search'])->name('items.search.page');

Route::post('/orders/fast', [OrderController::class, 'fast'])->name('orders.fast');
Route::get('/orders/fast/success/{item_id}', [OrderController::class, 'success'])->name('orders.fast_success');
Route::post('/items/question/{item}', [ItemController::class, 'sendQuestion'])->name('items.send-question');

Route::get('/items-xml', [ItemXmlController::class, 'index']);
Route::post('/guaranty-store', [GuarantyController::class, 'store'])->name('guaranty.store');
Route::get('/carmedia-data', [CarmediaController::class, 'index'])->name('carmedia.data');
Route::get('/get-tbi-price/{price}', [ItemController::class, 'getTbiMinPrice']);

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'store'])->name('login.store');
    Route::get('/', [AdminHomeController::class, 'index'])->name('home');
    Route::get('/export/b2c-customers', [\App\Http\Controllers\B2cCustomerExportController::class, 'download'])->name('b2c-customers.export.download');

    Route::post('/store-media', [WysiwygMediaController::class, 'store'])->name('wysiwyg-media.store');

    Route::get('/change-password', [ChangePasswordController::class, 'editPassword'])->name('edit_password');
    Route::put('/update-password', [ChangePasswordController::class, 'changePassword'])->name('change_password');

    Route::post('statistics/get-sells', [AdminStatisticController::class, 'getSells'])->name('getSellsData');
    Route::post('statistics/old-vs-new', [AdminStatisticController::class, 'oldVsNewUsers'])->name('old_vs_new_users');
    Route::post('statistics/setDates', [AdminStatisticController::class, 'setDates'])->name('statistics.setDates');
    Route::resource('statistics', AdminStatisticController::class)->middleware(['admin', 'marketing']);

    Route::post('/orders/{order}/send', [AdminOrderController::class, 'send'])->name('orders.send');

    Route::middleware(['shop'])->group(function () {
        Route::get('products/url', [AdminProductController::class, 'getUrl'])->name('getSlug');
        Route::get('categories/url', [AdminCategoryController::class, 'getUrl'])->name('getCategoryUrl');
        Route::get('manufacturer/url', [AdminManufacturerController::class, 'getUrl'])->name('getManufacturerUrl');
        Route::get('get-categories/{id}', [AdminCategoryController::class, 'getCategories'])->name('getCategories');
        Route::get('get-subcategories/{id}', [AdminCategoryController::class, 'getSubcategories']);
        Route::get('categories-sorting', [AdminCategoryController::class, 'categoriesSorting'])->name('categories.sorting');
        Route::put('/save-categories-order', [AdminCategoryController::class, 'updateCategoriesOrder'])->name('categories.update-order');
        Route::get('/categories-new-products-sync/{category}', [AdminCategoryController::class, 'syncNewProducts'])->name('categories.sync-new-products');
        Route::get('products/seod', [AdminProductController::class, 'generateSeoDescription'])->name('generateSeoDescription');
        Route::get('categories/seod', [AdminCategoryController::class, 'generateSeoDescription'])->name('generateCategorySeoDescription');
        Route::put('products/{item:id}/price', [AdminProductController::class, 'updatePrice'])->name('products.update-price');
        Route::put('products/{item:id}/promo', [AdminProductController::class, 'updatePromo'])->name('products.update-promo');
        Route::put('products/{item:id}/quantity', [AdminProductController::class, 'updateQuantity'])->name('products.update-quantity');
        Route::put('/products-mass/update', [AdminProductMassUpdateController::class, 'update'])->name('products-mass.update');
        Route::put('/products-mass/remove-promo', [AdminProductMassUpdateController::class, 'removePromo'])->name('products-mass.remove-promo');
        Route::put('/products-mass/remove', [AdminProductMassUpdateController::class, 'remove'])->name('products-mass.remove');
        Route::post('/products-mass/clone', [AdminProductMassUpdateController::class, 'clone'])->name('products-mass.clone');
        Route::post('/products-mass/emag-send', [AdminProductMassUpdateController::class, 'emagSend'])->name('products-mass.emag.send');
        Route::post('/products/create/color', [AdminProductController::class, 'storeColor'])->name('store.color');
        Route::post('/products/media', [DropzoneImageController::class, 'store'])->name('store.dropzone');
        Route::post('/products/b2b/media', [DropzoneImageController::class, 'storeB2b'])->name('store.dropzone_b2b');
        Route::delete('/products/media/delete/{image}', [AdminProductController::class, 'deleteMedia'])->name('delete.media');
        Route::delete('/products/media/b2b/delete/{image}', [AdminProductController::class, 'deleteMediaB2b'])->name('delete.mediaB2b');

        Route::get('/products/getProducts/json', [AdminProductController::class, 'getProducts'])->name("getProducts.json");
        Route::get('/products/getBrands/json', [AdminProductController::class, 'getBrands'])->name("getBrands.json");
        Route::get('/products/getModels/json', [AdminProductController::class, 'getModels'])->name("getModels.json");
        Route::get('/products/getYears/json', [AdminProductController::class, 'getYears'])->name("getYears.json");

        Route::delete('product/variation/delete/{variation}', [AdminProductController::class, 'deletevariations'])->name('products.variations_delete');
        Route::post('products/media-sort/{image}', [AdminProductController::class, 'setMediaSort'])->name('setMediaSort');
        Route::post('products/media-alt/{image}', [AdminProductController::class, 'setMediaAlt'])->name('setAlt');
        Route::post('products/media-b2b-alt/{image}', [AdminProductController::class, 'setB2bMediaAlt'])->name('setB2bAlt');
        Route::post('products/b2b-media-sort/{image}', [AdminProductController::class, 'setB2bMediaSort'])->name('setB2bMediaSort');
        Route::post('products/note/{item_id}', [AdminProductController::class, 'setNote'])->name('product_note');
        Route::get('products/clone/{product}', [AdminProductController::class, 'clone'])->name('item_clone');
        Route::post('product/mark-as-new/{item}', [AdminProductController::class, 'markAsNew'])->name('mark_as_new');
        Route::post('product/unmark-as-new/{item}', [AdminProductController::class, 'unmarkAsNew'])->name('unmark_as_new');
        Route::get('products-sorting', [AdminProductController::class, 'productsSorting'])->name('products.sorting');
        Route::get('get-categories-products/{id}', [AdminProductController::class, 'getCategoriesProducts'])->name('get-categories-products');
        Route::put('/save-products-order', [AdminProductController::class, 'updateProductsOrder'])->name('products.update-order');

        Route::get('/product-url/validation', [AdminProductController::class, 'isValidUrl'])->name('product.is-valid');
        Route::resource('products', AdminProductController::class);

        Route::resource('categories', AdminCategoryController::class);
        Route::resource('category_types', AdminCategoryTypeController::class);
        // Route::delete('orders/cancell/{order}', [AdminOrderController::class, 'cancellOrder'])->name('orders.cancell');
        Route::delete('orders/remove-item/{item}', [AdminOrderController::class, 'removeItemFromOrder'])->name('orders.remove');

        Route::get('fast_orders/create_fast_order/{fast_order}', [AdminOrderController::class, 'createFromFastOrder'])->name('fast_orders.create');
        Route::post('fast_orders/admin_note/{order}', [AdminFastOrderController::class, 'storeNote'])->name('fast_orders.admin_note');
        Route::resource('fast_orders', AdminFastOrderController::class)->except('create');
        Route::post('orders/add-item/{order}/{item}', [AdminOrderController::class, 'addItemToOrder'])->name('orders.add');
        Route::get('orders/items/{order_number}', [AdminOrderController::class, 'getJsonOrderItems'])->name('orders.jsonItems');
        Route::post('orders/item-quantity-update', [AdminOrderController::class, 'quantityUpdate'])->name('orders.item-quantity-update');
        Route::post('orders/user-edit/', [AdminOrderController::class, 'userEditStore'])->name('orders.user_edit');
        Route::put('orders/status-change/{order}', [AdminOrderController::class, 'changeStatus'])->name('changeStatus');
        Route::put('orders/note/{order}', [AdminOrderController::class, 'setNote'])->name('submit_note');
        Route::put('orders/invoice/{order}', [AdminOrderController::class, 'addInvoice'])->name('addInvoice');
        Route::put('/orders-mass/remove-order', [AdminOrderMassUpdateController::class, 'removeOrder'])->name('orders-mass.remove');
        Route::put('/orders-mass/update', [AdminOrderMassUpdateController::class, 'update'])->name('orders-mass.update');
        //Route::post('orders/waybill-store/', [AdminOrderController::class, 'waybillStore'])->name('orders.waybill-store');
        Route::put('/categories-mass/remove', [AdminCategoryMassUpdateController::class, 'remove'])->name('categories-mass.remove');
        Route::put('/categories-mass/update', [AdminCategoryMassUpdateController::class, 'update'])->name('categories-mass.update');
        Route::put('/categories-mass/remove-promo', [AdminCategoryMassUpdateController::class, 'promoRemove'])->name('categories-mass.promo-remove');

        Route::post('linsonmoto-categories/update', [LinsonmotoController::class, 'update'])->name('linsonmoto-categories.update');

        Route::post('/run-linsonmoto-import', function () {
            LinsonmotoImportJob::dispatch();
            return redirect()->back()->with('success', 'Командата е стартирана.');
        })->name('import-linsonmoto-products');

        Route::resource('linsonmoto-categories', LinsonmotoController::class)->except('update');
        Route::resource('linsonmoto-products', LinsonmotoProductsController::class);


        Route::get('orders/index/{fast_order?}', [AdminOrderController::class, "index"])->name('orders.index');
        Route::get('/orders/{order}/waybill', [OrderWaybillController::class, 'show'])->name('order-waybills.show');
        Route::post('/orders/{order}/waybill', [OrderWaybillController::class, 'store'])->name('order-waybills.store');
        Route::post('/orders/{order}/waybill-mail', [OrderWaybillController::class, 'sendMail'])->name('order-waybills.send-mail');
        Route::post('orders/econt-delivery-price/{order?}', [OrderWaybillController::class, 'getEcontDeliveryPrice'])->name('getEcontDeliveryPrice');
        Route::post('orders/speedy-delivery-price/{order?}', [OrderWaybillController::class, 'getSpeedyDeliveryPrice'])->name('getSpeedyDeliveryPrice');
        Route::post('/orders/{order}/waybill-delete', [OrderWaybillController::class, 'destroy'])->name('label_delete');
        Route::post('/orders/store/{order}', [AdminOrderController::class, 'store'])->name('orders.store');
        Route::resource('orders', AdminOrderController::class)->except('cancell', 'store', 'index');

        Route::get('/profil/porachki/{order}/iztegli/', [ProfileOrderController::class, 'downloadPdf'])->name('orders.pdf');
        Route::get('/profil/porachki/{order}/stock_bill/', [ProfileOrderController::class, 'downloadStockBill'])->name('profile.orders.stock_bill');
        Route::post('orders/add-discount/{order}', [AdminOrderController::class, 'addDiscount'])->name('orders.addDiscount');
        Route::get('products/get-colors/{item}', [AdminProductController::class, 'getProductVariations'])->name('products.colors');
        Route::get('products/get-sizes/{item}', [AdminProductController::class, 'getProductSizes'])->name('products.sizes');
        Route::get('products/get-customs/{item}', [AdminProductController::class, 'getProductCustoms'])->name('products.customs');

        Route::resource('manufacturers', AdminManufacturerController::class);
        Route::put('/manufacturers-mass/remove', [AdminManufacturerController::class, 'remove'])->name('manufacturers-mass.remove');
        Route::put('/manufacturers-mass/promocode', [AdminManufacturerController::class, 'addPromocode'])->name('manufacturers-mass.promocode');
        Route::post('update-lock-time/{order}', [AdminOrderController::class, 'updateLockTime'])->name('update-lock-time');
        Route::post('printOrderDocument/{order}', [AdminOrderController::class, 'printOrderDocument'])->name('print-order');
        Route::resource('brands', AdminBrandController::class);
        Route::resource('brand-model', AdminBrandModelController::class);
        Route::resource('model-year', AdminModelYearController::class);
        Route::resource('returns', AdminGuarantyController::class);

        Route::get('/black-friday/edit', [AdminBlackFridayController::class, 'edit'])->name('black-friday.edit');
        Route::put('/black-friday/{black_friday}', [AdminBlackFridayController::class, 'update'])->name('black-friday.update');

        Route::get('free-delivery/products', [AdminFreeDeliveryController::class, 'productsIndex'])->name('free-delivery.products');
        Route::post('free-delivery/search', [AdminFreeDeliveryController::class, 'productSearch'])->name('free-delivery.product-search');
        Route::post('free-delivery/product-add', [AdminFreeDeliveryController::class, 'productAdd'])->name('free-delivery.product-add');
        Route::delete('free-delivery/product-remove/{free_delivery}', [AdminFreeDeliveryController::class, 'destroy'])->name('free-delivery.remove');

        Route::get('free-delivery/categories', [AdminFreeDeliveryController::class, 'categoriesIndex'])->name('free-delivery.categories');
        Route::post('free-delivery/category-search', [AdminFreeDeliveryController::class, 'categorySearch'])->name('free-delivery.category-search');
        Route::post('free-delivery/category-add', [AdminFreeDeliveryController::class, 'categoryAdd'])->name('free-delivery.category-add');

        Route::get('free-delivery/manufacturers', [AdminFreeDeliveryController::class, 'manufacturerIndex'])->name('free-delivery.manufacturers');
        Route::get('free-delivery/cart-value', [AdminFreeDeliveryController::class, 'cartValueIndex'])->name('free-delivery.cart-value');
        Route::post('free-delivery/manufacturer-search', [AdminFreeDeliveryController::class, 'manufacturerSearch'])->name('free-delivery.manufacturer-search');
        Route::post('free-delivery/manufacturer-add', [AdminFreeDeliveryController::class, 'manufacturerAdd'])->name('free-delivery.manufacturer-add');
        Route::post('free-delivery/store/cart-value', [AdminFreeDeliveryController::class, 'cartValueStore'])->name('free-delivery.store.cart-value');

        Route::resource('free-delivery', AdminFreeDeliveryController::class)->except('destroy');
        Route::resource('statuses', AdminStatusController::class);
    });

    Route::middleware(['marketing'])->group(function () {
        Route::resource('discounts', AdminDiscountController::class);
        Route::delete('quantity-discounts-delete/{item}', [AdminQuantityDiscountController::class, 'destroy'])->name('quantity-discounts.destroy');
        Route::get('quantity-discounts-edit/{item}', [AdminQuantityDiscountController::class, 'edit'])->name('quantity-discounts.edit');
        Route::put('quantity-discounts-update/{item}', [AdminQuantityDiscountController::class, 'update'])->name('quantity-discounts.update');
        Route::resource('quantity-discounts', AdminQuantityDiscountController::class)->except(['destroy', 'edit', 'update']);
        Route::resource('banners', AdminBannerController::class);
        Route::resource('product-sliders', AdminProductSliderController::class);
        Route::resource('sliders', AdminSliderController::class);
        Route::post('slider-settings/update', [SliderSettingController::class, 'update'])->name('slider-settings.update');
        Route::resource('messages', AdminMessageController::class);
    });

    Route::middleware(['content'])->group(function () {
        Route::get('getUrl', [AdminHiddenPageController::class, 'getUrl'])->name('get_page_url');
        Route::resource('blog-posts', AdminBlogController::class);
        Route::resource('pages', AdminPageController::class);
        Route::resource('hidden-pages', AdminHiddenPageController::class);
        Route::resource('faqs', AdminFaqController::class);
        Route::resource('redirects', AdminRedirectController::class);
    });

    Route::middleware(['user'])->group(function () {
        Route::resource('admins', AdminUserController::class);
        Route::resource('customers', CustomerController::class);
    });
});

Route::get('black-friday', [BlackFridayController::class, 'index'])->name('black-friday');
Route::get('/{type}', [ItemController::class, 'showFromType'])->where('type', implode('|', config('website.types')))->name('types.show');
Route::get('/{type}/stranitsa/{page}', [ItemController::class, 'showFromType'])->where('type', implode('|', config('website.types')))->name('types.show.page');
Route::group(['prefix' => TypesHelper::setType()], function () {
    Route::get('/{category}', [CategoryController::class, 'show'])->where('category', '^(?!pr-)[^\/]*')->name('categories.show');
    Route::get('/{category}/stranitsa/{page}', [CategoryController::class, 'show'])->where('category', '^(?!pr-)[^\/]*')->name('categories.show.page');

    /**
     * Smart filters
     */
    // Manufacturer
    Route::get('/{category}/{manufacturer}', [CategoryController::class, 'showManufacturerFiltered'])->where('category', implode('|', config('smart-filters.manufacturer')))->name('categories.show.manufacturer-filter');
    Route::get('/{category}/{manufacturer}/stranitsa/{page}', [CategoryController::class, 'showManufacturerFiltered'])->where('category', implode('|', config('smart-filters.manufacturer')))->name('categories.show.manufacturer-filter.page');

    // Brand
    Route::get('/{category}/{brand}', [CategoryController::class, 'showBrandFiltered'])->where('category', implode('|', config('smart-filters.brand')))->name('categories.show.brand-filter');
    Route::get('/{category}/{brand}/stranitsa/{page}', [CategoryController::class, 'showBrandFiltered'])->where('category', implode('|', config('smart-filters.brand')))->name('categories.show.brand-filter.page');

    // Manufacturer and brand
    Route::get('/{category}/{manufacturer}/{brand?}', [CategoryController::class, 'showManufacturerBrandFilter'])->where('category', implode('|', config('smart-filters.manufacturer-brand')))->name('categories.show.manufacturer-brand');
    Route::get('/{category}/{manufacturer}/stranitsa/{page}', [CategoryController::class, 'showManufacturerBrandFilter'])->where('category', implode('|', config('smart-filters.manufacturer-brand')))->name('categories.show.manufacturer.page');
    Route::get('/{category}/{manufacturer}/{brand}/stranitsa/{page}', [CategoryController::class, 'showManufacturerBrandFilter'])->where('category', implode('|', config('smart-filters.manufacturer-brand')))->name('categories.show.manufacturer-brand.page');

    // Brand and viskozitet
    Route::get('/{category}/{brand_slug}/{viskozitet?}', [CategoryController::class, 'showBrandViskoFilter'])->where('category', implode('|', config('smart-filters.brand-visko')))->name('categories.show.brand-visko');
    Route::get('/{category}/{brand_slug}/stranitsa/{page}', [CategoryController::class, 'showBrandViskoFilter'])->where('category', implode('|', config('smart-filters.brand-visko')))->name('categories.show.brand.page');
    Route::get('/{category}/{brand_slug}/{viskozitet}/stranitsa/{page}', [CategoryController::class, 'showBrandViskoFilter'])->where('category', implode('|', config('smart-filters.brand-visko')))->name('categories.show.brand-visko.page');

    // Size
    Route::get('/{category}/{size}', [CategoryController::class, 'showSizeFiltered'])->where('category', implode('|', config('smart-filters.size')))->name('categories.show.size-filter');
    Route::get('/{category}/{size}/stranitsa/{page}', [CategoryController::class, 'showSizeFiltered'])->where('category', implode('|', config('smart-filters.size')))->name('categories.show.size-filter.page');

    // Type
    Route::get('/{category}/{type}', [CategoryController::class, 'showTypeFiltered'])->where('category', implode('|', config('smart-filters.type')))->name('categories.show.type-filter');
    Route::get('/{category}/{type}/stranitsa/{page}', [CategoryController::class, 'showTypeFiltered'])->where('category', implode('|', config('smart-filters.type')))->name('categories.show.type-filter.page');

    // Kind
    Route::get('/{category}/{kind}', [CategoryController::class, 'showKindFiltered'])->where('category', implode('|', config('smart-filters.kind')))->name('categories.show.kind-filter');
    Route::get('/{category}/{kind}/stranitsa/{page}', [CategoryController::class, 'showKindFiltered'])->where('category', implode('|', config('smart-filters.kind')))->name('categories.show.kind-filter.page');
});

Route::get('/{item}', [ItemController::class, 'show'])->where('item', 'pr-[^\/]*')->name('items.show');

Route::name('data.')->prefix('data')->group(function () {
    Route::name('select2.')->prefix('select2')->group(function () {
        Route::post('/brands', [BrandController::class, 'getSelectBrands'])->name('brands');
        Route::post('/models', [BrandController::class, 'getSelectModels'])->name('models');
        Route::post('/years', [BrandController::class, 'getSelectModelYears'])->name('years');
    });

    Route::get('/items/{query}', [DataItemController::class, 'search']);
    Route::get('/brands', [BrandController::class, 'getBrands']);
    Route::get('/brands/{brand}/models', [BrandController::class, 'getModels']);
    Route::get('/models/{brand_model}/years', [BrandController::class, 'getYears']);
    Route::post('/orders/datatable', [AdminOrderController::class, 'getDatatable'])->name('orders.datatable');
    Route::post('/orders/edit/datatable', [AdminOrderController::class, 'getEditDatatable'])->name('orders.editDatatable');
    Route::post('/orders/add/datatable', [AdminOrderController::class, 'getAddItemsDatatable'])->name('orders.addDatatable');
    Route::post('/fast_orders/datatable', [AdminFastOrderController::class, 'getDatatable'])->name('fast_orders.datatable');
    Route::post('/products/datatable', [AdminProductController::class, 'getDatatable'])->name('products.datatable');
    Route::post('/categories/datatable', [AdminCategoryController::class, 'getDatatable'])->name('categories.datatable');
    Route::post('/category_types/datatable', [AdminCategoryTypeController::class, 'getDatatable'])->name('category_types.datatable');
    Route::post('/banners', [AdminBannerController::class, 'getDatatable'])->name('banners.datatable');
    Route::post('/sliders', [AdminSliderController::class, 'getDatatable'])->name('sliders.datatable');
    Route::post('/product-sliders', [AdminProductSliderController::class, 'getDatatable'])->name('product-sliders.datatable');
    Route::post('/products', [AdminProductController::class, 'getSelectData'])->name('products.select-data');
    Route::post('/discounts', [AdminDiscountController::class, 'getDatatable'])->name('discounts.datatable');
    Route::post('/quantity-discounts', [AdminQuantityDiscountController::class, 'getDatatable'])->name('quantity-discounts.datatable');
    Route::post('/manufacturers', [AdminManufacturerController::class, 'getDatatable'])->name('manufacturers.datatable');
    Route::post('/brands', [AdminBrandController::class, 'getDatatable'])->name('brands.datatable');
    Route::post('/blogs', [AdminBlogController::class, 'getDatatable'])->name('blog-posts.datatable');
    Route::post('/pages/datatble', [AdminPageController::class, 'getDatatable'])->name('pages.datatable');
    Route::post('/hidden-pages/datatble', [AdminHiddenPageController::class, 'getDatatable'])->name('hidden_pages.datatable');
    Route::post('/faqs/datatble', [AdminFaqController::class, 'getDatatable'])->name('faqs.datatable');
    Route::post('/brand-model/datatble', [AdminBrandModelController::class, 'getDatatable'])->name('brand-model.datatable');
    Route::post('/model-year/datatable', [AdminModelYearController::class, 'getDatatable'])->name('model-year.datatable');
    Route::post('/statistics/datatable/top-products', [AdminStatisticController::class, 'getTopProductsDatatable'])->name('statistics.top_products');
    Route::post('/statistics/datatable/top-locations', [AdminStatisticController::class, 'getTopLocations'])->name('statistics.top_locations');
    Route::post('/admins/datatable', [AdminUserController::class, 'getDatatable'])->name('admins.datatable');
    Route::post('/customers/datatable', [CustomerController::class, 'getDatatable'])->name('customers.datatable');
    Route::post('/messages/datatable', [AdminMessageController::class, 'getDatatable'])->name('messages.datatable');
    Route::post('returns/datatable', [AdminGuarantyController::class, 'getDatatable'])->name('returns.datatable');

    Route::post('free-delivery/products', [AdminFreeDeliveryController::class, 'getProductsDatatable'])->name('free-delivery.products');
    Route::post('free-delivery/categories', [AdminFreeDeliveryController::class, 'getCategoriesDatatable'])->name('free-delivery.categories');
    Route::post('free-delivery/manufacturers', [AdminFreeDeliveryController::class, 'getManufacturersDatatable'])->name('free-delivery.manufacturers');

    Route::post('linsonmoto-categories', [LinsonmotoController::class, 'getDatatable'])->name('linsonmoto-categories.datatable');
    Route::post('linsonmoto-products', [LinsonmotoProductsController::class, 'getDatatable'])->name('linsonmoto-products.datatable');
    Route::post('statuses/datatable', [AdminStatusController::class, 'getDatatable'])->name('statuses.datatable');
    Route::post('redirects/datatable', [AdminRedirectController::class, 'getDatatable'])->name('redirects.datatable');
    // Route::post('/speedy/cities', [SpeedyController::class, 'cities'])->name('speedy.cities');
    // Route::post('/speedy/streets', [SpeedyController::class, 'streets'])->name('speedy.streets');
    // Route::post('/speedy/offices', [SpeedyController::class, 'offices'])->name('speedy.offices');
    // Route::post('/speedy/delivery', [SpeedyController::class, 'calculateDelivery'])->name('speedy.delivery');
    //
    // Route::post('/econt/cities', [EcontController::class, 'cities'])->name('econt.cities');
    // Route::post('/econt/streets', [EcontController::class, 'streets'])->name('econt.streets');
    // Route::post('/econt/offices', [EcontController::class, 'offices'])->name('econt.offices');
    // Route::post('/econt/delivery', [EcontController::class, 'calculateDelivery'])->name('econt.delivery');

    //API
});

//API Routes
require __DIR__ . '/api.php';

//Redirects
require __DIR__ . '/redirects.php';
