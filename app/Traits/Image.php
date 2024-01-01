<?php


namespace App\Traits;


use Illuminate\Support\Facades\Storage;
use App\Models\Item;
use App\Models\ItemMedia;
use App\Models\ItemMediaB2b;
use Illuminate\Support\Str;

trait Image
{
    private function saveImage($disk, $img, $folder = '')
    {
        $imageName = $this->hashImageName($img);
        Storage::disk($disk)->putFileAs($folder, $img, $imageName);

        return $imageName;
    }

    private function deleteImage($disk, $path, $image_name)
    {
        if (Storage::disk($disk)->exists($path .'/'. $image_name)) {
            Storage::disk($disk)->delete($path.'/'.$image_name);
        }
        return true;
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
            $destinationFilePath = "Images/Items/$new_image";
            if (Storage::disk('dropzone_images')->exists($filePath)) {
                Storage::disk('public')->move("void/{$filePath}", $destinationFilePath);

                $item_media = new ItemMedia;
                $item_media->item = $item->id;
                $item_media->image = $new_image;
                $item_media->sort = 1;
                $item_media->save();
            }
        }
    }
    private function storeProductB2bImages(Item $item)
    {
        $files = Storage::disk('dropzone_images')->files('b2b');
        foreach ($files as $filePath) {
            $fileName = pathinfo($filePath, PATHINFO_FILENAME);
            $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
            $image = $fileName . '.' . $fileExtension;
            $new_image = $this->hashDropzoneImage($fileExtension, $item, true);
            $destinationFilePath = "Images/Items/$new_image";
            if (Storage::disk('dropzone_images')->exists( $filePath)) {
                Storage::disk('public')->move("void/{$filePath}", $destinationFilePath);

                $item_media = new ItemMediaB2b;
                $item_media->item = $item->id;
                $item_media->image = $new_image;
                $item_media->sort = 1;
                $item_media->save();
            }
        }
    }

    private function hashDropzoneImage($fileExtension, Item $item, $is_b2b = false)
    {
        $number = ItemMedia::where('item', $item->id)->count();
        $name = substr(Str::slug($item->name), 0, 25);

        do {
            ++$number;
            if($is_b2b){
                $is_exists = ItemMedia::where('item', $name . '-b2b-' . $number . '.' . $fileExtension)->exists();

            }else{
                $is_exists = ItemMedia::where('item', $name . '-' . $number . '.' . $fileExtension)->exists();
            }
            if (!$is_exists) {
                $name .= $is_b2b ? '-b2b-' : '-';
                $name .= $number . '.' . $fileExtension;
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
