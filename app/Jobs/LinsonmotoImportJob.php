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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;


class LinsonmotoImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */

    public int $tries = 3;
    public int $timeout = 3600;
    public string $queue = 'linsonmoto';


    public function __construct(
        public int $chunkSize = 300
    ) {}

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()

    {
        Log::info('[LinsonmotoImportJob] Job started', [
            'chunk_size' => $this->chunkSize,
            'queue' => $this->queue,
        ]);

        Log::info('[LinsonmotoImportJob] Dispatching DownloadFeedJob');
        DownloadFeedJob::dispatchSync();
        Log::info('[LinsonmotoImportJob] DownloadFeedJob completed');

        // Get the items form the file
        Log::info('[LinsonmotoImportJob] Reading XML file from storage');
        $xmlContent = Storage::get('linson/products.xml');
        Log::info('[LinsonmotoImportJob] XML file read', ['size' => strlen($xmlContent)]);

        Log::info('[LinsonmotoImportJob] Parsing XML content');
        $xml = simplexml_load_string($xmlContent, "SimpleXMLElement", LIBXML_NOCDATA);
        
        if ($xml === false) {
            Log::error('[LinsonmotoImportJob] Failed to parse XML content');
            return Command::FAILURE;
        }
        
        Log::info('[LinsonmotoImportJob] XML parsed successfully', ['items_count' => count($xml)]);

        $processedCount = 0;
        $skippedCount = 0;
        foreach ($xml as $item) {
            if ($this->isOk($item)) {
                try {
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
                    $processedCount++;
                    if ($processedCount % 100 === 0) {
                        Log::info('[LinsonmotoImportJob] Processing products', [
                            'processed' => $processedCount,
                            'skipped' => $skippedCount,
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error('[LinsonmotoImportJob] Failed to create product', [
                        'linsonmoto_id' => $item->vendor_ext_id ?? 'unknown',
                        'error' => $e->getMessage(),
                    ]);
                    $skippedCount++;
                }
            } else {
                $skippedCount++;
            }
        }
        
        Log::info('[LinsonmotoImportJob] Finished processing XML items', [
            'processed' => $processedCount,
            'skipped' => $skippedCount,
            'total' => $processedCount + $skippedCount,
        ]);

        // Create categories if needed
        Log::info('[LinsonmotoImportJob] Processing categories');
        $linsonmoto_categories = LinsonmotoProduct::pluck('category')->unique()->toArray();
        Log::info('[LinsonmotoImportJob] Found unique categories', ['count' => count($linsonmoto_categories)]);

        $categoriesCreated = 0;
        $categoriesExisting = 0;
        foreach ($linsonmoto_categories as $category) {
            if (!LinsonmotoCategory::where('category', $category)->exists()) {
                LinsonmotoCategory::create(
                    [
                        'category' => $category,
                    ]
                );
                $categoriesCreated++;
                Log::info('[LinsonmotoImportJob] Created category', ['category' => $category]);
            } else {
                $categoriesExisting++;
            }
        }
        Log::info('[LinsonmotoImportJob] Categories processing completed', [
            'created' => $categoriesCreated,
            'existing' => $categoriesExisting,
            'total' => count($linsonmoto_categories),
        ]);
        // Create brand if needed
        Log::info('[LinsonmotoImportJob] Processing products and creating/updating items');
        $linsonmoto_items = LinsonmotoProduct::all();
        Log::info('[LinsonmotoImportJob] Total products to process', ['count' => $linsonmoto_items->count()]);

        $itemsUpdated = 0;
        $itemsCreated = 0;
        $itemsSkipped = 0;
        $brandsCreated = 0;
        $brandsExisting = 0;
        $currentIndex = 0;

        foreach ($linsonmoto_items as $item) {
            $currentIndex++;
            
            try {
                Log::debug('[LinsonmotoImportJob] Processing product', [
                    'index' => $currentIndex,
                    'total' => $linsonmoto_items->count(),
                    'linsonmoto_id' => $item->linsonmoto_id,
                    'name' => $item->name,
                ]);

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
                    $brandsCreated++;
                    Log::info('[LinsonmotoImportJob] Created brand', [
                        'brand_id' => $brand->id,
                        'brand_name' => $item->brand,
                    ]);
                } else {
                    $brandsExisting++;
                }

                // Create/Update Item
                $maxauto_item = Item::where('linsonmoto_id', $item->linsonmoto_id)->first();
                if ($maxauto_item) {
                    Log::debug('[LinsonmotoImportJob] Updating existing item', [
                        'item_id' => $maxauto_item->id,
                        'linsonmoto_id' => $item->linsonmoto_id,
                    ]);
                    $maxauto_item->quantity = 10;
                    $maxauto_item->synced_at = now();
                    $maxauto_item->save();
                    $itemsUpdated++;
                } else {
                    Log::debug('[LinsonmotoImportJob] Creating new item', [
                        'linsonmoto_id' => $item->linsonmoto_id,
                    ]);
                    $maxauto_item = $this->createItem($item, $brand);
                    if ($maxauto_item) {
                        $itemsCreated++;
                        Log::info('[LinsonmotoImportJob] Created new item', [
                            'item_id' => $maxauto_item->id,
                            'linsonmoto_id' => $item->linsonmoto_id,
                        ]);
                    } else {
                        $itemsSkipped++;
                        Log::warning('[LinsonmotoImportJob] Failed to create item (no category mapping)', [
                            'linsonmoto_id' => $item->linsonmoto_id,
                        ]);
                    }
                }

                // Create/Update options
                if ($maxauto_item && $item->options) {
                    Log::debug('[LinsonmotoImportJob] Setting variations', [
                        'item_id' => $maxauto_item->id,
                    ]);
                    $this->setVariations($maxauto_item, $item->options);
                }

                if ($currentIndex % 100 === 0) {
                    Log::info('[LinsonmotoImportJob] Progress update', [
                        'processed' => $currentIndex,
                        'total' => $linsonmoto_items->count(),
                        'items_created' => $itemsCreated,
                        'items_updated' => $itemsUpdated,
                        'items_skipped' => $itemsSkipped,
                    ]);
                }
            } catch (\Exception $e) {
                $itemsSkipped++;
                Log::error('[LinsonmotoImportJob] Error processing product', [
                    'linsonmoto_id' => $item->linsonmoto_id ?? 'unknown',
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }
        }

        Log::info('[LinsonmotoImportJob] Job completed', [
            'total_products' => $linsonmoto_items->count(),
            'items_created' => $itemsCreated,
            'items_updated' => $itemsUpdated,
            'items_skipped' => $itemsSkipped,
            'brands_created' => $brandsCreated,
            'brands_existing' => $brandsExisting,
        ]);

        return Command::SUCCESS;
    }

    public function createItem($data, $brand)
    {
        Log::debug('[LinsonmotoImportJob::createItem] Starting item creation', [
            'linsonmoto_id' => $data->linsonmoto_id,
            'category' => $data->category,
            'brand_id' => $brand->id,
        ]);

        $linsonmoto_category = LinsonmotoCategory::where('category', $data->category)->first();
        if (!$linsonmoto_category) {
            Log::warning('[LinsonmotoImportJob::createItem] Category not found', [
                'category' => $data->category,
                'linsonmoto_id' => $data->linsonmoto_id,
            ]);
            return null;
        }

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

            Log::debug('[LinsonmotoImportJob::createItem] Item saved', [
                'item_id' => $item->id,
                'linsonmoto_id' => $data->linsonmoto_id,
            ]);

            Log::debug('[LinsonmotoImportJob::createItem] Setting SEO');
            $this->setSeo($item);

            Log::debug('[LinsonmotoImportJob::createItem] Setting images');
            $this->setImages($item, $data);

            Log::debug('[LinsonmotoImportJob::createItem] Attaching category', [
                'category_id' => $linsonmoto_category->category_id,
            ]);
            $item->categories()->attach($linsonmoto_category->category_id);

            Log::info('[LinsonmotoImportJob::createItem] Item created successfully', [
                'item_id' => $item->id,
                'linsonmoto_id' => $data->linsonmoto_id,
            ]);

            return $item;
        }
        
        Log::warning('[LinsonmotoImportJob::createItem] Category has no category_id mapping', [
            'category' => $data->category,
            'linsonmoto_id' => $data->linsonmoto_id,
        ]);
        return null;
    }

    private function setImages($item, $data)
    {
        $imagesCreated = 0;
        
        if ($data->main_image) {
            ItemMedia::create([
                'item' => $item->id,
                'image' => $data->main_image,
                'alt' => $item->name,
                'sort' => 1
            ]);
            $imagesCreated++;
            Log::debug('[LinsonmotoImportJob::setImages] Created main image', [
                'item_id' => $item->id,
                'image' => $data->main_image,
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
                    $imagesCreated++;
                    ++$cnt;
                }
            }
            Log::debug('[LinsonmotoImportJob::setImages] Created other images', [
                'item_id' => $item->id,
                'count' => count(array_filter($other_images)),
            ]);
        }
        
        if ($imagesCreated > 0) {
            Log::debug('[LinsonmotoImportJob::setImages] Images set', [
                'item_id' => $item->id,
                'total_images' => $imagesCreated,
            ]);
        }
    }
    private function setVariations($item, $options)
    {
        Log::debug('[LinsonmotoImportJob::setVariations] Starting variations setup', [
            'item_id' => $item->id,
        ]);

        $updatedCount = ItemType::where('item', $item->id)->update(['quantity' => 0]);
        Log::debug('[LinsonmotoImportJob::setVariations] Reset existing variations', [
            'item_id' => $item->id,
            'updated_count' => $updatedCount,
        ]);

        $variationsCreated = 0;
        $variationsUpdated = 0;
        $variationsSkipped = 0;

        if ($options) {
            try {
                $unserializedOptions = unserialize($options);
                if ($unserializedOptions === false) {
                    Log::warning('[LinsonmotoImportJob::setVariations] Failed to unserialize options', [
                        'item_id' => $item->id,
                    ]);
                    return;
                }

                foreach ($unserializedOptions as $option) {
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
                            $variationsCreated++;
                            Log::debug('[LinsonmotoImportJob::setVariations] Created variation', [
                                'item_id' => $item->id,
                                'variation_name' => $option['name'],
                            ]);
                        } else {
                            $variationsUpdated++;
                        }
                        $exist_option->quantity = 10;
                        $exist_option->class = 2;
                        $exist_option->save();
                    } else {
                        $variationsSkipped++;
                    }
                }
            } catch (\Exception $e) {
                Log::error('[LinsonmotoImportJob::setVariations] Error processing variations', [
                    'item_id' => $item->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $item->quantity = ItemType::where('item', $item->id)->sum('quantity');
        $item->save();

        Log::debug('[LinsonmotoImportJob::setVariations] Variations setup completed', [
            'item_id' => $item->id,
            'created' => $variationsCreated,
            'updated' => $variationsUpdated,
            'skipped' => $variationsSkipped,
            'total_quantity' => $item->quantity,
        ]);
    }
    private function setSeo($item)
    {
        Log::debug('[LinsonmotoImportJob::setSeo] Setting SEO', [
            'item_id' => $item->id,
        ]);

        $seo = Seo::where('type', 8)->where('value', $item->id)->first();
        $isNew = false;
        if (!$seo) {
            $seo = new Seo;
            $seo->value = $item->id;
            $seo->type = 8;
            $isNew = true;
        }
        $seo->seot = $item->name;
        $seo->seod = $this->cleanAndExtractSeoText($item->description);
        $seo->save();

        Log::debug('[LinsonmotoImportJob::setSeo] SEO saved', [
            'item_id' => $item->id,
            'is_new' => $isNew,
        ]);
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
