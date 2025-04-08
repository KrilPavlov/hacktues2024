<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Seo;
use App\Models\Type;
use App\Traits\Image;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class BrandController extends Controller
{
    use Image;
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $types = Type::all();
        $duplicate_url = Brand::withoutGlobalScopes()
            ->select('url', DB::raw('COUNT(*) as count'))
            ->groupBy('url')
            ->having('count', '>', 1)
            ->count();

        return view('admin.brands.index', compact('types', 'duplicate_url'));
    }

    public function create()
    {
        $types = Type::all();
        return view('admin.brands.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate(
            [
                'name' => 'required|string|max:50',
                'type' => 'required',
                'url' => 'required|string|max:50|unique:brands,url',
            ],
            [
                'name.required' => 'Полето за име е празно.',
                'type.required' => 'Не е посочен типът.',
                'url.required' => 'Полето за URL е празно.',
                'url.max' => 'URL-ът е твърде дълъг.',
                'url.unique' => 'URL-ът се дублира.',
            ]
        );
        $brand = new Brand();
        $brand->name = $request->name;
        $brand->type = $request->type;
        $brand->url = $request->url;
        $brand->text = $request->description;

        // if ($request->thumbnail && $request->thumbnail != null) {
        //     $img = $request->thumbnail;
        //     $brand->image = $this->saveImage('brands_images', $img, '');
        // }
        $brand->class = 1;
        $brand->save();
        $this->setSeo($request, $brand);
        return redirect()->route('admin.brands.index')->with('success', 'Успешно добави марка.');
    }

    public function edit(Request $request, Brand $brand)
    {
        $types = Type::all();
        $seo = Seo::where('type', 3)->where('value', $brand->id)->first();
        if (!$seo) {
            $seo = new Seo;
            $seo->value = $brand->id;
            $seo->type = 3;
            $seo->save();
        }
        return view('admin.brands.edit', compact('brand', 'seo', 'types'));
    }

    public function update(Request $request, Brand $brand)
    {
        if ($brand) {
            $validatedData = $request->validate(
                [
                    'name' => 'required|string|max:50',
                    'type' => 'required',
                    'url' => 'required|string|max:50|unique:brands,url,' . $brand->id,
                ],
                [
                    'name.required' => 'Полето за име е празно.',
                    'type.required' => 'Не е посочен типът.',
                    'url.required' => 'Полето за URL е празно.',
                    'url.max' => 'URL-ът е твърде дълъг.',
                    'url.unique' => 'URL-ът се дублира.',
                ]
            );
            $brand->name = $request->name;
            $brand->type = $request->type;
            $brand->url = $request->url;
            $brand->text = $request->description;
            // if ($request->thumbnail && $request->thumbnail != null) {
            //     if ($brand->image) {
            //         $this->deleteImage('brands_images', '', $brand->image);
            //     }
            //     $img = $request->thumbnail;
            //     $brand->image = $this->saveImage('brands_images', $img, '');
            // }
            $brand->save();
            $this->setSeo($request, $brand);
            return redirect()->route('admin.brands.index')->with('success', 'Успешно редактиран производител.');
        }
        return redirect()->route('')->with('error', 'Производителят не е намерен!');
    }
    public function destroy(Brand $brand)
    {
        if ($brand) {
            $brand->delete();
            return response()->json(['success' => true, 'message' => 'Производителят беше успешно изтрит.']);
        }
        return response()->json(['success' => false, 'message' => 'Изникна грешка!']);
    }

    public function getDatatable(Request $request)
    {
        $show_duplicated_urls = $request->show_duplicated_urls == "true" ? true : false;
        $brands = Brand::withoutGlobalScopes()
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
            ->where('class', 1)
            ->orderBy('id', 'desc');

        return DataTables::of($brands)
            ->addIndexColumn()
            ->addColumn('select', function ($brand) {
                return null;
            })
            ->addColumn('name', function ($brand) {
                return $brand->name;
            })
            ->addColumn('type', function ($brand) {
                return $brand->getBrandType()->name;
            })
            ->addColumn('action', function ($brand) {
                $editRoute = route('admin.brands.edit', $brand->url);
                $deleteRoute = route('admin.brands.destroy', $brand->url);
                $rowId = 'brand-' . $brand['id'];
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function remove( Request $request)
    {
        $cnt = count($request->categories);
        if($cnt > 0) {
            foreach ($request->categories as $category) {
                $category = Brand::findOrFail($category);
                if($category){
                    $category->delete();
                }
            }
            return redirect()->back()->with('success',$cnt . ' марки бяха изтрити.');
        }
        return redirect()->back()->with('error','Възникна грешка!');
    }

    private function setSeo($data, $brand)
    {
        $seo = Seo::where('type', 3)->where('value', $brand->id)->first();
        if (!$seo) {
            $seo = new Seo;
            $seo->value = $brand->id;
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
}
