<?php

namespace App\Http\Controllers;
use App\Traits\Image;
use Illuminate\Support\Facades\DB;
use App\Models\Item;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


use Illuminate\Http\Request;

class DropzoneImageController extends Controller
{
    use Image;
    private function hashFileName($file)
    {
        return md5($file->getClientOriginalName()) . '.' . $file->getClientOriginalExtension();
    }

    public function store(Request $request)
    {
        try {
            if ($request->hasFile('file') && $request->file->isValid()) {
                $file = $request->file;
                $file_name = $this->hashFileName($file);
                Storage::disk('dropzone_images')->putFileAs($request->dropzone_images_folder, $file, $file_name);
                return $file_name;
            }

            throw new \Exception('Invalid file');
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
    public function storeB2b(Request $request)
    {
        try {
            if ($request->hasFile('file') && $request->file->isValid()) {
                $file = $request->file;
                $file_name = $this->hashFileName($file);
                Storage::disk('dropzone_images')->putFileAs($request->dropzone_images_folder, $file, 'b2b/' . $file_name);
                return $file_name;
            }

            throw new \Exception('Invalid file');
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function destroy($filename){
        $file = Storage::disk('dropzone_images')->get($filename);
        Storage::disk('void')->delete($file);
    }
}
