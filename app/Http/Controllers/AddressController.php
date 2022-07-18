<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAddressRequest;
use App\Models\Country;
use App\Models\State;
use App\Models\UserBilling;
use App\Models\UserShipping;
use Illuminate\Http\Request;
use Auth;

class AddressController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $states = State::where('country', 1)->orderBy('name')->get();

        $shippings = Auth::user()->shippings;
        $billings = Auth::user()->billings;

        if (isB2b()) {
            $countries = Country::all();
            return view('auth.address-b2b', compact("states", "shippings", "billings", "countries"));
        }

        return view('auth.address', compact("states", "shippings", "billings"));
    }

    public function store(Request $request)
    {
        if ($request->type == 1) {
            $address = new UserBilling;
            $address->company = $request->company;
            $address->vat = $request->vat;
        } else {
            $address = new UserShipping;
        }

        $address->userRelation()->associate(Auth::user());
        if ($request->country) {
            $address->country = $request->country;
        }
        $address->state = $request->state;
        $address->city = $request->city;
        $address->zip = $request->zip;
        $address->address = $request->address;
        $address->save();

        return redirect()->back()->with('success', 'Адресът беше добавен');
    }

    public function edit($type, $address)
    {
        $states = State::where('country', 1)->orderBy('name')->get();

        $shippings = Auth::user()->shippings;
        $billings = Auth::user()->billings;

        if ($type == 1) {
            $address = UserBilling::findOrFail($address);
        } else {
            $address = UserShipping::findOrFail($address);
        }

        if (isB2b()) {
            $countries = Country::all();
            return view('auth.address-b2b', compact("states", "shippings", "billings", "countries", "type", "address"));
        }

        return view('auth.address', compact("states", "shippings", "billings", "address", "type"));
    }

    public function update(Request $request, $type, $address)
    {
        if ($type == 1) {
            $address = UserBilling::findOrFail($address);
            $address->company = $request->company;
            $address->vat = $request->vat;
        } else {
            $address = UserShipping::findOrFail($address);
        }

        if ($request->country) {
            $address->country = $request->country;
        }
        $address->state = $request->state;
        $address->city = $request->city;
        $address->zip = $request->zip;
        $address->address = $request->address;
        $address->save();

        return redirect()->back()->with('success', 'Адресът беше редактиран');
    }

    public function destroy(Request $request, $type, $address)
    {
        if ($type == 1) {
            $address = UserBilling::findOrFail($address);
        } else {
            $address = UserShipping::findOrFail($address);
        }

        $address->delete();

        if ($request->ajax()) {
            return 'success';
        }

        return redirect()->back()->with('success', 'Адресът беше изтрит');
    }
}
