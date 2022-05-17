<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ItemsExport implements FromCollection, WithMapping, WithHeadings
{
    private $limit;

    public function __construct($limit = 10)
    {
        $this->limit = $limit;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Item::limit($this->limit)->get();
    }

    /**
     * @var Item $item
     */
    public function map($item): array
    {
        $brandName = null;

        if ($item->brand) {
            $brandName = $item->brand->name;
        }

        return [
            $item->code,
            $brandName,
            $item->name,
            removeVat($item->getFinalPrice()),
            $item->getFinalPrice(),
            $item->getFinalPrice(),
            'RON',
            $item->categories->first()->name,
            $item->published,
            $item->quantity,
            1,
            100,
            $item->description,
            $item->delivery,
            $item->getImagePath('Big'),
            $item->getImagePath('Medium'),
            1
        ];
    }

    public function headings(): array
    {
        return [
            'product_sku',
            'manufacturer_name',
            'product_name',
            'product_price',
            'price_with_tax',
            'custom_price',
            'product_currency',
            'category_path',
            'published',
            'product_in_stock',
            'min_order_level',
            'max_order_level',
            'product_desc',
            'product_weight',
            'file_url',
            'file_url_thumb',
            'media_published'
        ];
    }
}
