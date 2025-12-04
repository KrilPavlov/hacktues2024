<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LinsonmotoProduct;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;


class LinsonmotoProductsController extends Controller
{
    public function index()
    {
        return view('admin.linsonmoto.products.index');
    }

    public function getDatatable(Request $request)
    {
        $products = LinsonmotoProduct::when($request->filled('name'), function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->input('name') . '%')
                ->orWhere('category', 'like', '%' . $request->input('name') . '%')
                ->orWhere('brand', 'like', '%' . $request->input('name') . '%');
        })
            ->orderBy('id', 'desc');


        return DataTables::of($products)
            ->addIndexColumn()
            ->addColumn('product', function ($product) {
                return $product->name;
            })
            ->addColumn('category', function ($product) {
                return $product->category;
            })
            ->addColumn('in_stock', function ($product) {
                return $product->in_stock ? 'ДА' : 'НЕ';
            })
            ->make(true);
    }
}
