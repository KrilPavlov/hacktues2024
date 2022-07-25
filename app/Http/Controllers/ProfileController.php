<?php

namespace App\Http\Controllers;

use App\Http\Requests\Profile\UpdateProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (isB2b()) {
            return view('auth.profile-b2b');
        }

        return view('auth.profile');
    }

    public function personalInfo()
    {
        return view('auth.personal_info');
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = Auth::user();
        $user->name = $request->name;
        $user->surname = $request->surname;
        $user->phone = $request->phone;
        $user->save();

        return redirect()->back()->with('success', 'Профилът беше редактиран');
     }
}
