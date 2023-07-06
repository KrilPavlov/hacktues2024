<?php


namespace App\Services\Admin;


use App\Models\HomeBanner;
use App\Traits\Image as ImageTrait;
use Illuminate\Support\Str;

class BannerService
{
    use ImageTrait;

    public function store(array $data)
    {
        $banner = new HomeBanner;

        $banner->name = $data['name'];
        $banner->text = $data['text'];
        $banner->image_alt_text = $data['image_alt_text'];
        $banner->mobile_image_alt_text = $data['mobile_image_alt_text'];
        $banner->link = $data['link'];
        $banner->target = $data['target'];
        $banner->position = $data['position'];

        if (array_key_exists('image', $data)) {
            $banner->image = $this->saveImage('banner_images', $data['image']);
        }
        if (array_key_exists('image_mobile', $data)) {
            $banner->image_mobile = $this->saveImage('banner_images', $data['image_mobile']);
        }

        if (array_key_exists('active', $data)) {
            $banner->active = $data['active'];
        } else {
            $banner->active = false;
        }

        $banner->save();

        return $banner;
    }

    public function update(array $data, HomeBanner $banner)
    {
        $banner->name = $data['name'];
        $banner->text = $data['text'];
        $banner->image_alt_text = $data['image_alt_text'];
        $banner->mobile_image_alt_text = $data['mobile_image_alt_text'];
        $banner->link = $data['link'];
        $banner->target = $data['target'];
        $banner->position = $data['position'];

        if (array_key_exists('image', $data)) {
            $banner->deleteImage();
            $banner->image = $this->saveImage('banner_images', $data['image']);
        }
        if (array_key_exists('image_mobile', $data)) {
            $banner->deleteImageMobile();
            $banner->image_mobile = $this->saveImage('banner_images', $data['image_mobile']);
        }

        if (array_key_exists('active', $data)) {
            $banner->active = $data['active'];
        } else {
            $banner->active = false;
        }
        $banner->save();

        return $banner;
    }
}
