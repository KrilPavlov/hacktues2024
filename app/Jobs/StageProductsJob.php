<?php

namespace App\Jobs;

use App\Models\LinsonmotoCategory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use App\Models\LinsonmotoProduct;

class StageProductsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public int $tries = 3;
    public int $timeout = 900;
    public function __construct(public int $bufferSize = 200)
    {
        $this->queue = 'linsonmoto';
        $this->bufferSize = max(50, $this->bufferSize);
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        LinsonmotoProduct::query()->delete();
        $xml = Storage::get('linson/products.xml');
        if (!$xml) {
            throw new \RuntimeException('Липсва linson/products.xml');
        }

        $sx = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
        if (!$sx) {
            throw new \RuntimeException('Невалиден XML');
        }

        $now = now();
        $buffer = [];
        foreach ($sx->children() as $item) {
            if (!$this->isOk($item)) {
                continue;
            }

            $buffer[] = [
                'linsonmoto_id' => (string) $item->vendor_ext_id,
                'name'          => (string) $item->name,
                'category'      => (string) $item->category,
                'price'         => (float)  $item->sale_price,
                'in_stock'      => true,
                'brand'         => (string) $item->brand,
                'options'       => (string) $item->options,
                'description'   => (string) $item->description,
                'main_image'    => (string) $item->main_image_url,
                'other_images'  => (string) $item->other_images,
                'created_at'    => $now,
                'updated_at'    => $now,
            ];

            if (count($buffer) >= $this->bufferSize) {
                $this->upsertBuffer($buffer);
                $buffer = [];
            }
        }

        if ($buffer) {
            $this->upsertBuffer($buffer);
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

    /**
     * @param array<int, array<string, mixed>> $rows
     */
    protected function upsertBuffer(array $rows): void
    {
        LinsonmotoProduct::upsert(
            $rows,
            ['linsonmoto_id'],
            [
                'name',
                'category',
                'price',
                'in_stock',
                'brand',
                'options',
                'description',
                'main_image',
                'other_images',
                'updated_at'
            ]
        );
    }
}
