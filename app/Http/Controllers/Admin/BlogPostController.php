<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogPosts\StoreBlogPostRequest;
use App\Http\Requests\Admin\BlogPosts\UpdateBlogPostRequest;
use App\Models\BlogPost;
use App\Services\BlogPostService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class BlogPostController extends Controller
{
    /**
     * @var BlogPostService
     */
    private $blogPostService;

    public function __construct(BlogPostService $blogPostService)
    {
        $this->middleware('admin');
        $this->blogPostService = $blogPostService;
    }

    public function getDatatable(Request $request)
    {
        $blogPosts = BlogPost::when($request->search, function($query, $search) {
            return $query->where('title', 'like', '%'.$search.'%');
        })->orderBy('date_published', 'desc');

        return DataTables::of($blogPosts)
            ->setRowId(function ($blogPost) {
                return 'blog-post-'.$blogPost->id;
            })->editColumn('title', function(BlogPost $blogPost) {
                return $blogPost->title;
            })->addColumn('actions', function(BlogPost $blogPost) {
                $deleteRoute = route('admin.blog-posts.destroy', $blogPost->slug);
                $editRoute = route('admin.blog-posts.edit', $blogPost->slug);
                $rowId = 'blog-post-'.$blogPost->id;
                return view('components.admin.datatables.actions', compact("editRoute", "deleteRoute", "rowId"));
            })->toJson();
    }

    public function index()
    {
        return view('admin.blog-posts.index');
    }

    public function create()
    {
        return view('admin.blog-posts.create');
    }

    public function store(StoreBlogPostRequest $request)
    {
        $data = $request->all();
        if (blank($request->slug)) {
            if ($this->blogPostService->checkTitleSlug($data)) {
                return redirect()->back()->withInput($data)->withErrors(['title' => 'Автоматичното генериране на слъг резултира в дублиране. Въведе уникален слъг или променете името, така че да не се пресича със съществуващ такъв.']);
            }
        }
        $blogPost = $this->blogPostService->store($data);
        $blogPost->optimizeImages();

        return redirect()->route('admin.blog-posts.index')->with('success', 'Постът беше добавен.');
    }

    public function edit(BlogPost $blogPost)
    {
        return view('admin.blog-posts.edit', compact("blogPost"));
    }

    public function update(UpdateBlogPostRequest $request, BlogPost $blogPost)
    {
        $data = $request->all();

        if (blank($request->slug)) {
            if ($this->blogPostService->checkTitleSlug($data, $blogPost)) {
                return redirect()->back()->withInput($data)->withErrors(['title' => 'Автоматичното генериране на слъг резултира в дублиране. Въведе уникален слъг или променете името, така че да не се пресича със съществуващ такъв.']);
            }
        }
        $blogPost = $this->blogPostService->update($data, $blogPost);
        $blogPost->optimizeImages();

        return redirect()->route('admin.blog-posts.index')->with('success', 'Постът беше редактиран.');
    }

    public function destroy(BlogPost $blogPost)
    {
        $blogPost->deleteImage();
        $blogPost->deleteOgImage();
        $blogPost->delete();

        return response()->json(['success' => true, 'message' => 'Постът беше изтрит.']);
    }
}
