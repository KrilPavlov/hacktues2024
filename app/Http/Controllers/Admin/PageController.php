<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Info;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PageController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        return view('admin.pages.index');
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'name' => 'required|string|max:200',
                'content' => 'required|string|max:20000',
            ],
            [
                'name.required' => 'Полето за заглавие е празно.',
                'name.max' => 'Заглавието е твърде дълго.',
                'content.required' => 'Полето за съдържание е празно.',
                'content.max' => 'Съдържанието е твърде дълго.',
            ]
        );

        $page = new Info;
        $page->name = $request->name;
        $page->text = $request->content;
        $page->save();
        return redirect()->route('admin.pages.index')->with('success', 'Успешно създадена страница');
    }

    public function edit(Info $page)
    {
        return view('admin.pages.edit', compact('page'));
    } 

    public function update(Request $request, Info $page)
    {
        $data = $request->validate(
            [
                'name' => 'required|string|max:200',
                'content' => 'required|string|max:20000',
            ],
            [
                'name.required' => 'Полето за заглавие е празно.',
                'name.max' => 'Заглавието е твърде дълго.',
                'content.required' => 'Полето за съдържание е празно.',
                'content.max' => 'Съдържанието е твърде дълго.',
            ]
        );

        $page->name = $request->name;
        $page->text = $request->content;
        $page->save();
        return redirect()->route('admin.pages.index')->with("success","Промените бяха запазени.");
    }

    public function getDatatable(Request $request)
    {
        $pages = Info::when($request->filled('name'), function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        });

        return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('title', function ($page) {
                return $page->name;
            })
            ->addColumn('action', function ($page) {
                $editRoute = route('admin.pages.edit', $page);
                $rowId = 'page-' . $page->id;
                return view('components.admin.datatables.actions', compact("editRoute", "rowId"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
