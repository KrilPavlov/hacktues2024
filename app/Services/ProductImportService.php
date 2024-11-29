<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Support\Str;

class ProductImportService
{
    public function import(array $products)
    {
        foreach ($products as $product) {
            $item = Item::where('carmedia_id', $product['id_product'])->first();

            if (!$item) {
                $item = new Item();
                $item->carmedia_id = $product['id_product'];
                $item->name = $product['name'];
                $item->url = $this->generateSlug($product['name']);

            }
        }
    }

    // TODO Extract to a helper
    private function generateSlug($name)
    {
        $slug = 'pr-' . Str::slug($name);
        $count = Item::where('url', $slug)->count();
        if ($count > 0) {
            $slug = $slug . '-' . $count;
        }
        return $slug;
    }
}
