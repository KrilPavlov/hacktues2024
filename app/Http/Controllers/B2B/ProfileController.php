<?php

namespace App\Http\Controllers\B2B;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'b2b.auth']);
    }

    public function profile()
    {
        return view('auth.profile-b2b');
    }
}
