<?php

namespace App\Console\Commands\Import;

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



class LinsonmotoImport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:linsonmoto';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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

        if ($saved) {
            $this->info('Успешно изтеглен и записан файл: storage/app/linson/products.xml');
        } else {
            $this->error('Грешка при записване на файла.');
            return Command::FAILURE;
        }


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
                $this->info('Марка пеше обновен, създаден.');
            }

            // Create/Update Item
            $this->info('Започва създадване на продукт.');
            $maxauto_item = Item::where('linsonmoto_id', $item->linsonmoto_id)->first();
            if ($maxauto_item) {
                $maxauto_item->quantity = 25;
                $maxauto_item->save();
            } else {
                $maxauto_item = $this->createItem($item, $brand);
            }

            // Create/Update options
            if ($maxauto_item && $item->options) {
                $this->setVariations($maxauto_item, $item->options);
                $this->info('Продукт беше обновен, създаден: ' .  $maxauto_item->name);
            }
        }

        // $products = collect(is_array($productsXml) ? $productsXml : [$productsXml])->map(function ($product) {
        //     dd($product);
        //     return [
        //         'vendor_ext_id' => (string) $product->vendor_ext_id,
        //         'sale_price' => (float) $product->sale_price,
        //         'stock' => trim((string) $product->stock),
        //         'name' => trim((string) $product->name),
        //         'brand' => trim((string) $product->brand),
        //         'category' => isset($product->category) ? trim((string) $product->category) : null,
        //         'options' => trim((string) $product->options),
        //         'description' => trim((string) $product->description),
        //         'main_image_url' => trim((string) $product->main_image_url),
        //         'other_images' => collect(explode(',', (string) $product->other_images))
        //             ->filter()
        //             ->values()
        //             ->all(),
        //     ];
        // });

        return Command::SUCCESS;
    }

    public function createItem($data, $brand)
    {
        $linsonmoto_category = LinsonmotoCategory::where('category', $data->category)->first();
        if ($linsonmoto_category->category_id) {
            $this->info('Има категория.');
            $item = new Item;
            $item->price = $data->price;
            $item->code = $data->linsonmoto_id;
            $item->manufacturer = $brand->id;
            $item->label = 'a:3:{s:10:"background";s:7:"#000000";s:5:"color";s:7:"#000000";s:4:"text";N;}';
            $item->url = $this->getSlug($item->name, Item::class);
            $item->name = $data->name;
            $item->description = $data->description;
            $item->quantity = 25;
            $item->status = 1;
            $item->visibility = 1;
            $item->published = true;
            $item->linsonmoto_id = $data->linsonmoto_id;
            $item->delivery=1;
            $item->save();

            $this->setSeo($item);
            $this->setImages($item, $data);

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
                        ->where('class', 3)->first();
                    if (!$exist_option) {
                        $exist_option = new ItemType;
                        $exist_option->item = $item->id;
                        $exist_option->class = 3;
                        $exist_option->price = 0;
                        $exist_option->quantity = 10;
                        $exist_option->name = $option['name'];
                        $exist_option->value = 'Конфигурация';
                        $exist_option->type_id = 0;
                        $exist_option->save();
                    } else {
                        $exist_option->quantity = 10;
                    }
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
        $seo->seod = $item->description;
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
        $name = trim((string) $item->name);
        $category_name = mb_strtolower($item->category);
        return $name && !blank($category_name) && $item->stock != "Out of stock"
            && !Str::contains($category_name,  'промоции')
            && !Str::contains($category_name,  'разпродажба')
            && !Str::contains($category_name,  'втора употреба')
            && !Str::contains($category_name,  'велосипеди')
            && !Str::contains($category_name,  'идеи за подарък')
            && !(Str::contains($category_name,  'мтв-вело')
                && Str::contains($category_name,  'стойки'))
            && !Str::contains($category_name,  'карбуратори');
    }
}
