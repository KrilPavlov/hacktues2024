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
        $items = Item::published()->where('bazar', 1)->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<Products>' . PHP_EOL;

        foreach ($items as $item) {
            $xml .= '<Product>' . PHP_EOL;
            $xml .= '<Identifier>' . $item->id . '</Identifier>' . PHP_EOL;

            if ($item->brand) {
                $xml .= '<Manufacturer>'.decode_string($item->brand->name).'</Manufacturer>';
            } else {
                $xml .= '<Manufacturer></Manufacturer>';
            }

            $xml .= '<Name>'.decode_string($item->name).'</Name>';
            $xml .= '<Product_url>'.route('items.show', $item->url).'</Product_url>';
            $xml .= '<Price>'.$item->getFinalPrice().'</Price>';
            $xml .= '<Category>'.$item->getCategoryForExport().'</Category>';
            $xml .= '<Description>'.$item->getDescriptionForExport().'</Description>';
            $xml .= '<Delivery_Time>'.$item->getDeliveryTime().'</Delivery_Time>';
            $xml .= '<Delivery_Cost>3.95</Delivery_Cost>';

            foreach ($item->media()->limit(3)->get() as $key => $media) {
                $xml .= '<Image_'.($key+1).'>'.$media->getBig().'</Image_'.($key+1).'>';
            }

            $xml .= '</Product>' . PHP_EOL;
        }

        $xml .= '</Products>';

        file_put_contents(public_path('export.xml'), $xml);
    }
}
