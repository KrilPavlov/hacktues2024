<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Console\Command;

class ExportProductsXml extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:products-export-xml';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate xml products export';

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
        $path = public_path('export.xml');

        file_put_contents(
            $path,
            '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL .
                '<Products>' . PHP_EOL
        );

        Item::published()
            ->where('bazar', 1)
            ->chunkById(500, function ($items) use ($path) {
                $xmlChunk = '';

                foreach ($items as $item) {
                    $xmlChunk .= '<Product>' . PHP_EOL;
                    $xmlChunk .= '<Identifier>' . $item->id . '</Identifier>' . PHP_EOL;

                    if ($item->brand) {
                        $xmlChunk .= '<Manufacturer>' . decode_string($item->brand->name) . '</Manufacturer>';
                    } else {
                        $xmlChunk .= '<Manufacturer></Manufacturer>';
                    }

                    $xmlChunk .= '<Name>' . decode_string($item->name) . '</Name>';
                    $xmlChunk .= '<Product_url>' . route('items.show', $item->url) . '</Product_url>';
                    $xmlChunk .= '<Price>' . $item->getFinalPrice() . '</Price>';
                    $xmlChunk .= '<Category>' . $item->getCategoryForExport() . '</Category>';
                    $xmlChunk .= '<Description>' . $item->getDescriptionForExport() . '</Description>';
                    $xmlChunk .= '<Delivery_Time>' . $item->getDeliveryTime() . '</Delivery_Time>';
                    $xmlChunk .= '<Delivery_Cost>3.95</Delivery_Cost>';

                    foreach ($item->media()->limit(3)->get() as $key => $media) {
                        $xmlChunk .= '<Image_' . ($key + 1) . '>' . $media->getBig() . '</Image_' . ($key + 1) . '>';
                    }

                    $xmlChunk .= '</Product>' . PHP_EOL;
                }

                file_put_contents($path, $xmlChunk, FILE_APPEND);
            });

        file_put_contents($path, '</Products>', FILE_APPEND);
    }
}
