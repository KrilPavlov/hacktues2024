<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemCompatible;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class ItemController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($page = 1)
    {
        $title = 'Продукти';

        $showOptions = [20, 40, 60];
        $show = Cookie::get('shows') ?? 20;
        $offset = ($page - 1) * $show;

        $items = Item::offset($offset)
            ->limit($show)
            ->get();

        return view('items.index', compact("items", "showOptions", "title"));
    }

    public function new(Request $request, $page = 1)
    {
        $title = 'Нови предложения';

        $showOptions = [20, 40, 60];
        $show = Cookie::get('shows') ?? 20;
        $offset = ($page - 1) * $show;

        $sortOptions = [
            1 => 'А-Я възходящо',
            2 => 'Я-А низходящо',
            3 => 'Цена възходящо',
            4 => 'Цена низходящо',
            5 => 'Нови продукти',
            6 => 'Намалени продукти'
        ];
        $sort = Cookie::get('order') ?? 0;

        $items = Item::published()
            ->new()
            ->offset($offset)
            ->limit($show)
            ->get();

        return view('items.index', compact("items", "showOptions", "title", "sortOptions", "sort"));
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
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function show(Item $item)
    {
        $altCount = 0;

        $compatibles = ItemCompatible::where('item', $item->id)->get()
            ->groupBy(['brandRelation.name', 'modelRelation.id', 'yearRelation.year'])
            ->mapWithKeys(function($compatibleGroup, $brandName) {
                $comp = $compatibleGroup->mapWithKeys(function($compGroup, $model) {
                    $model = BrandModel::find($model);
                    return [$model->name => ['years' => $compGroup->keys()->implode(', '), 'link' => route('compatibility', ['brand' => $model->brandRelation->url, 'brand_model' => $model->url])]];
                });
                return [$brandName => $comp];
            });

        return view('items.show', compact("item", "altCount", "compatibles"));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function edit(Item $item)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Item $item)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Item  $item
     * @return \Illuminate\Http\Response
     */
    public function destroy(Item $item)
    {
        //
    }
}
