<?php


namespace App\Traits;


use Illuminate\Support\Facades\Storage;
use App\Models\Item;
use App\Models\ItemMedia;
use Illuminate\Support\Str;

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

    private function storeProductImages(Item $item)
    {
        $files = Storage::disk('dropzone_images')->files();
        foreach ($files as $filePath) {
            $fileName = pathinfo($filePath, PATHINFO_FILENAME);
            $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
            $image = $fileName . '.' . $fileExtension;
            $new_image = $this->hashDropzoneImage($fileExtension, $item);
            $destinationFilePath = "items_images/$item->id/$new_image";
            if (Storage::disk('dropzone_images')->exists($filePath)) {
                Storage::disk('public')->move("void/{$filePath}", $destinationFilePath);

                $item_media = new ItemMedia;
                $item_media->item = $item->id;
                $item_media->image = $new_image;
                $item_media->save();
            }
        }
    }

    private function hashDropzoneImage($fileExtension, Item $item)
    {
        $number = ItemMedia::where('item', $item->id)->count();
        $name = substr(Str::slug($item->name), 0, 25);

        do {
            ++$number;
            $is_exists = ItemMedia::where('item', $name . '-' . $number . '.' . $fileExtension)->exists();
            if (!$is_exists) {
                $name .= '-' . $number . '.' . $fileExtension;
            }
        } while ($is_exists);
        return $name;
    }

    private function deleteStorageImages($storage) {
        $files = Storage::disk($storage)->files();
        foreach ($files as $file) {
            Storage::disk($storage)->delete($file);
        }
    }
}
