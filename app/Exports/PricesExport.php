<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PricesExport implements FromCollection, WithMapping, WithHeadings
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
            'Default Shopper Group',
            '',
            $item->getFinalPrice(),
            'RON',
            1,
            100
        ];
    }

    public function headings(): array
    {
        return [
            'product_sku',
            'shopper_group_name',
            'shopper_group_name_new',
            'product_price',
            'product_currency',
            'price_quantity_start',
            'price_quantity_end'
        ];
    }
}
