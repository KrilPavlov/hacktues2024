<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Services\PaginationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class FavoriteController extends Controller
{
    /**
     * @var PaginationService
     */
    private $paginationService;

    public function __construct(PaginationService $paginationService)
    {
        $this->paginationService = $paginationService;
        $this->middleware('auth')->only('index');
    }

    public function index($page = 1)
    {
        $listType = Cookie::get('types');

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

        $itemsOnPages = Auth::user()->favoriteItems()->count();
        $allPages = ceil($itemsOnPages / $show);

        $pages = $this->paginationService->getPages($page, $allPages);

        $items = Auth::user()
            ->favoriteItems()
            ->select('items.*')
            ->offset($offset)
            ->limit($show)
            ->customOrder($sort)
            ->get();

        $altCount = 1;

        if (isB2b()) {
            return view('auth.favorite-b2b', compact("items", "showOptions", "sortOptions", "show", "sort", "listType", "altCount", "page", "allPages", "pages"));
        }

        return view('auth.favorite', compact("items", "showOptions", "sortOptions", "show", "sort", "listType", "altCount", "page", "allPages", "pages"));
    }

    public function like(Request $request)
    {
        if ($request->has('id')) {
            if (Auth::check()) {
                if (Auth::user()->favoriteItems->contains('id', $request->id)) {
                    Auth::user()->favoriteItems()->detach($request->id);
                    return 'no';
                } else {
                    Auth::user()->favoriteItems()->attach($request->id);
                    return 'yes';
                }
            }

            if ($request->session()->has('likes')) {
                $likes = $request->session()->get('likes');
                if (is_array($likes) && array_key_exists($request->id, $likes)) {
                    unset($likes[$request->id]);
                    $request->session()->put('likes', $likes);
                    return 'no';
                }

                $likes[$request->id] = 1;
                $request->session()->put('likes', $likes);
                return 'yes';
            }

            $request->session()->get('likes', [$request->id => 1]);
            return 'yes';
        }

        return 'error 1';
    }
}
