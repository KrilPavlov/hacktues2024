<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Brand;

use App\Models\Item;
use App\Models\ItemMedia;
use App\Models\ItemType;
use App\Models\LinsonmotoCategory;
use App\Models\LinsonmotoProduct;
use App\Models\Seo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class LinsonmotoImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    public $tries   = 5;      // or set via --tries on the worker
    public $backoff = 60;     // seconds between retries (single int or [60,120,300])
    public $timeout = 3600;   // seconds; make this comfortably > worst-case handle() time


    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Store the xml file
        $email = 'contact@maxauto24.com';
        $pass = 'YKW-m8M-pzE-KZ9';

        if (!$email || !$pass) {
            $this->error('Липсва конфигурация за email или парола.');
            return Command::FAILURE;
        }

        //Set default values 
        Item::where('linsonmoto_id', '!=', null)->update(['quantity' => 0]);
        LinsonmotoProduct::query()->delete();

        $response = Http::asForm()->post('https://linsonmoto.bg/partners/download.php', [
            'email' => $email,
            'pass' => $pass,
        ]);

        if (!$response->ok()) {
            $this->error("HTTP грешка: " . $response->status());
            return Command::FAILURE;
        }
        $saved = Storage::put('linson/products.xml', $response->body());


        // Get the items form the file
        $xmlContent = Storage::get('linson/products.xml');

        $xml = simplexml_load_string($xmlContent, "SimpleXMLElement", LIBXML_NOCDATA);

        foreach ($xml as $item) {
            if ($this->isOk($item)) {
                LinsonmotoProduct::create(
                    [
                        'name' => $item->name,
                        'category' => $item->category,
                        'price' => floatval($item->sale_price),
                        'in_stock' => true,
                        'brand' => $item->brand,
                        'options' => $item->options,
                        'description' => $item->description,
                        'main_image' => $item->main_image_url,
                        'other_images' => $item->other_images,
                        'linsonmoto_id' => $item->vendor_ext_id
                    ]
                );
            }
        }

        // Create categories if needed
        $linsonmoto_categories = LinsonmotoProduct::pluck('category')->unique()->toArray();

        foreach ($linsonmoto_categories as $category) {
            if (!LinsonmotoCategory::where('category', $category)->exists()) {
                LinsonmotoCategory::create(
                    [
                        'category' => $category,
                    ]
                );
            }
        }
        // Create brand if needed
        $linsonmoto_items = LinsonmotoProduct::all();
        foreach ($linsonmoto_items as $item) {
            $brand = Brand::whereRaw('LOWER(name) = ?', [mb_strtolower($item->brand)])->first();
            if (!$brand) {
                $brand = Brand::create(
                    [
                        'type' => 1,
                        'class' => 0,
                        'url' => $this->getSlug($item->brand, \App\Models\Brand::class),
                        'name' => $item->brand,
                    ]
                );
            }

            // Create/Update Item
            $maxauto_item = Item::where('linsonmoto_id', $item->linsonmoto_id)->first();
            if ($maxauto_item) {
                $maxauto_item->quantity = 10;
                $maxauto_item->synced_at = now();
                $maxauto_item->save();
            } else {
                $maxauto_item = $this->createItem($item, $brand);
            }

            // Create/Update options
            if ($maxauto_item && $item->options) {
                $this->setVariations($maxauto_item, $item->options);
            }
        }
        return Command::SUCCESS;
    }

    public function createItem($data, $brand)
    {
        $linsonmoto_category = LinsonmotoCategory::where('category', $data->category)->first();
        if ($linsonmoto_category->category_id) {
            $item = new Item;
            $item->price = $data->price;
            $item->code = $data->linsonmoto_id;
            $item->manufacturer = $brand->id;
            $item->label = 'a:3:{s:10:"background";s:7:"#000000";s:5:"color";s:7:"#000000";s:4:"text";N;}';
            $item->url = $this->getSlug($data->name, Item::class);
            $item->name = $data->name;
            $item->description = $this->fixBrokenListItems($data->description);
            $item->quantity = 10;
            $item->status = 1;
            $item->visibility = 1;
            $item->published = true;
            $item->linsonmoto_id = $data->linsonmoto_id;
            $item->delivery = 1;
            $item->synced_at = now();
            $item->save();

            $this->setSeo($item);
            $this->setImages($item, $data);
            $item->categories()->attach($linsonmoto_category->category_id);

            return $item;
        }
        return null;
    }

    private function setImages($item, $data)
    {
        if ($data->main_image) {
            ItemMedia::create([
                'item' => $item->id,
                'image' => $data->main_image,
                'alt' => $item->name,
                'sort' => 1
            ]);
        }
        if ($data->other_images) {
            $other_images = explode(',', $data->other_images);
            $cnt = 2;
            foreach ($other_images as $image) {
                if ($image) {
                    ItemMedia::create([
                        'item' => $item->id,
                        'image' => $image,
                        'alt' => $item->name . '_' . $cnt,
                        'sort' => $cnt
                    ]);
                    ++$cnt;
                }
            }
        }
    }
    private function setVariations($item, $options)
    {
        ItemType::where('item', $item->id)->update(['quantity' => 0]);
        if ($options) {
            foreach (unserialize($options) as $option) {
                if (strtolower($option['stock']) === 'in stock') {
                    $exist_option = ItemType::where('name', $option['name'])
                        ->where('item', $item->id)
                        ->where('class', 2)->first();
                    if (!$exist_option) {
                        $exist_option = new ItemType;
                        $exist_option->item = $item->id;
                        $exist_option->class = 2;
                        $exist_option->price = 0;
                        $exist_option->quantity = 10;
                        $exist_option->name = $option['name'];
                        $exist_option->value = 'Конфигурация';
                        $exist_option->type_id = 0;
                        $exist_option->save();
                    }
                    $exist_option->quantity = 10;
                    $exist_option->class = 2;
                    $exist_option->save();
                }
            }
        }
        $item->quantity = ItemType::where('item', $item->id)->sum('quantity');
        $item->save();
    }
    private function setSeo($item)
    {
        $seo = Seo::where('type', 8)->where('value', $item->id)->first();
        if (!$seo) {
            $seo = new Seo;
            $seo->value = $item->id;
            $seo->type = 8;
        }
        $seo->seot = $item->name;
        $seo->seod = $this->cleanAndExtractSeoText($item->description);
        $seo->save();
    }
    public function getSlug($name, $model)
    {
        $slug = Str::slug($name);
        if ($model === Item::class) {
            $slug = 'pr-' . $slug;
        }
        $originalSlug = $slug;
        $counter = 1;

        while ($model::where('url', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }
        return $slug;
    }

    public function isOk($item)
    {
        return $item->stock != "Out of stock";
        // $name = trim((string) $item->name);
        // $category_name = mb_strtolower($item->category);
        // return $name && !blank($category_name) && $item->stock != "Out of stock"
        //     && !Str::contains($category_name,  'промоции')
        //     && !Str::contains($category_name,  'разпродажба')
        //     && !Str::contains($category_name,  'втора употреба')
        //     && !Str::contains($category_name,  'велосипеди')
        //     && !Str::contains($category_name,  'идеи за подарък')
        //     && !(Str::contains($category_name,  'мтв-вело')
        //         && Str::contains($category_name,  'стойки'))
        //     && !Str::contains($category_name,  'карбуратори');
    }

    private function fixBrokenListItems($html)
    {
        $html = html_entity_decode($html);

        $html = preg_replace('/<li>\s*<li>/', '<li>', $html);
        $html = preg_replace('/<\/li>\s*<\/li>/', '</li>', $html);

        $html = preg_replace('/<p>\s*<\/p>/', '', $html);

        return $html;
    }

    function cleanAndExtractSeoText($html, $maxLength = 160)
    {
        $html = preg_replace('/<li>\s*<li>/', '<li>', $html);
        $html = preg_replace('/<\/li>\s*<\/li>/', '</li>', $html);
        $html = preg_replace('/<p>\s*<\/p>/', '', $html);
        $html = str_ireplace(['<li>', '</li>', '<p>', '</p>', '<br>', '<br/>', '<br />', '</div>', '<div>'], ' ', $html);

        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $text = preg_replace('/\s+/', ' ', $text);
        $text = trim($text);

        if (mb_strlen($text) > $maxLength) {
            $cut = mb_substr($text, 0, $maxLength);
            $lastSpace = mb_strrpos($cut, ' ');
            if ($lastSpace !== false) {
                $text = mb_substr($cut, 0, $lastSpace);
            } else {
                $text = $cut;
            }
            $text .= '...';
        }

        return $text;
    }
}
