<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    public function resetPassword(Request $request)
    {
        $user = User::where('email', $request->password)->first();

        if (!$user) {
            throw new \Exception('User not found');
        }

        // TODO send notification about the password
//        $user->notify(new ResetPasswordNotification());
    }
}
