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

    public function update(Request $request, Faq $faq)
    {
        if ($faq) {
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
            if ($request->content) {
                $faq->name = $request->name;
                $faq->text = $request->content;
                $faq->published = isset($request->published) ? 1 : 0;
                $faq->type = 1;
                $faq->save();
                return redirect()->back()->with("success", "Промените бяха запазени.");
            }
        }
    }

    public function edit(Faq $faq)
    {
        if ($faq) {
            return response()->json(['content' => $faq->text, 'name' => $faq->name, 'published' => $faq->published,]);
        }
        return redirect()->back()->with('error', "Има грешка.");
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
                $editModal = route('admin.faqs.edit', $faq);
                $editModalRoute = route('admin.faqs.update', $faq);
                $deleteRoute = route('admin.faqs.destroy', $faq);
                $rowId = 'page-' . $faq;
                return view('components.admin.datatables.actions', compact("editModal", "rowId", "editModalRoute", "deleteRoute"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
