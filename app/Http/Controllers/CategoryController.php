<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Scopes\ItemSortScope;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show(Category $category)
    {
        $categoryIds = $category->children->pluck('id')->toArray();
        $categoryIds[] = $category->id;

        $allItems = Item::whereNotNull('manufacturer')->whereRaw('items.id in (select item from items_categories where category in ('.implode(',', $categoryIds).'))')
            ->get(['manufacturer', 'id']);

        $manufacturers = $allItems->pluck('manufacturer')->unique()->toArray();
        $manufacturers = Brand::whereIn('id', $manufacturers)->get();

        $brands = DB::table('items_compatibles')->whereIn('item', $allItems->pluck('id')->toArray())->get();
        $brands = $brands->pluck('brand')->unique();
        $brands = Brand::whereIn('id', $brands->toArray())->get();

        $items = Item::whereRaw('items.id in (select item from items_categories where category in ('.implode(',', $categoryIds).'))')
            ->paginate(20)
            ->withQueryString();

        return view('categories.show', compact("category", "items", "manufacturers", "brands"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {
        //
    }
}
