<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function sendPasswordResetLink(Request $request)
    {
        $user = User::where('email', $request->password)->first();

        if (!$user) {
            throw new \Exception('User not found');
        }

        // TODO send notification about the password
        /*$token = Str::random(20);
        $user->password_reset_token = $token;
        $user->save();
        $user->notify(new ResetPasswordNotification($token));*/
    }

    public function resetPasswordForm(Request $request)
    {
        if (!$request->hasValidSignature()) {
            abort(403);
        }

        $user_id = $request->user;
        $email = $request->email;
        $token = $request->token;

        return view('passwords.reset', compact("user_id", "email", "token"));
    }

    public function resetPassword(Request $request)
    {
        $user = User::where('id', $request->user_id);
    }
}
