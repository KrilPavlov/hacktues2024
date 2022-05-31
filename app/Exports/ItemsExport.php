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
            $item->categories->first()->name,
            $item->name,
            $item->getFinalPrice(),
            'RON',
            $item->description,
            $item->published,
            $item->quantity,
            1,
            100,
            $item->delivery,
            $item->getImagePath('Big'),
            $item->code,
            $item->name,
            $item->name,
            'Y'
        ];
    }

    public function headings(): array
    {
        return [
            'product_sku',
            'category_path',
            'product_name',
            'product_price',
            'product_currency',
            'product_desc',
            'published',
            'product_in_stock',
            'min_order_level',
            'max_order_level',
            'product_weight',
            'file_url',
            'file_ordering',
            'file_description',
            'file_title',
            'media_published'
        ];
    }
}
