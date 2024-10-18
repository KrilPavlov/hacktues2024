<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;


class CarmediaController extends Controller
{
    public function index()
    {
        $response = Http::get('https://carmedia.bg/product_feed.php?token=afaa7c229c4dd06cb858eb73296099f6&format=json');
        dd($response->json()[0]);
    }
}
