<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HiddenPage;
use Illuminate\Http\Request;
use Yajra\DataTables\Contracts\DataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;


class HiddenPageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.hidden_pages.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
    }

    public function show($url){
        $page = HiddenPage::where('url', $url)->first();
        return view('admin.hidden_pages.show', compact('page'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->validate(
            [
                'title' => 'required|string|max:64',
                'content' => 'required|string|max:20000',
                'url' => 'required|string|max:64|unique:hidden_pages,url'
            ],
            [
                'name.required' => 'Полето за заглавие е празно.',
                'name.max' => 'Заглавието е твърде дълго.',
                'content.required' => 'Полето за съдържание е празно.',
                'content.max' => 'Съдържанието е твърде дълго.',
                'url.unique' => 'URL-ът трябва да е уникален.',
                'url.required' => 'Полето за URL е празно.'
            ]
        );

        $page = new HiddenPage;
        $page->name = $request->title;
        $page->text = $request->content;
        $page->url = $request->url;
        $page->save();
        return redirect()->back()->with('success', 'Успешно създадена страница');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(HiddenPage $hidden_page)
    {
        if ($hidden_page) {
            return response()->json(['content' => $hidden_page->text, 'name'=> $hidden_page->name, 'url' => $hidden_page->url]);
        }
        return redirect()->back()->with('error', "Има грешка.");
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, HiddenPage $hidden_page)
    {
        $data = $request->validate(
            [
                'title' => 'required|string|max:64',
                'content' => 'required|string|max:20000',
                'url' => 'required|string|max:64|unique:hidden_pages,url,'. $hidden_page->id
            ],
            [
                'name.required' => 'Полето за заглавие е празно.',
                'name.max' => 'Заглавието е твърде дълго.',
                'content.required' => 'Полето за съдържание е празно.',
                'content.max' => 'Съдържанието е твърде дълго.',
                'url.unique' => 'URL-ът трябва да е уникален.',
                'url.required' => 'Полето за URL е празно.'
            ]
        );

        $hidden_page->name = $request->title;
        $hidden_page->text = $request->content;
        $hidden_page->url = $request->url;
        $hidden_page->save();
        return redirect()->back()->with("success","Промените бяха запазени.");
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(HiddenPage $hidden_page)
    {
        if($hidden_page){
            $hidden_page->delete();
            return response()->json(['success' => true, 'message' => 'Успешно изтрихте страницата!']);
        }
    }

    public function getDatatable(Request $request)
    {
        $pages = HiddenPage::when($request->filled('name'), function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        });

        return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('title', function ($page) {
                return $page->name;
            })
            ->addColumn('url', function ($page){
                return route('page_show', $page->url);
            })
            ->addColumn('action', function ($page) {
                $editModal = route('admin.hidden-pages.edit', $page);
                $editModalRoute = route('admin.hidden-pages.update', $page);
                $rowId = 'hidden_page-' . $page;
                $deleteRoute = route('admin.hidden-pages.destroy', $page);
                return view('components.admin.datatables.actions', compact("editModal", "rowId", "editModalRoute", "deleteRoute"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function getUrl(Request $request)
    {
        if ($request->title) {
            return response()->json(['slug' => Str::slug($request->title)]);
        }
    }
}
