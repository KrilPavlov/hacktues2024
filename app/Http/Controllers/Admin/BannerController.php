<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Banners\StoreBannerRequest;
use App\Http\Requests\Admin\Banners\UpdateBannerRequest;
use App\Models\HomeBanner;
use App\Services\Admin\BannerService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class BannerController extends Controller
{
    /**
     * @var BannerService
     */
    private $bannerService;

    public function __construct(BannerService $bannerService)
    {
        $this->middleware('admin');
        $this->bannerService = $bannerService;
    }

    public function getDatatable(Request $request)
    {
        $banners = HomeBanner::when($request->search, function($query, $search) {
            return $query->where('name', 'like', '%'.$search.'%');
        })->orderBy('created_at', 'desc');

        return DataTables::of($banners)
            ->setRowId(function ($banner) {
                return 'banner-'.$banner->id;
            })->editColumn('name', function(HomeBanner $banner) {
                return $banner->name;
            })->addColumn('actions', function(HomeBanner $banner) {
                $deleteRoute = route('admin.banners.destroy', $banner->id);
                $editRoute = route('admin.banners.edit', $banner->id);
                $rowId = 'banner-'.$banner->id;
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            })->toJson();
    }

    public function index()
    {
        return view('admin.banners.index');
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(StoreBannerRequest $request)
    {
        $data = $request->all();
        $this->bannerService->store($data);

        return redirect()->route('admin.banners.index')->with('success', 'Банерът беше добавен.');
    }

    public function edit(HomeBanner $banner)
    {
        return view('admin.banners.edit', compact("banner"));
    }

    public function update(UpdateBannerRequest $request, HomeBanner $banner)
    {
        $data = $request->all();

        $this->bannerService->update($data, $banner);

        return redirect()->route('admin.banners.index')->with('success', 'Банерът беше редактиран.');
    }

    public function destroy(HomeBanner $banner)
    {
        $banner->deleteImage();
        $banner->delete();

        return response()->json(['success' => true, 'message' => 'Банерът беше изтрит.']);
    }
}
