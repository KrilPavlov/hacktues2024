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
        //        $this->middleware('auth');
    }

    public function store(Request $request, Item $item)
    {
        $request->validate(
            [
                'text' => 'required',
                'vote' => 'required',
                'username' => 'required',
                'id' => 'required'
            ],
            [
                'text.required' => 'Моля въведете текс.',
                'vote.required' => 'Моля изберете оценка.'
            ]
        );
        if (Auth::check()) {
            $review = ItemReview::where('user', Auth::user()->id)->where('item', $item->id)->first();
        } else {
            $review = ItemReview::where('user_ip', $request->getClientIp())->where('item', $item->id)->first();
        }

        if (!$review) {
            $review = new ItemReview;
        }

        if (Auth::check()) {
            $review->user = Auth::user()->id;
        }
        $review->vote = $request->vote;
        $review->text = $request->text;
        $review->date = time();
        $review->item = $item->id;
        $review->username = $request->username;
        $review->user_ip = $request->getClientIp();
        $review->save();

        $item->saveAverageRating();

        return redirect()->back()->with('success', 'Отзивът беше запазен успешно.');
    }
}
