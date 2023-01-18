<?php


namespace App\Traits;


use Illuminate\Support\Facades\Storage;

trait Image
{
    private function saveImage($disk, $img, $folder = '')
    {
        $imageName = $this->hashImageName($img);
        Storage::disk($disk)->putFileAs($folder, $img, $imageName);

        return $imageName;
    }

    private function hashImageName($image)
    {
        return md5($image->getClientOriginalName() . uniqid('weband')) . '.' . $image->getClientOriginalExtension();
    }
}
