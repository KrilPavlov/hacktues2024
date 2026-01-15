<?php

use App\Http\Controllers\B2B\LoginController as B2bLoginController;

Route::redirect('/kumping-i-gradina/kumping-i-gradina', '/kumping-i-gradina', 301);

Route::middleware('guest')->get('/b2b/login', function () {
    if ($b2bUrl = config('b2b.url')) {
        return redirect()->away($b2bUrl . '/login');
    }
    return view('auth.b2b.login');
})->name('b2b.login');

Route::middleware('guest')->post('/b2b/login', [B2bLoginController::class, 'login'])->name('b2b.login.post');
