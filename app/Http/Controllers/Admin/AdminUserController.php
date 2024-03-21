<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminUserRequest;
use App\Models\c;
use App\Models\User;
use Illuminate\Http\Request;
use ResourceBundle;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;

class AdminUserController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.admins.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.admins.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(AdminUserRequest $request)
    {
        $admin_user = new User;
        $admin_user->name = $request->name;
        $admin_user->surname = $request->surname;
        $admin_user->email = $request->email;
        $admin_user->phone = $request->phone;
        if ($request->password) {
            $admin_user->password = md5($request->email . md5($request->password));
        }

        $admin_user->admin = 0;
        if (isset($request->isAdmin)) {
            $admin_user->admin = 1;
            $admin_user->setRole('admin');
        }
        $admin_user->save();
        $this->setPermissions($request, $admin_user);
        return redirect()->route('admin.admins.index')->with('success', 'Промените бяха запазени.');
    }

    /**
     * Display the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function show()
    {
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function edit(User $admin)
    {
        $user = $admin;
        return view('admin.admins.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function update(AdminUserRequest $request, $admin)
    {

        $admin_user = User::find($admin);
        if ($admin_user) {
            $admin_user->name = $request->name;
            $admin_user->surname = $request->surname;
            $admin_user->email = $request->email;
            $admin_user->phone = $request->phone;
            if ($request->password) {
                $admin_user->password = md5($request->email . md5($request->password));
            }

            if (!isset($request->isAdmin)) {
                if ($admin_user->roles->count()) {
                    $admin_user->roles()->detach(1);
                }
                $admin_user->admin = 0;
            } else {
                $admin_user->admin = 1;
                $admin_user->save();
                $admin_user->setRole('admin');
            }

            $admin_user->save();
            $this->setPermissions($request, $admin_user);
            return redirect()->route('admin.admins.index')->with('success', 'Промените бяха запазени.');
        }
        return redirect()->route('admin.admins.index')->with('error', 'Потребителят не е открит!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $admin)
    {
        if ($admin) {
            $admin->permissions()->detach();
            $admin->roles()->detach();
            $admin->delete();
            return response()->json(['success' => true, 'message' => "Потребителят беше изтрит."]);
        }
        return response()->json(['success' => false, 'message' => "Потребителят не е открит."]);
    }

    public function getDatatable(Request $request)
    {
        $alias = 'admin';
        $admins = User::whereHas('roles', function ($query) use ($alias) {
            $query->where('alias', 'admin');
        })->orWhere('admin', 1)
            ->orderBy('id', 'desc')->get();

        return DataTables::of($admins)
            ->addIndexColumn()
            ->addColumn('name', function ($admin) {
                return $admin->name . " " . $admin->surname;
            })
            ->addColumn('phone', function ($admin) {
                return $admin->phone;
            })
            ->addColumn('email', function ($admin) {
                return $admin->email;
            })
            ->addColumn('action', function ($admin) {
                $editRoute = route('admin.admins.edit', $admin);
                $deleteRoute = route('admin.admins.destroy', $admin);
                $rowId = 'admin-' . $admin->id;
                return view('components.admin.datatables.actions', compact("editRoute", "rowId", "deleteRoute"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function setPermissions($request, $user)
    {
        $user->permissions()->detach();
        foreach ($request->permissions as $permission) {
            $user->setPermission($permission);
        }
    }
}
