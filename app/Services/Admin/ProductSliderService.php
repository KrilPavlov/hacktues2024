<?php

namespace App\Services\Admin;

use App\Models\HomeProductSlider;

class ProductSliderService
{
    public function store(array $data)
    {
        $productSlider = new HomeProductSlider;
        $productSlider->title = $data['title'];
        $productSlider->active = array_key_exists('active', $data) ? $data['active'] : false;
        $productSlider->show_price = array_key_exists('show_price', $data) ? $data['show_price'] : false;
        $productSlider->show_view_btn = array_key_exists('show_view_btn', $data) ? $data['show_view_btn'] : false;
        $productSlider->show_quantity = array_key_exists('show_quantity', $data) ? $data['show_quantity'] : false;
        $productSlider->products_count = $data['products_count'];
        $productSlider->type = $data['type'];
        $productSlider->order = $data['order'];
        $productSlider->category_id = $data['category'];
        $productSlider->brand_id = $data['brand'];
        $productSlider->save();

        if (array_key_exists('products', $data)) {
            $productSlider->items()->sync($data['products']);
        }

        return $productSlider;
    }

    public function update(array $data, HomeProductSlider $productSlider)
    {
        $productSlider->title = $data['title'];
        $productSlider->active = array_key_exists('active', $data) ? $data['active'] : false;
        $productSlider->show_price = array_key_exists('show_price', $data) ? $data['show_price'] : false;
        $productSlider->show_view_btn = array_key_exists('show_view_btn', $data) ? $data['show_view_btn'] : false;
        $productSlider->show_quantity = array_key_exists('show_quantity', $data) ? $data['show_quantity'] : false;
        $productSlider->products_count = $data['products_count'];
        $productSlider->type = $data['type'];
        $productSlider->order = $data['order'];
        $productSlider->category_id = $data['category'];
        $productSlider->brand_id = $data['brand'];
        $productSlider->save();

        if (array_key_exists('products', $data)) {
            $productSlider->items()->sync($data['products']);
        }

        return $productSlider;
    }
}
