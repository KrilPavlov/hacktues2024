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
use Illuminate\Support\Facades\Log;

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
        if (!Storage::exists('linson/products.xml')) {
            throw new \RuntimeException('Липсва linson/products.xml');
        }

        $path = Storage::path('linson/products.xml');
        $reader = new \XMLReader();
        if (!$reader->open($path, null, LIBXML_NOCDATA | LIBXML_NONET)) {
            throw new \RuntimeException('Неуспешно отваряне на XML-а.');
        }

        $now = now();
        $buffer = [];
        
        // Броячи за статистика
        $totalInXml = 0;
        $emptyOuterXml = 0;
        $invalidXml = 0;
        $outOfStock = 0;
        $failedCategoryValidation = 0;
        $processed = 0;

        while ($reader->read()) {
            if ($reader->nodeType !== \XMLReader::ELEMENT || $reader->depth !== 1) {
                continue;
            }

            $totalInXml++;
            $nodeName = $reader->name;
            $outerXml = $reader->readOuterXml();
            if (!$outerXml) {
                $emptyOuterXml++;
                $reader->next();
                continue;
            }

            $item = simplexml_load_string($outerXml, 'SimpleXMLElement', LIBXML_NOCDATA);
            if (!$item) {
                $invalidXml++;
                $reader->next($nodeName);
                continue;
            }

            if ($item->code == 39877) {
                Log::info('Item with code 39877 detected', [
                    'item' => $item
                ]);
            }
            
            // Детайлна проверка за причините за отхвърляне
            $is_in_stock = isset($item->stock) && $item->stock != "Out of stock";
            if (!$is_in_stock) {
                $outOfStock++;
                $reader->next($nodeName);
                continue;
            }
            
            $hasValidCategory = LinsonmotoCategory::whereNotNull('category_id')
                ->where(function ($q) use ($item) {
                    $q->where('category', $item->category)
                        ->orWhere('category', 'ПРОМОЦИИ');
                })
                ->exists();
            
            if (!$hasValidCategory) {
                $failedCategoryValidation++;
                $reader->next($nodeName);
                continue;
            }
            
            // Продуктът минава всички проверки - добавяме го в буфера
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
            $processed++;

            if (count($buffer) >= $this->bufferSize) {
                $this->upsertBuffer($buffer);
                $buffer = [];
            }

            $reader->next($nodeName);
        }

        $reader->close();

        if ($buffer) {
            $this->upsertBuffer($buffer);
        }
        
        // Брой продукти в базата данни след импорта
        $savedInDatabase = LinsonmotoProduct::count();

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
        
        // Логиране на статистиката
        $rejectedTotal = $emptyOuterXml + $invalidXml + $outOfStock + $failedCategoryValidation;
        Log::info('Linsonmoto импорт - Статистика', [
            'Общо продукти в XML' => $totalInXml,
            'Празен XML' => $emptyOuterXml,
            'Невалиден XML' => $invalidXml,
            'Изчерпани (Out of stock)' => $outOfStock,
            'Невалидна категория' => $failedCategoryValidation,
            'Общо отхвърлени' => $rejectedTotal,
            'Обработени и добавени' => $processed,
            'Записани в базата данни' => $savedInDatabase,
            'Разлика (обработени - записани)' => $processed - $savedInDatabase,
        ]);
    }

    public function isOk($item)
    {
        $is_in_stock = $item->stock != "Out of stock";
        if (!$is_in_stock) {
            return false;
        }
        return LinsonmotoCategory::whereNotNull('category_id')
            ->where(function ($q) use ($item) {
                $q->where('category', $item->category)
                    ->orWhere('category', 'ПРОМОЦИИ');
            })
            ->exists();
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
