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
        
        // Код на продукт за детайлно следене (от environment variable или null)
        // Може да бъде code или vendor_ext_id
        $trackProductCode = env('LINSONMOTO_TRACK_PRODUCT_CODE', 39877);
        $trackedVendorId = null; // Ще запазим vendor_ext_id ако намерим продукта
        
        // Броячи за статистика
        $totalInXml = 0;
        $emptyOuterXml = 0;
        $invalidXml = 0;
        $outOfStock = 0;
        $failedCategoryValidation = 0;
        $processed = 0;
        $firstElements = []; // За диагностика - първите 5 елемента
        $maxDiagnosticElements = 5;

        // Четем всички продукти от XML
        // Използваме XMLReader да търси конкретни елементи (обикновено "Product" или "product")
        while ($reader->read()) {
            // Пропускаме всичко което не е елемент
            if ($reader->nodeType !== \XMLReader::ELEMENT) {
                continue;
            }
            
            // Пропускаме кореновия елемент (depth 0)
            if ($reader->depth === 0) {
                continue;
            }

            $totalInXml++;
            $nodeName = $reader->name;
            
            // Записваме информация за първите няколко елемента за диагностика
            if (count($firstElements) < $maxDiagnosticElements) {
                $firstElements[] = [
                    'name' => $nodeName,
                    'depth' => $reader->depth,
                    'nodeType' => $reader->nodeType,
                ];
            }
            
            $outerXml = $reader->readOuterXml();
            if (!$outerXml) {
                $emptyOuterXml++;
                $reader->next($nodeName);
                continue;
            }

            $item = simplexml_load_string($outerXml, 'SimpleXMLElement', LIBXML_NOCDATA);
            if (!$item) {
                $invalidXml++;
                $reader->next($nodeName);
                continue;
            }

            // Проверка за конкретен продукт за следене
            $productCode = isset($item->code) ? (string) $item->code : null;
            $productVendorId = isset($item->vendor_ext_id) ? (string) $item->vendor_ext_id : null;
            $isTrackedProduct = $trackProductCode && (
                ($productCode && $productCode == $trackProductCode) || 
                ($productVendorId && $productVendorId == $trackProductCode)
            );
            
            if ($isTrackedProduct) {
                $trackedVendorId = $productVendorId; // Запазваме vendor_ext_id за проверка в базата
                Log::info("🔍 [TRACK] Продукт с код {$trackProductCode} намерен в XML", [
                    'code' => $productCode,
                    'vendor_ext_id' => $productVendorId,
                    'name' => isset($item->name) ? (string) $item->name : null,
                    'category' => isset($item->category) ? (string) $item->category : null,
                    'stock' => isset($item->stock) ? (string) $item->stock : null,
                ]);
            }
            
            // Детайлна проверка за причините за отхвърляне
            $is_in_stock = isset($item->stock) && $item->stock != "Out of stock";
            if (!$is_in_stock) {
                if ($isTrackedProduct) {
                    Log::warning("🔍 [TRACK] Продукт {$trackProductCode} е ОТХВЪРЛЕН - Out of stock", [
                        'stock_status' => isset($item->stock) ? (string) $item->stock : 'неизвестен',
                    ]);
                }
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
                if ($isTrackedProduct) {
                    Log::warning("🔍 [TRACK] Продукт {$trackProductCode} е ОТХВЪРЛЕН - Невалидна категория", [
                        'category' => isset($item->category) ? (string) $item->category : null,
                        'available_categories' => LinsonmotoCategory::whereNotNull('category_id')->pluck('category')->toArray(),
                    ]);
                }
                $failedCategoryValidation++;
                $reader->next($nodeName);
                continue;
            }
            
            // Продуктът минава всички проверки - добавяме го в буфера
            $productData = [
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
            
            if ($isTrackedProduct) {
                Log::info("🔍 [TRACK] Продукт {$trackProductCode} МИНАВА всички проверки - добавяне в буфера", [
                    'data' => $productData,
                ]);
            }
            
            $buffer[] = $productData;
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
        
        // Проверка за проследения продукт в базата данни
        if ($trackProductCode) {
            // Търсим по linsonmoto_id (vendor_ext_id) ако сме го намерили, иначе по посочения код
            $searchId = $trackedVendorId ?: $trackProductCode;
            $trackedProductInDb = LinsonmotoProduct::where('linsonmoto_id', $searchId)->first();
            
            if ($trackedProductInDb) {
                Log::info("🔍 [TRACK] Продукт {$trackProductCode} е ЗАПИСАН в базата данни", [
                    'id' => $trackedProductInDb->id,
                    'linsonmoto_id' => $trackedProductInDb->linsonmoto_id,
                    'name' => $trackedProductInDb->name,
                    'category' => $trackedProductInDb->category,
                    'price' => $trackedProductInDb->price,
                ]);
            } else {
                Log::warning("🔍 [TRACK] Продукт {$trackProductCode} (vendor_id: {$searchId}) НЕ Е намерен в базата данни след импорта!");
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
            'Първи елементи (диагностика)' => $firstElements,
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
