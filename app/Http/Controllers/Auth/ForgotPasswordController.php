<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function sendPasswordResetLink(Request $request)
    {
        if ($request->has('b2b') && $request->b2b) {
            $user = User::where('email', $request->mail)->where('wholesale', 1)->first();
        } else {
            $user = User::where('email', $request->mail)->first();
        }

        if (!$user) {
            if ($request->ajax()) {
                return 'false';
            }
        }

        // send notification about the password
        $token = Str::random(20);
        $user->password_reset_token = $token;
        $user->save();
        try {
            $user->notify(new ResetPasswordNotification($token));
        } catch (\Throwable $e) {
            Log::error('Failed to send password reset email', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);
        }

        if ($request->ajax()) {
            return 'success';
        }
        return redirect()->back();
    }

    public function resetPasswordForm(Request $request)
    {
        if (!$request->hasValidSignature()) {
            abort(403);
        }

        $user = $request->user;
        $email = $request->email;
        $token = $request->token;

        return view('passwords.reset', compact("user", "email", "token"));
    }

    public function resetPassword(Request $request)
    {
        $request->validate(['password' => 'required|string|min:3|max:150|confirmed']);

        $user = User::where('id', $request->user_id)->where('password_reset_token', $request->password_reset_token)->first();

        if (!$user) {
            throw new \Exception('User not found');
        }

        //        $user->password_reset_token = null;
        $user->password = md5($user->email . md5($request->password));
        $user->save();

        return redirect()->route('home')->with('success', 'Паролата беше променена успешно');
    }
}
