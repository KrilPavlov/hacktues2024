<?php

namespace App\Console\Commands;

use App\Models\Item;
use Illuminate\Console\Command;

class ExportProductsB2bCsv extends Command
{
    protected $signature = 'generate:products-export-b2b-csv {--warehouse=}';
    protected $description = 'Generate b2b CSV products export';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $warehouse = $this->option('warehouse');

        $items = Item::withoutGlobalScopes()->published()->whereIn('visibility', [0, 2])->where('qty', '>', 0)->get();

        if ($warehouse) {
            $items = $items->map(function (Item $item) use ($warehouse) {
                $quantity = $item->isAvailableInWarehouse($warehouse);
                if ($quantity !== false && (($warehouse == 9 && $quantity > 10) || ($warehouse == 3 && $quantity > 5) || ($warehouse != 9 && $warehouse != 3 && $quantity > 0))) {
                    if ($item->published) {
                        $item->available_quantity = $quantity;
                        return $item;
                    }
                }
                return null;
            })->filter();
        }

        $csvData = [];
        $csvData[] = [
            'ID', 'Manufacturer', 'Name', 'Code', 'URL', 'Price', 'Category', 'Description', 'Delivery Time', 'Delivery Cost', 'Quantity', 'Image_1', 'Image_2', 'Image_3'
        ];

        foreach ($items as $item) {
            $images = $item->media()->limit(3)->get()->pluck('url')->toArray();
            $csvData[] = [
                $item->id,
                $item->brand ? decode_string($item->brand->name) : '',
                decode_string($item->name),
                $item->code,
                route('items.show', $item->url),
                $item->getFinalPrice(),
                $item->getCategoryForExport(),
                $item->getDescriptionForExport(),
                $item->getDeliveryTime(),
                '2.02',
                $item->available_quantity,
                $images[0] ?? '',
                $images[1] ?? '',
                $images[2] ?? ''
            ];
        }

        $filename = $warehouse ? 'b2b-export-warehouse-' . $warehouse . '.csv' : 'b2b-export.csv';

        $file = fopen(public_path($filename), 'w');
        foreach ($csvData as $line) {
            fputcsv($file, $line);
        }
        fclose($file);

        $this->info('CSV export generated successfully at ' . public_path($filename));
    }
}
