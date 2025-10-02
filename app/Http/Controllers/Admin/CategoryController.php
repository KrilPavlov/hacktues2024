<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\DataTables;
use App\Models\Item;
use App\Models\Category;
use App\Models\Brand;
use App\Models\CategoryType;
use App\Models\ItemType;
use App\Models\Seo;
use App\Models\Type;
use App\Traits\Image;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;



class CategoryController extends Controller
{
    use Image;
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $types = Type::all();
        return view('admin.categories.index', compact('types'));
    }

    public function create()
    {
        $types = Type::all();
        $categories = Category::withoutGlobalScopes()->get();
        return view('admin.categories.create', compact('types', 'categories',));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate(
            [
                'name' => 'required|string|max:255',
                'type' => 'required',
                'url' => 'required|string|max:255|unique:categories,url',
                'google_id' => 'numeric|nullable',
            ],
            [
                'name.required' => 'Полето за име е празно.',
                'name.min' => 'Името е твърде късо.',
                'type.required' => 'Не е посочена основна категория.',
                'url.required' => 'Полето за URL е празно.',
                'url.max' => 'URL-ът е твърде дълъг.',
                'url.unique' => 'URL-ът се дублира.',
                'google_id.numeric' => 'Google ID трябва да се състои от цифри.',

            ]
        );
        $category = new Category;
        $category->type = $request->type;
        ($request->category == 'main') ? $category->sub = null : $category->sub = $request->category;
        $category->url = $request->url;
        $category->name = $request->name;
        $category->text = $request->description;
        $category->google = $request->google_id;
        $category->image_alt = $request->image_alt;
        $category->image_title = $request->image_title;
        $category->save();
        $this->setMarketplace($request, $category);
        if ($request->thumbnail && $request->thumbnail != null) {
            $img = $request->thumbnail;
            $category->image = $this->saveImage('categories_images', $img, 'Images');
            $category->save();
        }
        if ($request->icon && $request->icon != null) {
            $img = $request->icon;
            $category->icon = $this->saveImage('categories_images', $img, 'Icons/Big');
            $category->save();
        }
        if ($request->header_icon && $request->header_icon != null) {
            $img = $request->header_icon;
            $category->header_icon = $this->saveImage('categories_images', $img, 'Icons/Small');
            $category->save();
        }
        $this->setSeo($request, $category);
        return redirect()->route('admin.categories.index')->with('success', 'Категорията беше създадена.');

        // $category->storeImage();
    }
    private function setMarketplace($request, Category $category)
    {
        if ($request->emag_id != null) {
            $emag = ['id' => $request->emag_id, 'value' => $request->emag_attribute];
            $category->emag = serialize($emag);
            $category->save();
        }
        if ($request->olx_id != null) {
            $olx = ['id' => $request->olx_id, 'name' => $request->olx_attribute, 'value' => $request->olx_code];
            $category->olx = serialize($olx);
            $category->save();
        }
    }

    public function edit(Category $category)
    {
        $olx = null;
        $emag = null;
        if ($category->olx) {
            $olx = unserialize($category->olx);
        }
        if ($category->emag) {
            $emag = unserialize($category->emag);
        }
        $types = Type::all();
        $categories = Category::withoutGlobalScopes()->where('id', '!=', $category->id)->get();
        $curr_category = $category;
        $seo = Seo::where('type', 7)->where('value', $category->id)->first();
        if (!$seo) {
            $seo = new Seo;
            $seo->value = $category->id;
            $seo->type = 7;
            $seo->save();
        }
        return view('admin.categories.edit', compact('types', 'categories', 'curr_category', 'olx', 'emag', 'seo'));
    }

    public function update(Request $request, Category $category)
    {
        $validatedData = $request->validate(
            [
                'name' => 'required|string|max:255',
                'type' => 'required',
                'url' => 'required|string|max:255|unique:categories,url,' . $category->id,
                'google_id' => 'numeric|nullable',
            ],
            [
                'name.required' => 'Полето за име е празно.',
                'name.min' => 'Името е твърде късо.',
                'type.required' => 'Не е посочена основна категория.',
                'url.required' => 'Полето за URL е празно.',
                'url.max' => 'URL-ът е твърде дълъг.',
                'url.unique' => 'URL-ът се дублира.',
                'google_id.numeric' => 'Google ID трябва да се състои от цифри.',
            ]
        );
        $category->type = $request->type;
        $category->visibility = $request->visibility;
        $category->published = $request->published;
        ($request->category == 'main') ? $category->sub = null : $category->sub = $request->category;
        $category->url = $request->url;
        $category->name = $request->name;
        $category->text = $request->description;
        $category->google = intval($request->google_id);
        $category->image_alt = $request->image_alt;
        $category->image_title = $request->image_title;
        $category->save();
        $this->setMarketplace($request, $category);
        if ($request->thumbnail && $request->thumbnail != null) {
            $directoryPath = public_path('Images/Categories/Images');

            if (is_writable($directoryPath)) {
                echo "Директорията е записваема.";
            } else {
                echo "Нямате достатъчни права за запис в директорията.";
            }
            if ($category->image) {
                $this->deleteImage('categories_images', 'Images', $category->image);
            }
            $img = $request->thumbnail;
            $category->image = $this->saveImage('categories_images', $img, 'Images');
            $category->save();
        }
        if ($request->icon && $request->icon != null) {
            if ($category->icon) {
                $this->deleteImage('categories_images', 'Icons/Big', $category->icon);
            }
            $img = $request->icon;
            $category->icon = $this->saveImage('categories_images', $img, 'Icons/Big');
            $category->save();
        }
        if ($request->header_icon && $request->header_icon != null) {
            if ($category->header_icon) {
                $this->deleteImage('categories_images', 'Icons/Small', $category->header_icon);
            }
            $img = $request->header_icon;
            $category->header_icon = $this->saveImage('categories_images', $img, 'Icons/Small');
            $category->save();
        }
        $this->setSeo($request, $category);
        return redirect()->route('admin.categories.index')->with('success', 'Категорията беше редактирана.');
    }

    public function getDatatable(Request $request)
    {
        $categories = Category::withoutGlobalScopes()
            ->when($request->filled('name'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->input('name') . '%');
            })->when($request->filled('visibility') && $request->visibility != 'all', function ($query) use ($request) {
                $query->where('visibility', $request->visibility);
            })->when($request->filled('type') && $request->type != 'all', function ($query) use ($request) {
                $query->where('type', $request->type);
            })
            ->orderBy('id', 'desc');

        return DataTables::of($categories)
            ->addIndexColumn()
            ->addColumn('select', function ($categories) {
                return null;
            })
            ->addColumn('name', function ($categories) {
                return $categories->name;
            })
            ->addColumn('parent', function ($categories) {
                $text =  Type::findOrFail($categories->type)->name;
                if (!blank($categories->getTreeName())) {
                    $text .= ' > ' . $categories->getTreeName();
                }
                return $text;
            })
            ->addColumn('visibility', function ($categories) {
                return $categories->getVisibilityName();
            })
            ->addColumn('action', function ($categories) {
                $editRoute = route('admin.categories.edit', $categories->url);
                $deleteRoute = route('admin.categories.destroy', $categories->url);
                $rowId = 'categories-' . $categories['id'];
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function destroy(Category $category)
    {
        if ($category->count()) {
            if ($category->icon) {
                $this->deleteImage('categories_images', 'Icons/Big', $category->icon);
            }
            if ($category->header_icon) {
                $this->deleteImage('categories_images', 'Icons/Small', $category->header_icon);
            }
            if ($category->image) {
                $this->deleteImage('categories_images', 'Images', $category->image);
            }
            $category->delete();
            return response()->json(['success' => true, 'message' => 'Успешно изтрита.']);
        }
        return response()->json(['success' => false, 'message' => 'Категорията не е открита.']);
    }

    public function getUrl(Request $request)
    {
        if ($request->title) {
            return response()->json(['slug' => Str::slug($request->title)]);
        }
    }

    public function generateSeoDescription(Request $request)
    {
        if (isset($request->description)) {
            return response()->json(['seod' => substr(strip_tags($request->description), 0, 150) . '...']);
        }
    }

    private function setSeo($data, $category)
    {
        $seo = Seo::where('type', 7)->where('value', $category->id)->first();
        if (!$seo) {
            $seo = new Seo;
            $seo->value = $category->id;
            $seo->type = 7;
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

    public function getCategories($id)
    {
        $data = [];
        $category_type = Type::find($id);
        $categories = $category_type->parentCategories;
        foreach ($categories as $category) {
            $data[] = ['category_name' => $category->name, 'category_id' => $category->id];
        }
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function getSubcategories($id)
    {
        $category = Category::find($id);
        $data = [];
        $categories = $category->children;
        foreach ($categories as $category) {
            $data[] = ['category_name' => $category->name, 'category_id' => $category->id];
        }
        return response()->json(['success' => true, 'data' => $data]);
    }

    public function categoriesSorting()
    {
        $types = Type::all();
        return view('admin.categories.sort', compact('types'));
    }

    public function updateCategoriesOrder(Request $request)
    {
        foreach ($request->categories as $order => $category) {
            $category = Category::find($category['category_id']);
            $category->sort = $order;
            $category->save();
        }

        return response()->json(['success' => true, 'message' => 'Категориите бяха подредени.']);
    }

    public function syncNewProducts(Category $category)
    {
        $allItems = DB::table('items')
            ->where(function ($q) {
                $q->where('new', '>', time())
                    ->orWhere('up', '>', time());
            })
            ->where('published', 1)
            ->whereIn('status', [1, 2, 3])
            ->pluck('id');

        $category->items()->sync($allItems);
        return redirect()->back()->with('success', 'Успешно синхронизирано.');
    }
}
