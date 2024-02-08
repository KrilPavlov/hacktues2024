<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogMedia;
use App\Models\Seo;
use App\Traits\Image;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class BlogController extends Controller
{
    use Image;
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        return view('admin.blog-posts.index');
    }

    public function create()
    {
        return view('admin.blog-posts.create');
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'title' => 'required|string|max:100',
                'content' => 'required',
                'url' => 'required|string|max:100|unique:blog,url,',

            ],
            [
                'name.required' => 'Полето за име е празно!',
                'name.min' => 'Името е твърде късо!',
                'content.required' => 'Полето за съдържание е празно!',
                'type.required' => 'Не е посочена основна категория!',
                'url.required' => 'Полето за URL е празно!',
                'url.max' => 'URL-ът е твърде дълъг!',
                'url.unique' => 'URL-ът се дублира!',
            ]
        );

        $blog = new Blog;
        $blog->name = $request->title;
        $blog->text = $request->content;
        $blog->url = $request->url;
        $blog->type = 1;
        if ($request->date_published) {
            $blog->date = DateTime::createFromFormat('Y-m-d', $request->date_published)->getTimestamp();
        } else {
            $blog->date = now()->getTimestamp();
        }
        $blog->published = isset($request->published) ? 1 : 0;
        $blog->save();

        if ($request->thumbnail && $request->thumbnail != null) {
            $img = $request->thumbnail;
            $media = new BlogMedia;
            $media->blog = $blog->id;
            $media->sort = 0;
            $media->image = $this->saveImage('blog', $img, '');
            $media->save();
            if (Storage::disk('blog')->exists($img)) {
                Storage::disk('blog')->copy($img, "small/" . $img);
            }
        }
        $this->setSeo($request, $blog);
        return redirect()->route("admin.blog-posts.index")->with("success", "Успешно създаден блог-пост.");
    }

    public function edit(Blog $blog_post)
    {
        $seo = Seo::where('type', 2)->where('value', $blog_post->id)->first();
        if (!$seo) {
            $seo = new Seo;
            $seo->value = $blog_post->id;
            $seo->type = 2;
            $seo->save();
        }
        return view("admin.blog-posts.edit", compact("blog_post", "seo"));
    }

    public function update(Request $request, Blog $blog_post)
    {
        // dd($request->all());
        $request->validate(
            [
                'title' => 'required|string|max:100',
                'content' => 'required',
                'url' => 'required|string|max:100|unique:blog,url,' . $blog_post->id,
                'type' => 'required',
            ],
            [
                'title.required' => 'Полето за име е празно.',
                'title.min' => 'Името е твърде късо.',
                'content.required' => 'Полето за съдържание е празно!',
                'type.required' => 'Не е посочена основна категория.',
                'url.required' => 'Полето за URL е празно.',
                'url.max' => 'URL-ът е твърде дълъг.',
                'url.unique' => 'URL-ът се дублира.',
            ]
        );
        $blog_post->name = $request->title;
        $blog_post->text = $request->content;
        $blog_post->url = $request->url;
        $blog_post->published = isset($request->published) ? 1 : 0;

        if ($request->date_published) {
            $blog_post->date = DateTime::createFromFormat('d.m.Y', $request->date_published)->getTimestamp();
        } else {
            $blog_post->date = now()->getTimestamp();
        }
        $blog_post->save();

        if ($request->thumbnail && $request->thumbnail != null) {
            $img = $request->thumbnail;
            $media = BlogMedia::where('blog', $blog_post->id)->first();
            if ($media) {
                $this->deleteImage('blog', '', $media->image);
                $this->deleteImage('blog', 'small', $media->image);
            }
            $media->blog = $blog_post->id;
            $media->sort = 0;
            $media->image = $this->saveImage('blog', $img, '');
            $media->save();
            if (Storage::disk('blog')->exists($img)) {
                Storage::disk('blog')->copy($img, "small/" . $img);
            }
        }
        $this->setSeo($request, $blog_post);
        return redirect()->route("admin.blog-posts.index")->with("success", "Успешно редактиран блог-пост.");
    }
    public function getDatatable(Request $request)
    {
        $blogs = Blog::when($request->filled('name'), function ($query) use ($request) {
            $query->where('name', 'like', '%' . $request->input('name') . '%');
        })->when($request->filled('type') && $request->type != 'all', function ($query) use ($request) {
            $query->where('type', $request->type);
        })
            ->orderBy('id', 'desc');

        return DataTables::of($blogs)
            ->addIndexColumn()
            ->addColumn('select', function ($blog) {
                return null;
            })
            ->addColumn('title', function ($blog) {
                return $blog->name;
            })
            ->addColumn('published', function ($blog) {
                return $blog->published == 1 ? "ДА" : "НЕ";
            })
            ->addColumn('action', function ($blog) {
                $editRoute = route('admin.blog-posts.edit', $blog->url);
                $deleteRoute = route('admin.blog-posts.destroy', $blog->url);
                $rowId = 'blog-' . $blog->id;
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    private function setSeo($data, $category)
    {
        $seo = Seo::where('type', 2)->where('value', $category->id)->first();
        if (!$seo) {
            $seo = new Seo;
            $seo->value = $category->id;
            $seo->type = 2;
        }
        $seo_keys = json_decode($data->seo_keys, true);
        if ($seo_keys) {
            $valuesArray = array_column($seo_keys, 'value');
            $seo->seok = implode(', ', $valuesArray);
        }
        $seo->seot = $data->meta_title;
        $seo->seod = $data->meta_description;
        $seo->save();
    }
}
