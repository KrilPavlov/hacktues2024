<?php

namespace App\Jobs;

use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\Models\Item;
use App\Models\Brand;
use App\Models\ItemMedia;
use App\Models\ItemType;
use App\Models\LinsonmotoCategory;
use App\Models\LinsonmotoProduct;
use App\Models\Seo;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ProcessProductChunkJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public array $ids;

    public int $tries = 5;
    public int $timeout = 1200;
    public $backoff = [60, 120, 300];
    public function __construct(array $ids)

    {
        $this->ids = $ids;
        $this->queue = 'linsonmoto';
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        $products = LinsonmotoProduct::whereIn('id', $this->ids)->get();
        foreach ($products as $p) {
            // Create brand if needed
            $brandName = trim($p->brand ?? '');
            $brand = null;
            if ($brandName !== '') {
                $brand = Brand::whereRaw('LOWER(name) = ?', [mb_strtolower($brandName)])->first();
                if (!$brand) {
                    $brand = Brand::create([
                        'type' => 1,
                        'class' => 0,
                        'url' => $this->getSlug($brandName, \App\Models\Brand::class),
                        'name' => $brandName,
                    ]);
                }
            }

            // 2) Item (create/update по linsonmoto_id)
            // withoutGlobalScopes: в началото на импорта всички linsonmoto артикули са published=false,
            // а ItemStatusScope изисква published=1 – иначе не намираме съществуващия артикул и създаваме дубликат
            $item = Item::withoutGlobalScopes()->where('linsonmoto_id', $p->linsonmoto_id)->first();
            if ($item) {
                // При обновяване обновяваме само quantity, synced_at и published (възстановяваме след началния reset)
                $item->synced_at = now();
                $item->published = true;
                
                // 3) Вариации/опции - обновява quantity според опциите
                if ($p->options) {
                    $this->setVariations($item, (string) $p->options);
                } else {
                    // Ако няма опции, задаваме quantity = 10
                    $item->quantity = 10;
                }
                $item->save();
            } else {
                $item = $this->createItemFromProduct($p, $brand);
                
                // Пропускаме продукта ако няма категория
                if (!$item) {
                    continue;
                }
                
                // 3) Вариации/опции 
                if ($p->options) {
                    $this->setVariations($item, (string) $p->options);
                }
            }
        }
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
    private function createItemFromProduct(LinsonmotoProduct $data, ?Brand $brand)
    {
        $linsonmoto_category = LinsonmotoCategory::where('category', $data->category)
        ->whereNotNull('category_id')->first();

        if(!$linsonmoto_category){
            return null;
        }

        $item = new Item;
        $item->price = $this->normalizePrice($data->price);
        $item->code = $data->linsonmoto_id;
        $item->manufacturer = $brand?->id;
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

    /**
     * Normalize price for items.price (DECIMAL). Handles null, empty, non-numeric,
     * comma decimal separator, and negative to avoid "Data truncated" errors.
     */
    private function normalizePrice(mixed $value): float
    {
        if ($value === null || $value === '') {
            return 0.0;
        }
        $s = trim((string) $value);
        if ($s === '' || $s === '-') {
            return 0.0;
        }
        $s = str_replace(',', '.', $s);
        if (!is_numeric($s)) {
            return 0.0;
        }
        $num = (float) $s;
        if ($num < 0 || !is_finite($num)) {
            return 0.0;
        }
        return round($num, 2);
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

    private function setVariations($item, $options)
    {
        ItemType::where('item', $item->id)->update(['quantity' => 0]);
        if ($options) {
            $decoded = @unserialize($options);
            if (!is_array($decoded)) {
                Log::warning('Невалидни опции за продукт', [
                    'item_id' => $item->id,
                    'options' => $options,
                ]);
                // Обновяваме quantity = 0, тъй като всички ItemType са с quantity = 0
                $item->quantity = 0;
                return;
            }
            foreach ($decoded as $option) {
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
        // Обновяваме quantity от сумата на всички ItemType
        $item->quantity = ItemType::where('item', $item->id)->sum('quantity');
    }
}
