<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class FaqController extends Controller
{
    public function index(){
        return view('admin.faqs.index');
    }

    public function create(){

    }

    public function store(){

    }

    public function update(Request $request, Faq $faq)
    {
        if($request->content){
            $faq->text = $request->content;
            $faq->save();
            return redirect()->back()->with("success","Промените бяха запазени.");
        }
    }

    public function edit(Faq $faq){
        if ($faq) {
            return response()->json(['content' => $faq->text, 'name'=> $faq->name]);
        }
        return redirect()->back()->with('error', "Има грешка.");
    }

    public function destroy(){

    }

    public function getDatatable(Request $request){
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
                $rowId = 'page-' . $faq;
                return view('components.admin.datatables.actions', compact("editModal", "rowId", "editModalRoute"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}

