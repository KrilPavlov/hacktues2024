<?php

use App\Http\Controllers\Api\CheckLockedOrderStatus;
use App\Http\Controllers\Api\LockOrderController;
use App\Http\Controllers\Api\UnlockOrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ItemController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group([
    'prefix' => 'api',
    'as' => 'api.'
], function () {
    Route::post('/get-qty/{item}', ItemController::class)->name('get-qty');
    Route::post('admin/orders/{order}/lock', LockOrderController::class)->name('admin.orders.lock');
    Route::post('admin/orders/{order}/unlock', UnlockOrderController::class)->name('admin.orders.unlock');
    Route::get('admin/orders/{order}/check-locked-status', CheckLockedOrderStatus::class)->name('admin.orders.check-locked-status');
});
