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

        $query = Item::withoutGlobalScopes()
            ->published()
            ->whereIn('visibility', [0, 2])
            ->where('qty', '>', 0)
            ->with(['media' => function ($query) {
                $query->limit(3)->orderBy('sort');
            }, 'brand']);

        $filename = $warehouse ? 'b2b-export-warehouse-' . $warehouse . '.csv' : 'b2b-export.csv';
        $file = fopen(public_path($filename), 'w');

        // Write CSV header
        fputcsv($file, [
            'ID', 'Manufacturer', 'Name', 'Code', 'URL', 'Price', 'Category', 'Description', 'Delivery Time', 'Delivery Cost', 'Quantity', 'Image_1', 'Image_2', 'Image_3'
        ]);

        // Process items in chunks to avoid memory exhaustion
        $query->chunkById(500, function ($items) use ($warehouse, $file) {
            foreach ($items as $item) {
                if ($warehouse) {
                    $quantity = $item->isAvailableInWarehouse($warehouse);
                    $isValid = $quantity !== false && (
                        ($warehouse == 9 && $quantity > 10) 
                        || ($warehouse == 3 && $quantity > 5) 
                        || ($warehouse != 9 && $warehouse != 3 && $quantity > 0)
                    );

                    if (!$isValid || !$item->published) {
                        continue;
                    }

                    $item->available_quantity = $quantity;
                } else {
                    $item->available_quantity = $item->qty;
                }

                // Get images using getBig() method (already loaded via eager loading)
                $images = [];
                foreach ($item->media->take(3) as $media) {
                    $images[] = $media->getBig();
                }

                fputcsv($file, [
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
                ]);
            }
        });

        fclose($file);

        $this->info('CSV export generated successfully at ' . public_path($filename));
    }
}
