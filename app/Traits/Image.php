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
        if (Storage::disk($disk)->exists($path . '/' . $image_name)) {
            Storage::disk($disk)->delete($path . '/' . $image_name);
        }
        return true;
    }

    private function hashImageName($image)
    {
        return md5($image->getClientOriginalName() . uniqid('weband')) . '.' . $image->getClientOriginalExtension();
    }

    private function storeProductImages(Item $item, $folderName = '')
    {
        if (Storage::disk('dropzone_images')->exists($folderName)) {
            $files = Storage::disk('dropzone_images')->files($folderName);
            foreach ($files as $filePath) {
                $fileName = pathinfo($filePath, PATHINFO_FILENAME);
                $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
                $image = $fileName . '.' . $fileExtension;
                $new_image = $this->hashDropzoneImage($fileExtension, $item);
                $destinationSmallFilePath = "Images/Items/Small/$new_image";
                $destinationMediumFilePath = "Images/Items/Medium/$new_image";
                $destinationBigFilePath = "Images/Items/Big/$new_image";
                if (Storage::disk('dropzone_images')->exists($filePath)) {
                    $this->deleteImage('my_public', null, $destinationSmallFilePath);
                    $this->deleteImage('my_public', null, $destinationMediumFilePath);
                    $this->deleteImage('my_public', null, $destinationBigFilePath);

                    Storage::disk('my_public')->copy("Images/void/{$filePath}", $destinationSmallFilePath);
                    Storage::disk('my_public')->copy("Images/void/{$filePath}", $destinationMediumFilePath);
                    Storage::disk('my_public')->move("Images/void/{$filePath}", $destinationBigFilePath);


                    $item_media = new ItemMedia;
                    $item_media->item = $item->id;
                    $item_media->image = $new_image;
                    $item_media->alt = str_replace('.' . $fileExtension, '', $new_image);
                    $item_media->sort = 1;
                    $item_media->save();
                }
            }
        }
    }
    private function storeProductB2bImages(Item $item, $folderName = '')
    {
        if (Storage::disk('dropzone_images')->exists($folderName)) {
            $files = Storage::disk('dropzone_images')->files($folderName . '\b2b');
            foreach ($files as $filePath) {
                $fileName = pathinfo($filePath, PATHINFO_FILENAME);
                $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
                $image = $fileName . '.' . $fileExtension;
                $new_image = $this->hashDropzoneImage($fileExtension, $item, true);
                $destinationFilePath = "Images/Items/$new_image";
                $destinationBigFilePath = "Images/Items/Big/$new_image";
                if (Storage::disk('dropzone_images')->exists($filePath)) {
                    $this->deleteImage('my_public', null, $destinationFilePath);
                    $this->deleteImage('my_public', null, $destinationBigFilePath);

                    Storage::disk('my_public')->copy("Images/void/{$filePath}", $destinationFilePath);
                    Storage::disk('my_public')->move("Images/void/{$filePath}", $destinationBigFilePath);

                    $item_media = new ItemMediaB2b;
                    $item_media->item = $item->id;
                    $item_media->image = $new_image;
                    $item_media->alt = str_replace('.' . $fileExtension, '', $new_image);
                    $item_media->sort = 1;
                    $item_media->save();
                }
            }
        }
    }

    private function hashDropzoneImage($fileExtension, Item $item, $is_b2b = false)
    {
        $number = ItemMedia::where('item', $item->id)->count();
        $name = substr(Str::slug($item->name), 0, 25);

        do {
            ++$number;
            $new_name = $name;
            $new_name .= $is_b2b ? '-b2b-' : '-';
            $new_name .=  $item->id . '-' . $number . '.' . $fileExtension;
            $is_exists = ItemMedia::where('image', $new_name)->exists();
            if (!$is_exists) {
                $name = $new_name;
            }
        } while ($is_exists);
        return $name;
    }

    private function deleteStorageImages($storage)
    {
        $directories = Storage::disk($storage)->directories();
        foreach ($directories as $directory) {
            Storage::disk($storage)->deleteDirectory($directory);
        }
    }
}
