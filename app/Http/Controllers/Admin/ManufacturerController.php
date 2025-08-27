<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\Image;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Seo;
use App\Models\Type;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;


class ManufacturerController extends Controller
{
    use Image;
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $types = Type::all();
        $duplicate_url = Brand::withoutGlobalScopes()
            ->select('url', DB::raw('COUNT(*) as count'))
            ->groupBy('url')
            ->having('count', '>', 1)
            ->count();

        return view('admin.manufacturers.index', compact('types', 'duplicate_url'));
    }

    public function create()
    {
        $types = Type::all();
        return view('admin.manufacturers.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate(
            [
                'name' => 'required|string|max:50',
                'type' => 'required',
                'url' => 'required|string|max:50|unique:brands,url',
                'image_alt' => 'nullable'
            ],
            [
                'name.required' => 'Полето за име е празно.',
                'type.required' => 'Не е посочен типът.',
                'url.required' => 'Полето за URL е празно.',
                'url.max' => 'URL-ът е твърде дълъг.',
                'url.unique' => 'URL-ът се дублира.',
            ]
        );
        $manufactury = new Brand();
        $manufactury->name = $request->name;
        $manufactury->type = $request->type;
        $manufactury->url = $request->url;
        $manufactury->text = $request->description;
        $manufactury->image_alt = $request->image_alt;

        if ($request->thumbnail && $request->thumbnail != null) {
            $img = $request->thumbnail;
            $manufactury->image = $this->saveImage('brands_images', $img, '');
        }
        $manufactury->save();
        $this->setSeo($request, $manufactury);
        return redirect()->route('admin.manufacturers.index')->with('success', 'Успешно добави производител.');
    }

    public function edit(Request $request, Brand $manufacturer)
    {
        $types = Type::all();
        $seo = Seo::where('type', 3)->where('value', $manufacturer->id)->first();
        if (!$seo) {
            $seo = new Seo;
            $seo->value = $manufacturer->id;
            $seo->type = 3;
            $seo->save();
        }
        return view('admin.manufacturers.edit', compact('manufacturer', 'seo', 'types'));
    }

    public function update(Request $request, Brand $manufacturer)
    {
        if ($manufacturer) {
            $validatedData = $request->validate(
                [
                    'name' => 'required|string|max:50',
                    'type' => 'required',
                    'url' => 'required|string|max:50|unique:brands,url,' . $manufacturer->id,
                    'image_slug' => 'nullable'
                ],
                [
                    'name.required' => 'Полето за име е празно.',
                    'type.required' => 'Не е посочен типът.',
                    'url.required' => 'Полето за URL е празно.',
                    'url.max' => 'URL-ът е твърде дълъг.',
                    'url.unique' => 'URL-ът се дублира.',
                ]
            );
            $manufacturer->name = $request->name;
            $manufacturer->type = $request->type;
            $manufacturer->url = $request->url;
            $manufacturer->text = $request->description;
            $manufacturer->image_alt = $request->image_alt;
            if ($request->thumbnail && $request->thumbnail != null) {
                if ($manufacturer->image) {
                    $this->deleteImage('brands_images', '', $manufacturer->image);
                }
                $img = $request->thumbnail;
                $manufacturer->image = $this->saveImage('brands_images', $img, '');
            }
            $manufacturer->save();
            $this->setSeo($request, $manufacturer);
            return redirect()->route('admin.manufacturers.index')->with('success', 'Успешно редактиран производител.');
        }
        return redirect()->route('')->with('error', 'Производителят не е намерен!');
    }
    public function destroy(Brand $manufacturer)
    {
        if ($manufacturer) {
            $manufacturer->delete();
            return response()->json(['success' => true, 'message' => 'Производителят беше успешно изтрит.']);
        }
        return response()->json(['success' => false, 'message' => 'Изникна грешка!']);
    }

    public function getDatatable(Request $request)
    {
        $show_duplicated_urls = $request->show_duplicated_urls == "true" ? true : false;
        $manufacturers = Brand::withoutGlobalScopes()
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('name') . '%');
            })->when($request->filled('type') && $request->type != 'all', function ($query) use ($request) {
                $query->where('type', $request->type);
            })
            ->when($show_duplicated_urls, function ($query) {
                $duplicateUrls = Brand::withoutGlobalScopes()
                    ->select('url')
                    ->groupBy('url')
                    ->havingRaw('COUNT(*) > 1')
                    ->pluck('url');

                $query->whereIn('url', $duplicateUrls);
            })
            ->where('class', 0)
            ->orderBy('id', 'desc');

        return DataTables::of($manufacturers)
            ->addIndexColumn()
            ->addColumn('select', function ($manufacturer) {
                return null;
            })
            ->addColumn('name', function ($manufacturer) {
                return $manufacturer->name;
            })
            ->addColumn('type', function ($manufacturer) {
                return $manufacturer->getBrandType()->name;
            })
            ->addColumn('discount', function ($manufacturer) {
                return $manufacturer->discount . ' %';
            })
            ->addColumn('action', function ($manufacturer) {
                $editRoute = route('admin.manufacturers.edit', $manufacturer->url);
                $deleteRoute = route('admin.manufacturers.destroy', $manufacturer->url);
                $rowId = 'manufacturer-' . $manufacturer['id'];
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function remove(Request $request)
    {
        $cnt = count($request->categories);
        if ($cnt > 0) {
            foreach ($request->categories as $category) {
                $category = Brand::findOrFail($category);
                if ($category) {
                    $category->delete();
                }
            }
            return redirect()->back()->with('success', $cnt . ' производителя бяха изтрити.');
        }
        return redirect()->back()->with('error', 'Възникна грешка!');
    }

    private function setSeo($data, $manufactury)
    {
        $seo = Seo::where('type', 3)->where('value', $manufactury->id)->first();
        if (!$seo) {
            $seo = new Seo;
            $seo->value = $manufactury->id;
            $seo->type = 3;
        }
        $seo_keys = json_decode($data->seo_keys, true);
        if ($seo_keys) {
            $valuesArray = array_column($seo_keys, 'value');
            $seo->seok = implode(', ', $valuesArray);
        }
        $seo->seot = $data->seo_title;
        $seo->seod = $data->seo_description;
        $seo->save();
    }

    public function addPromocode(Request $request)
    {
        if ($request->has('promo_value')) {
            foreach ($request->categories as $brand_id) {
                $brand = Brand::find($brand_id);
                $brand->discount = $request->promo_value;
                $brand->save();
            }
            return redirect()->back()->with('success', 'Успешно добавихте намаление');
        }
    }

    public function getUrl(Request $request)
    {
        if ($request->title) {
            return response()->json(['slug' => Str::slug($request->title)]);
        }
    }
}
