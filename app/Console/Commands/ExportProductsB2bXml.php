<?php

namespace App\Console\Commands;

use App\Models\Item;
use Illuminate\Console\Command;

class ExportProductsB2bXml extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:products-export-b2b-xml {--warehouse=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate b2b xml products export';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $warehouse = $this->option('warehouse');

        $query = Item::withoutGlobalScopes()
            ->published()
            ->whereIn('visibility', [0, 2])
            ->where('qty', '>', 0);

        $path = public_path(
            $warehouse
                ? 'b2b-export-warehouse-' . $warehouse . '.xml'
                : 'b2b-export.xml'
        );

        $handle = fopen($path, 'w');

        fwrite($handle, '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL);
        fwrite($handle, '<Products>' . PHP_EOL);

        $query->chunkById(500, function ($items) use ($warehouse, &$handle) {
            foreach ($items as $item) {

                if ($warehouse) {
                    $quantity = $item->isAvailableInWarehouse($warehouse);

                    $isValid =
                        $quantity !== false
                        && (
                            ($warehouse == 9 && $quantity > 10)
                            || ($warehouse == 3 && $quantity > 5)
                            || ($warehouse == 1 && $quantity > 3)
                            || ($warehouse != 9 && $warehouse != 3 && $warehouse != 1 && $quantity > 0)
                        );

                    if (! $isValid || ! $item->published) {
                        continue;
                    }

                    $item->available_quantity = $quantity;
                } else {
                    $item->available_quantity = $item->qty;
                }

                $xml = '<Product>' . PHP_EOL;
                $xml .= '<Identifier>' . $item->id . '</Identifier>' . PHP_EOL;

                if ($item->brand) {
                    $xml .= '<Manufacturer>' . decode_string($item->brand->name) . '</Manufacturer>';
                } else {
                    $xml .= '<Manufacturer></Manufacturer>';
                }

                $xml .= '<Name>' . decode_string($item->name) . '</Name>';
                $xml .= '<Code>' . $item->code . '</Code>';
                $xml .= '<Product_url>' . route('items.show', $item->url) . '</Product_url>';
                $xml .= '<Price>' . $item->getFinalPrice() . '</Price>';
                $xml .= '<Category>' . $item->getCategoryForExport() . '</Category>';
                $xml .= '<Description>' . $item->getDescriptionForExport() . '</Description>';
                $xml .= '<Delivery_Time>' . $item->getDeliveryTime() . '</Delivery_Time>';
                $xml .= '<Delivery_Cost>2.02</Delivery_Cost>';
                $xml .= '<Quantity>' . $item->available_quantity . '</Quantity>';

                foreach ($item->media()->limit(3)->get() as $key => $media) {
                    $xml .= '<Image_' . ($key + 1) . '>' . $media->getBig() . '</Image_' . ($key + 1) . '>';
                }

                $xml .= '</Product>' . PHP_EOL;

                fwrite($handle, $xml);
            }
        });

        fwrite($handle, '</Products>');
        fclose($handle);
    }
}
