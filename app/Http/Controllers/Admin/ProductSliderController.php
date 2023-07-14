<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeProductSlider;
use Illuminate\Http\Request;

class ProductSliderController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function getDatatable()
    {

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.product-sliders.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.product-sliders.create');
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
     * @param  \App\Models\HomeProductSlider  $homeProductSlider
     * @return \Illuminate\Http\Response
     */
    public function show(HomeProductSlider $homeProductSlider)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\HomeProductSlider  $homeProductSlider
     * @return \Illuminate\Http\Response
     */
    public function edit(HomeProductSlider $homeProductSlider)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\HomeProductSlider  $homeProductSlider
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, HomeProductSlider $homeProductSlider)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\HomeProductSlider  $homeProductSlider
     * @return \Illuminate\Http\Response
     */
    public function destroy(HomeProductSlider $homeProductSlider)
    {
        //
    }
}
