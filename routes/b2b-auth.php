<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\B2B\LoginController as B2bLoginController;
use App\Http\Controllers\B2B\RegisterController as B2bRegisterController;

Route::middleware('guest')->group(function () {
    Route::middleware('guest')->get('/b2b/login', function () {
        if ($b2bUrl = config('b2b.url')) {
            return redirect()->away($b2bUrl . '/login');
        }
        return view('auth.b2b.login');
    })->name('b2b.login');
    Route::middleware('guest')->get('/b2b/register', function () {
        return view('auth.b2b.register');
    })->name('b2b.register');
    Route::post('/b2b/login', [B2bLoginController::class, 'login'])->name('b2b.login.post');
    Route::post('/b2b/register', [B2bRegisterController::class, 'register'])->name('b2b.register');
});
