<?php

namespace App\Http\Controllers;

use App\Events\NewSubscriberToNewsletter;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class NewsletterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except('store');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mail' => 'required|string|email|max:255',
        ]);

        if ($validator->fails()) {
            return 'error 1';
        }

        $newsletter = Newsletter::where('email', $request->mail)->first();

        if ($newsletter) {
            if ($newsletter->active == 0) {
                $newsletter->active = 1;
                $newsletter->save();

                return 'success';
            } else {
                return 'duplicate';
            }
        }

        $newsletter = new Newsletter;
        $newsletter->email = $request->mail;
        $newsletter->active = 1;
        $newsletter->save();

        NewSubscriberToNewsletter::dispatch($newsletter);

        return 'success';
    }

    public function edit()
    {
        $newsletter = Newsletter::where('email', Auth::user()->email)->first();

        if (!$newsletter) {
            $newsletter = new Newsletter;
            $newsletter->email = Auth::user()->email;
            $newsletter->active = 0;
            $newsletter->save();

            NewSubscriberToNewsletter::dispatch($newsletter);
        }

        return view('auth.bulletin', compact("newsletter"));
    }

    public function update(Request $request)
    {
        $value = 0;

        if ($request->check1 && $request->check2 && $request->check3) {
            $value = 1;
        } else if ($request->check1 && $request->check2) {
            $value = 2;
        } else if ($request->check1 && $request->check3) {
            $value = 3;
        } else if ($request->check2 && $request->check3) {
            $value = 4;
        } else if ($request->check1) {
            $value = 5;
        } else if ($request->check2) {
            $value = 6;
        } else if ($request->check3) {
            $value = 7;
        }

        $newsletter = Newsletter::where('email', Auth::user()->email)->first();

        if (!$newsletter) {
            $newsletter = new Newsletter;
            $newsletter->email = Auth::user()->email;
            NewSubscriberToNewsletter::dispatch($newsletter);
        }

        $newsletter->active = $value;
        $newsletter->save();

        if ($request->ajax()) {
            return 'success';
        }

        return redirect()->back()->with('success', 'Успешно редактиране!');
    }
}
