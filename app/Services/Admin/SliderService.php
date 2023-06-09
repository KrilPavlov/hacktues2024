<?php

namespace App\Services\Admin;

use App\Models\HomeSlider;
use App\Traits\Image as ImageTrait;

class SliderService
{
    use ImageTrait;

    public function store(array $data)
    {
        $slider = new HomeSlider;
        $slider->name = $data['name'];
        $slider->published = $data['published'];
        $slider->position = $data['position'];
        $slider->url = $data['url'];

        if (array_key_exists('image', $data)) {
            $slider->image = $this->saveImage('slider_images', $data['image']);
        }
        if (array_key_exists('image_mobile', $data)) {
            $slider->image_mobile = $this->saveImage('slider_images', $data['image_mobile']);
        }

        $slider->image_alt_text = $data['image_alt_text'];
        $slider->text = $data['text'];
        $slider->button_text = $data['button_text'];
        $slider->save();
    }

    public function update(array $data, HomeSlider $slider)
    {
        $slider->name = $data['name'];
        if (array_key_exists('published', $data)) {
            $slider->published = $data['published'];
        } else {
            $slider->published = false;
        }
        $slider->position = $data['position'];
        $slider->url = $data['url'];

        if (array_key_exists('image', $data)) {
            $slider->deleteImage();
            $slider->image = $this->saveImage('slider_images', $data['image']);
        }
        if (array_key_exists('image_mobile', $data)) {
            $slider->deleteImageMobile();
            $slider->image_mobile = $this->saveImage('slider_images', $data['image_mobile']);
        }

        $slider->image_alt_text = $data['image_alt_text'];
        $slider->text = $data['text'];
        $slider->button_text = $data['button_text'];
        $slider->save();
    }
}
