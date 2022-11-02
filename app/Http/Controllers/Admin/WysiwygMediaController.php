<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WysiwygMediaController extends Controller
{
    public function store(Request $request)
    {
        if ($request->has('file')) {
            $img = $request->file;
            $image_name = $this->hashImageName($img);
            Storage::disk('wysiwyg_media')->putFileAs('', $img, $image_name);
        }

        return response()->json(['location' => asset('storage/media/'.$image_name)]);
    }

    private function hashImageName($image)
    {
        return md5($image->getClientOriginalName() . uniqid('weband')) . '.' . $image->getClientOriginalExtension();
    }
}
