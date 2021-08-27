<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Auth;
use App\Models\ItemReview;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, Item $item)
    {
        $review = ItemReview::where('user', Auth::user()->id)->where('item', $item->id)->first();

        if (!$review) {
            $review = new ItemReview;
        }

        $review->vote = $request->vote;
        $review->text = $request->text;
        $review->date = time();
        $review->item = $item->id;
        $review->user = Auth::user()->id;
        $review->save();

        $item->saveAverageRating();

        return redirect()->back()->with('success', 'Отзивът беше запазен успешно.');
    }
}
