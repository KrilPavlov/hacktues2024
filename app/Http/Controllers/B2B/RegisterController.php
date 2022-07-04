<?php

namespace App\Http\Controllers\B2B;

use App\Http\Controllers\Controller;
use App\Models\RegisterRequest;
use App\Http\Requests\B2B\RegisterRequest as B2bRegisterRequest;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function register(B2bRegisterRequest $request)
    {
        dd($request->all());

        $regRequest = new RegisterRequest;
        $regRequest->name = $request->first_name;
        $regRequest->surname = $request->last_name;
        $regRequest->phone = $request->phone;
        $regRequest->mail = $request->email;
        $regRequest->company = $request->company;
        $regRequest->vat = $request->vat;
        $regRequest->date = time();
        $regRequest->save();

        return redirect()->back()->with(['success', 'Успешно изпращане на заявка за регистрация']);
    }
}
