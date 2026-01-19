<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\NewUserCreateNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        return view('admin.customers.index');
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate(
            [
                'name' => 'required|string|min:3|max:255',
                'surname' => 'required|string|min:3|max:255',
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:150',
                    Rule::unique('users', 'email')->where(function ($query) {
                        return $query->whereNull('deleted_at');
                    })
                ],
                'phone' => 'required|string|min:9|max:13',
                'password' => 'required|string|min:8|confirmed'

            ],
            [
                'name.required' => 'Полето за име е празно.',
                'name.min' => 'Името е твърде късо.',
                'surname.required' => 'Полето за фамилия е празно.',
                'surname.min' => 'Фамилията е твърде къса.',
                'email.required' => 'Полето за email е празно.',
                'email.min' => 'Имейлът е твърде къс.',
                'phone.required' => 'Полето за тел. номер е празно.',
                'phone.min' => 'Тел. номер е твърде къс.',
                'phone.max' => 'Тел. номер е твърде дълъг.',
                'password.required' => 'Полето за парола е празно.',
                'password.min' => 'Паролата трябва да бъде от поне 8 символа.',
                'password.confirmed' => 'Паролите не съвпадат.'
            ]
        );

        $customer = new User;
        $customer->name = $request->name;
        $customer->surname = $request->surname;
        $customer->phone = $request->phone;
        $customer->email = $request->email;
        $customer->password = md5($request->email . md5($request->password));
        $customer->discount = $request->percentage;
        $customer->save();
        $data['email'] = $request->email;
        $data['password'] = $request->password;
        try {
            Notification::route('mail', $request->email)->notify(new NewUserCreateNotification($data));
        } catch (\Exception $e) {
            Log::error('Грешка при изпращане на email: ' . $e->getMessage(), ['exception' => $e]);
            return redirect()->route('admin.customers.index')->with('error', 'Успешно създадохте профил на клиент. Поради грешка с изпращането, имейл не е изпратен към клиента.');
        }

        return redirect()->route('admin.customers.index')->with('success', 'Успешно създадохте профил на клиент. Изпратено е имейл са данните за вход.');
    }

    public function edit(User $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, User $customer)
    {
        if ($customer) {
            $customer->discount = $request->percentage;
            $customer->save();
            
            $customer->brandDiscount()->detach();
            if ($request->filled('brands')) {
                $brands = $request->brands;
                $this->attachBrandDiscount($brands, $customer);
            }
            return redirect()->route('admin.customers.index')->with('success', 'Промените бяха запазени.');
        }
        return redirect()->route('admin.customers.index')->with('error', 'Потребителят не е открит!');
    }
    private function attachBrandDiscount($brands, $customer)
    {
        foreach ($brands as $brand) {
            if (isset($brand['brand_id']) && isset($brand['discount'])) {
                $customer->brandDiscount()->attach($brand['brand_id'], ['discount' => $brand['discount']]);
            }
        }
    }

    public function destroy(User $customer)
    {
        if ($customer) {
            $customer->delete();
            return response()->json(['success' => true, 'message' => "Потребителят беше изтрит."]);
        }
        return response()->json(['success' => false, 'message' => "Потребителят не е открит."]);
    }
    public function getDatatable(Request $request)
    {
        $customers = User::where('admin', 0)
            ->when($request->input('b2b') == '1', function ($query) {
                return $query->where('wholesale', 1);
            }, function ($query) {
                return $query->where(function ($q) {
                    $q->where('wholesale', 0)->orWhereNull('wholesale');
                });
            })
            ->when($request->filled('name'), function ($query) use ($request) {
                return $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->input('name') . '%')
                        ->orWhere('email', 'like', '%' . $request->input('name') . '%')
                        ->orWhere('phone', 'like', '%' . $request->input('name') . '%');
                });
            })
            ->withCount('orders');

        return DataTables::of($customers)
            ->addIndexColumn()
            ->addColumn('name', function ($customer) {
                return $customer->name . " " . $customer->surname;
            })
            ->addColumn('phone', function ($customer) {
                return $customer->phone;
            })
            ->addColumn('email', function ($customer) {
                return $customer->email;
            })
            ->addColumn('orders', function ($customer) {
                return $customer->orders_count;
            })
            ->addColumn('action', function ($customer) {
                $editRoute = route('admin.customers.edit', $customer);
                $deleteRoute = route('admin.customers.destroy', $customer);
                $loginAsRoute = route('admin.customers.login-as', $customer);
                $rowId = 'customer-' . $customer->id;
                return view('admin.customers.partials.datatable-actions', compact('editRoute', 'rowId', 'deleteRoute', 'loginAsRoute'));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Влизане като клиент (B2C или B2B) и пренасочване към съответния сайт.
     */
    public function loginAs(User $customer)
    {
        if ($customer->admin) {
            return redirect()->route('admin.customers.index')->with('error', 'Не можете да влезете като администратор.');
        }

        \Illuminate\Support\Facades\Auth::logout();
        \Illuminate\Support\Facades\Auth::login($customer);

        if ($customer->isB2b()) {
            \Illuminate\Support\Facades\Session::put('b2b-login', true);
            $url = config('b2b.url') ?: ('https://' . config('b2b.domain') . '/');
            return redirect()->away($url);
        }

        return redirect()->route('home');
    }
}
