<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class FaqController extends Controller
{

    public function __construct()
    {
        $this->middleware('admin');
    }
    public function index()
    {
        return view('admin.faqs.index');
    }

    public function create()
    {
        return view('admin.faqs.create');
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'name' => 'required|string|max:100',
                'content' => 'required',
            ],
            [
                'name.required' => 'Полето за име е празно!',
                'name.max' => 'Темата е твърде дълга!',
                'content.required' => 'Полето за текст е празен!'
            ]
        );
        $max_sort_number = Faq::pluck('sort')->max();
        $faq = new Faq;
        $faq->name = $request->name;
        $faq->text = $request->content;
        $faq->type = 1;
        $faq->sort = ++$max_sort_number;
        $faq->published = isset($request->published) ? 1 : 0;
        $faq->save();
        return redirect()->route('admin.faqs.index')->with('success','Успешно създаден FAQ.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faqs.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $request->validate(
            [
                'name' => 'required|string|max:100',
                'content' => 'required',
            ],
            [
                'name.required' => 'Полето за име е празно!',
                'name.max' => 'Темата е твърде дълга!',
                'content.required' => 'Полето за текст е празен!'
            ]
        );
        $faq->name = $request->name;
        $faq->text = $request->content;
        $faq->published = isset($request->published) ? 1 : 0;
        $faq->type = 1;
        $faq->save();
        return redirect()->route('admin.faqs.index')->with("success", "Промените бяха запазени.");
    }

    public function destroy(Faq $faq)
    {
        if ($faq) {
            $faq->delete();
            return response()->json(["success"=> true, "message" => 'Успешно изтри FAQ']);
        }
        return response()->json(["success"=> false, "message" => 'FAQ-то не е намерено!']);
    }

    public function getDatatable(Request $request)
    {
        $faqs = Faq::when($request->filled('name'), function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        })->orderBy('sort');

        return DataTables::of($faqs)
            ->addIndexColumn()
            ->addColumn('id', function ($faq) {
                return $faq->id;
            })
            ->addColumn('title', function ($faq) {
                return $faq->name;
            })
            ->addColumn('action', function ($faq) {
                $editRoute = route('admin.faqs.edit', $faq);
                $deleteRoute = route('admin.faqs.destroy', $faq);
                $rowId = 'faq-' . $faq->id;
                return view('components.admin.datatables.actions', compact("editRoute", "rowId", "deleteRoute"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
