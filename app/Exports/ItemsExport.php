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
        return [
            $item->code,
            $item->price,
            $item->name,
            $item->published,
            $item->url,
            $item->getFinalPrice()
        ];
    }

    public function headings(): array
    {
        return [
            'product_sku',
            'product_price',
            'product_name',
            'published',
            'slug',
            'product_discount'
        ];
    }
}
