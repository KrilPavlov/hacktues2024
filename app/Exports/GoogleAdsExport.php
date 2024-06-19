<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GoogleAdsExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    public function query()
    {
        return Item::query()->where('quantity', '>', 0);
    }

    /**
     * @var Item $item
     */
    public function map($item): array
    {
        if ($item->hasPromo()) {
            $sale = $item->getFinalPrice() . ' BGN';
        } else {
            $sale = '';
        }

        if ($item->getFirstCategory()) {
            $cat = $item->getFirstCategory()->name;
        } else {
            $cat = '';
        }

        return [
            $item->id,
            $item->name,
            route('items.show', $item->url),
            $item->getImagePath(),
            $item->getBrandName(),
            'Бърза доставка в рамките на 1-3 работни дни',
            $cat,
            priceFormat($item->price) . ' BGN',
            $sale
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'item title',
            'Final URL',
            'Image URL',
            'Item subtitle',
            'Item description',
            'Item Category',
            'Price',
            'Sale Price'
        ];
    }
}
