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
        $now = time();
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<Products>' . PHP_EOL;

        $items = Item::where('bazar', 1)->get();

        foreach ($items as $item) {
            $cat = '';
            if($item->categories()->count() > 0) {
                $categories = $item->categories()->distinct('category')->get();

                foreach ($categories as $category) {
                    $cat .= (empty($cat)) ? '' : ' | ';

                    if($category->sub != null && ($category->parent()->count() > 0)) {
                        if($category->parent->sub != null) {
                            $last = Category::find($category->parent->sub);
                            $cat .= $last->name . ' > ' . $category->parent->name . ' > ' . $category->name;
                        } else {
                            $cat .= $category->parent->name . ' > ' . $category->name;
                        }
                    } else {
                        $cat .= $category->name;
                    }

                }
            }

            if($item->promo != null) {
                if($item->fdate != null && $item->tdate != null) {
                    $price = ($now >= $item->fdate && $now <= $item->tdate) ? $item->promo : $item->price;
                } else {
                    $price = $item->promo;
                }
            } else {
                $price = $item->price;
            }

            if($item->types()->count() > 0) {
                $itemsTotal = $item->types->sum('quantity');
                $qty = ($itemsTotal > 0 && $item->status != 3) ? '2 работни дни' : 'NO';
            } else {
                $qty = ($item->quantity > 0 && $item->status != 3) ? '2 работни дни' : 'NO';
            }

            $brandName = $item->brand()->first() ? $item->brand->name : '';

            $xml .=
                '<Product>' . PHP_EOL .
                '<Identifier>' . $item->id . '</Identifier>' . PHP_EOL .
                '<Manufacturer>' . $this->decodeString($brandName) . '</Manufacturer>' . PHP_EOL .
                '<Name>' . $this->decodeString($item->name) . '</Name>' . PHP_EOL .
                '<Product_url>https://maxauto24.com/' . $item->url . '/</Product_url>' . PHP_EOL .
                '<Price>' . number_format($price, 2) . '</Price>' . PHP_EOL .
                '<Category>' . $cat . '</Category>' . PHP_EOL .
                '<Description>' . $this->decodeString($item->text . '<br /><br />' . $item->description) . '</Description>' . PHP_EOL .
                '<Delivery_Time>' . $qty . '</Delivery_Time>' . PHP_EOL .
                '<Delivery_Cost>3.95</Delivery_Cost>' . PHP_EOL;

            if($item->ean != null) {
                $xml .= '<EAN_code>' . $item->ean . '</EAN_code>' . PHP_EOL;
            }

            if($item->media()->count() > 0){
                $count = 0;
                $medias = $item->getMedia(3);

                foreach ($medias as $media){
                    $count++;
                    $imgName = 'image_url' . (($count > 1) ? '_' . $count : '');

                    $xml .= '<' . $imgName . '>https://maxauto24.com/Images/Items/Big/' . $media->image . '</' . $imgName . '>' . PHP_EOL;
                }
            }

            $xml .='</Product>' . PHP_EOL;
        }

        $xml .= '</Products>' . PHP_EOL;
        file_put_contents(public_path('export.xml'), $xml);
    }


    private function decodeString($text){
        return htmlspecialchars(preg_replace("/&#?[a-z0-9]+;/i","",strip_tags(html_entity_decode($text))), ENT_XML1, 'UTF-8');
    }
}
