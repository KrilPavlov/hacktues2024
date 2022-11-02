<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\ChangePasswordRequest;

class ChangePasswordController extends Controller
{
    public function editPassword()
    {
        return view('admin.edit-password');
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        if (Hash::check($request->current_password, Auth::user()->password)) {
            Auth::user()->password = bcrypt($request->new_password);
            Auth::user()->save();

            return redirect()->back()->with('success', __('Паролата е сменена успешно'));
        }
        return redirect()->back()->with('error', __('Нещо се обърка! Паролата не беше сменена'));
    }
}
