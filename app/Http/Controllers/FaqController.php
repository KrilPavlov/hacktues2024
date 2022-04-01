<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = DB::table('faq')->where('published', 1)->orderBy('sort')->get();

        return view('infoPages.faq', compact("faqs"));
    }
}
