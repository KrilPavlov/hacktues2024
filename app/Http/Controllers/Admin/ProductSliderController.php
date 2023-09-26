<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\HomeProductSlider;
use App\Services\Admin\ProductSliderService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ProductSliderController extends Controller
{
    /**
     * @var ProductSliderService
     */
    private $productSliderService;

    public function __construct(ProductSliderService $productSliderService)
    {
        $this->middleware('admin');
        $this->productSliderService = $productSliderService;
    }

    public function getDatatable(Request $request)
    {
        $sliders = HomeProductSlider::when($request->search, function($query, $search) {
            return $query->where('title', 'like', '%'.$search.'%');
        })->orderBy('created_at', 'desc');

        return DataTables::of($sliders)
            ->setRowId(function ($slider) {
                return 'slider-'.$slider->id;
            })->editColumn('title', function(HomeProductSlider $slider) {
                return $slider->title;
            })->addColumn('actions', function(HomeProductSlider $slider) {
                $deleteRoute = route('admin.product-sliders.destroy', $slider->id);
                $editRoute = route('admin.product-sliders.edit', $slider->id);
                $rowId = 'slider-'.$slider->id;
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            })->toJson();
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
        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.product-sliders.create', compact("categories", "brands"));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $productSlider = $this->productSliderService->store($request->all());

        return redirect()->route('admin.product-sliders.index')->with('success', 'Слайдерът е добавен');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\HomeProductSlider  $productSlider
     * @return \Illuminate\Http\Response
     */
    public function edit(HomeProductSlider $productSlider)
    {
        $selectedProducts = $productSlider->items;
        $categories = Category::all();
        $brands = Brand::all();

        return view('admin.product-sliders.edit', compact("productSlider", "selectedProducts", "categories", "brands"));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\HomeProductSlider  $productSlider
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, HomeProductSlider $productSlider)
    {
        $productSlider = $this->productSliderService->update($request->all(), $productSlider);

        return redirect()->route('admin.product-sliders.index')->with('success', 'Слайдерът е обновен');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\HomeProductSlider  $productSlider
     * @return \Illuminate\Http\Response
     */
    public function destroy(HomeProductSlider $productSlider)
    {
        $productSlider->delete();

        return response()->json(['success' => true, 'message' => 'Слайдерът беше изтрит.']);
    }
}
