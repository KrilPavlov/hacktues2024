<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Sliders\StoreSliderRequest;
use App\Http\Requests\Admin\Sliders\UpdateSliderRequest;
use App\Models\HomeSlider;
use App\Models\HomeSliderSetting;
use App\Services\Admin\SliderService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class SliderController extends Controller
{
    /**
     * @var SliderService
     */
    private $sliderService;

    public function __construct(SliderService $sliderService)
    {
        $this->middleware('admin');
        $this->sliderService = $sliderService;
    }

    public function getDatatable(Request $request)
    {
        $sliders = HomeSlider::when($request->search, function($query, $search) {
            return $query->where('name', 'like', '%'.$search.'%');
        })->orderBy('created_at', 'desc');

        return DataTables::of($sliders)
            ->setRowId(function ($slider) {
                return 'banner-'.$slider->id;
            })->editColumn('name', function(HomeSlider $slider) {
                return $slider->name;
            })->addColumn('actions', function(HomeSlider $slider) {
                $deleteRoute = route('admin.sliders.destroy', $slider->id);
                $editRoute = route('admin.sliders.edit', $slider->id);
                $rowId = 'slider-'.$slider->id;
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            })->toJson();
    }

    public function index()
    {
        $sliderSettingsDb = HomeSliderSetting::all();
        $sliderSettings = [];

        foreach ($sliderSettingsDb as $sliderSetting) {
            $sliderSettings[$sliderSetting->key] = $sliderSetting->value;
        }

        return view('admin.sliders.index', compact("sliderSettings"));
    }

    public function create()
    {
        return view('admin.sliders.create');
    }

    public function store(StoreSliderRequest $request)
    {
        $data = $request->all();
        $this->sliderService->store($data);

        return redirect()->route('admin.sliders.index')->with('success', 'Слайдърът беше добавен.');
    }

    public function edit(HomeSlider $slider)
    {
        return view('admin.sliders.edit', compact("slider"));
    }

    public function update(UpdateSliderRequest $request, HomeSlider $slider)
    {
        $data = $request->all();

        $this->sliderService->update($data, $slider);

        return redirect()->route('admin.sliders.index')->with('success', 'Слайдърът беше редактиран.');
    }

    public function destroy(HomeSlider $slider)
    {
        $slider->deleteImage();
        $slider->deleteImageMobile();
        $slider->delete();

        return response()->json(['success' => true, 'message' => 'Слайдърът беше изтрит.']);
    }
}
