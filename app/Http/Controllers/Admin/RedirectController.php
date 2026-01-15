<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Redirect;
use Illuminate\Http\Request;
use Svg\Tag\Rect;
use Yajra\DataTables\Facades\DataTables;


class RedirectController extends Controller
{
    public function index()
    {
        return view('admin.redirects.index');
    }

    public function getDatatable(Request $request)
    {
        $redirects = Redirect::when($request->filled('name'), function ($query) use ($request) {
            $query->whereRaw('`old` COLLATE utf8mb4_unicode_ci LIKE ?', ['%' . $request->input('name') . '%'])
                ->orWhereRaw('`new` COLLATE utf8mb4_unicode_ci LIKE ?', ['%' . $request->input('name') . '%']);
        })->orderByDesc('id');

        return DataTables::of($redirects)
            ->addIndexColumn()
            ->addColumn('old', function ($redirect) {
                return $redirect->old;
            })
            ->addColumn('new', function ($redirect) {
                return $redirect->new;
            })
            ->addColumn('code', function ($redirect) {
                return $redirect->code;
            })
            ->addColumn('action', function ($redirect) {
                $deleteRoute = route('admin.redirects.destroy', $redirect->id);
                $editRoute = route('admin.redirects.edit', $redirect->id);
                $rowId = 'redirect-' . $redirect->id;
                return view('components.admin.datatables.actions', compact("rowId", "editRoute", "deleteRoute"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function edit(Request $request, Redirect $redirect)
    {
        return view('admin.redirects.edit', compact('redirect'));
    }

    public function update(Request $request, Redirect $redirect)
    {
        $request->validate([
            'old_url' => 'required|max:100',
            'new_url' => 'required|max:100',
            'code'    => 'required'
        ]);

        $redirect->update([
            'new' => $request->new_url,
            'old' => $request->old_url,
            'code' => $request->code
        ]);
        return redirect()->route('admin.redirects.edit', $redirect)->with('success', 'Промените бяха запазени успешно!');
    }

    public function destroy($redirect)
    {
        $redirect = Redirect::withoutGlobalscopes()->find(intval($redirect));
        $redirect->delete();
        return response()->json(['success' => true]);
    }

    public function create()
    {
        return view('admin.redirects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'old_url' => 'required|max:100',
            'new_url' => 'required|max:100',
            'code'    => 'required'
        ]);

        Redirect::create([
            'new' => $request->new_url,
            'old' => $request->old_url,
            'code' => $request->code,
            'lang' => 'bg'
        ]);
        return redirect()->route('admin.redirects.index')->with('success', 'Ресурсът е успешно създаден!');
    }
}
