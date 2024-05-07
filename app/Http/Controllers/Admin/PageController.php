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
    }

    public function edit(Info $page)
    {
        if ($page) {
            return response()->json(['content' => $page->text, 'name'=> $page->name]);
        }
        return redirect()->back()->with('error', "Има грешка.");
    } 

    public function update(Request $request, Info $page)
    {
        if($request->content){
            $page->text = $request->content;
            $page->save();
            return redirect()->back()->with("success","Промените бяха запазени.");
        }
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
                $editModal = route('admin.pages.edit', $page);
                $editModalRoute = route('admin.pages.update', $page);
                $rowId = 'page-' . $page;
                return view('components.admin.datatables.actions', compact("editModal", "rowId", "editModalRoute"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
