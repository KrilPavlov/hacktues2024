<?php

namespace App\Http\Controllers;

use App\Traits\HttpRetryTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;


class CarmediaController extends Controller
{
    use HttpRetryTrait;
    
    public function index()
    {
        $response = $this->makeHttpRequestWithRetry(function() {
            return Http::get('https://carmedia.bg/product_feed.php?token=afaa7c229c4dd06cb858eb73296099f6&format=json');
        }, 'Carmedia', 'product_feed');
        
        return $response->json();
    }
}
