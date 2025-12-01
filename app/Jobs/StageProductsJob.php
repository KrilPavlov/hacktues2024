<?php

namespace App\Jobs;

use App\Models\LinsonmotoCategory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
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
    
    /**
     * Списък с кодове на продукти, които винаги да се обработват, независимо от другите условия
     * 
     * @var array<int>
     */
    protected array $alwaysProcessProductIds = [];
    
    public function __construct(public int $bufferSize = 200, array $alwaysProcessProductIds = [])
    {
        $this->queue = 'linsonmoto';
        $this->bufferSize = max(50, $this->bufferSize);
        $this->alwaysProcessProductIds = $alwaysProcessProductIds;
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
        $processedCount = 0;
        $skippedCount = 0;
        $totalElements = 0;

        while ($reader->read()) {
            if ($reader->nodeType !== \XMLReader::ELEMENT || $reader->depth !== 1) {
                continue;
            }

            $totalElements++;
            $nodeName = $reader->name;
            $outerXml = $reader->readOuterXml();
            if (!$outerXml) {
                $skippedCount++;
                Log::debug('StageProductsJob: Празен outerXml за елемент', [
                    'node_name' => $nodeName,
                    'depth' => $reader->depth,
                ]);
                $reader->next();
                continue;
            }

            $item = simplexml_load_string($outerXml, 'SimpleXMLElement', LIBXML_NOCDATA);
            if (!$item) {
                $skippedCount++;
                Log::warning('StageProductsJob: Неуспешно парсиране на XML елемент', [
                    'node_name' => $nodeName,
                    'outer_xml_length' => strlen($outerXml),
                ]);
                $reader->next($nodeName);
                continue;
            }

            // Проверка за задължителни полета
            if (!isset($item->vendor_ext_id) || empty((string) $item->vendor_ext_id)) {
                $skippedCount++;
                Log::warning('StageProductsJob: Продукт без vendor_ext_id', [
                    'node_name' => $nodeName,
                ]);
                $reader->next($nodeName);
                continue;
            }

            $productId = (string) $item->vendor_ext_id;
            
            // Log за продукт с код 39877
            if ($productId === '39877') {
                Log::info('StageProductsJob: Намерен продукт с код 39877', [
                    'product_id' => $productId,
                    'name' => (string) $item->name,
                    'category' => (string) $item->category,
                    'stock' => (string) ($item->stock ?? 'N/A'),
                    'price' => (float) ($item->sale_price ?? 0),
                ]);
            }

            if (!$this->isOk($item)) {
                $skippedCount++;
                // Log ако продуктът не минава проверката
                if ($productId === '39877') {
                    Log::warning('StageProductsJob: Продукт 39877 НЕ минава проверката isOk()', [
                        'product_id' => $productId,
                        'name' => (string) $item->name,
                        'category' => (string) $item->category,
                        'stock' => (string) ($item->stock ?? 'N/A'),
                    ]);
                }
                $reader->next($nodeName);
                continue;
            }
            
            $processedCount++;
            // Log когато продуктът се добавя в буфера
            if ($productId === '39877') {
                Log::info('StageProductsJob: Продукт 39877 се добавя в буфера за запазване', [
                    'product_id' => $productId,
                    'name' => (string) $item->name,
                    'category' => (string) $item->category,
                    'price' => (float) $item->sale_price,
                ]);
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

            $reader->next($nodeName);
        }

        $reader->close();

        // Проверка за XML грешки след четенето
        $xmlErrors = libxml_get_errors();
        libxml_clear_errors();
        
        if (!empty($xmlErrors)) {
            $errorMessages = array_map(function ($error) {
                return trim($error->message);
            }, $xmlErrors);
            
            Log::warning('StageProductsJob: Намерени XML грешки при четене на файла', [
                'errors' => $errorMessages,
                'error_count' => count($xmlErrors),
            ]);
        }

        if ($buffer) {
            $this->upsertBuffer($buffer);
        }

        // Проверка дали целият файл е прочетен успешно
        $fileSize = filesize($path);
        $savedProductsCount = LinsonmotoProduct::count();
        
        Log::info('StageProductsJob: Завършена обработка на XML файла', [
            'file_path' => $path,
            'file_size' => $fileSize,
            'total_elements' => $totalElements,
            'processed_products' => $processedCount,
            'skipped_products' => $skippedCount,
            'saved_products' => $savedProductsCount,
            'xml_errors' => count($xmlErrors),
        ]);

        // Проверка за неочаквани проблеми
        if ($totalElements === 0) {
            Log::warning('StageProductsJob: ВНИМАНИЕ: Не са намерени елементи в XML файла!');
        } elseif ($processedCount === 0 && $totalElements > 0) {
            Log::warning('StageProductsJob: ВНИМАНИЕ: Намерени са елементи, но нито един не е обработен!', [
                'total_elements' => $totalElements,
                'skipped_count' => $skippedCount,
            ]);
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
        // $productId = (string) $item->vendor_ext_id;
        
        // // Log за продукт 39877 в isOk метода
        // if ($productId === '39877') {
        //     Log::debug('StageProductsJob: Проверка isOk() за продукт 39877', [
        //         'product_id' => $productId,
        //         'category' => (string) $item->category,
        //         'stock' => (string) ($item->stock ?? 'N/A'),
        //     ]);
        // }
        
        // // Проверка за специални продукти - винаги се обработват
        // if (!empty($this->alwaysProcessProductIds) && in_array($productId, $this->alwaysProcessProductIds)) {
        //     if ($productId === '39877') {
        //         Log::info('StageProductsJob: Продукт 39877 минава като специален продукт');
        //     }
        //     return true;
        // }
        
        $is_in_stock = $item->stock != "Out of stock";
        if (!$is_in_stock) {
            // if ($productId === '39877') {
            //     Log::warning('StageProductsJob: Продукт 39877 е изчерпан (Out of stock)');
            // }
            return false;
        }
        return true;
        
        // $categoryExists = LinsonmotoCategory::whereNotNull('category_id')
        //     ->where(function ($q) use ($item) {
        //         $q->where('category', $item->category)
        //             ->orWhere('category', 'ПРОМОЦИИ');
        //     })
        //     ->exists();
            
        // if ($productId === '39877') {
        //     Log::debug('StageProductsJob: Резултат от проверката на категорията за продукт 39877', [
        //         'category' => (string) $item->category,
        //         'category_exists' => $categoryExists,
        //     ]);
        // }
        
        // return $categoryExists;
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     */
    protected function upsertBuffer(array $rows): void
    {
        // Проверка дали продукт 39877 е в буфера
        $hasProduct39877 = collect($rows)->contains(function ($row) {
            return isset($row['linsonmoto_id']) && $row['linsonmoto_id'] === '39877';
        });
        
        if ($hasProduct39877) {
            Log::info('StageProductsJob: Запазване на буфер с продукт 39877', [
                'buffer_size' => count($rows),
            ]);
        }
        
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
        
        if ($hasProduct39877) {
            Log::info('StageProductsJob: Продукт 39877 е успешно запазен в базата данни');
        }
    }
}
