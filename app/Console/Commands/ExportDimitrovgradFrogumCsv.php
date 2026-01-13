<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExportDimitrovgradFrogumCsv extends Command
{
    protected $signature = 'export:dimitrovgrad-csv {--manufacturer= : Filter by manufacturer ID} {--category-slug= : Filter by category slug}';
    protected $description = 'Generate CSV export for Dimitrovgrad warehouse - FROGUМ rubber car mats with quantity > 2';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // Warehouse 1 is Dimitrovgrad
        $warehouse = 1;
        $warehouseKey = 'СКЛАД 1';
        $minQuantity = 2;

        $manufacturerId = $this->option('manufacturer');
        $categorySlug = $this->option('category-slug');

        // Start building the query
        $itemsQuery = Item::withoutGlobalScopes()
            ->where('published', 1)
            ->whereIn('visibility', [0, 2]); // Видими за всички (0) или само за b2b (2)

        // Filter by manufacturer ID if provided
        if ($manufacturerId) {
            $itemsQuery->where('manufacturer', $manufacturerId);
            $this->info("Filtering by manufacturer ID: {$manufacturerId}");
        }

        // Filter by category slug if provided
        if ($categorySlug) {
            $category = Category::withoutGlobalScopes()
                ->where('url', $categorySlug)
                ->first();

            if (!$category) {
                $this->error("Category with slug '{$categorySlug}' not found!");
                return 1;
            }

            $this->info("Found category: {$category->name} (ID: {$category->id}, Slug: {$category->url})");

            // Get all items in this category (including subcategories)
            $categoryIds = [$category->id];
            
            // If it's a parent category, include all children
            $children = Category::withoutGlobalScopes()
                ->where('sub', $category->id)
                ->pluck('id')
                ->toArray();
            
            $categoryIds = array_merge($categoryIds, $children);

            $itemIds = DB::table('items_categories')
                ->whereIn('category', $categoryIds)
                ->pluck('item')
                ->toArray();

            if (empty($itemIds)) {
                $this->warn('No items found in this category!');
                return 1;
            }

            $itemsQuery->whereIn('id', $itemIds);
        }

        // If no specific filters, use default FROGUМ category filter

        // Get items with quantity > 2 in warehouse 1 (Dimitrovgrad)
        $items = $itemsQuery->get()
            ->filter(function ($item) use ($warehouse, $warehouseKey, $minQuantity) {
                // Check warehouse quantity
                $warehouseInfo = unserialize($item->warehouse);
                
                // Check if warehouse_1_status blocks the item
                if ($item->warehouse_1_status == 1) {
                    return false;
                }

                // Get quantity from warehouse field
                $quantity = 0;
                if (!empty($warehouseInfo) && array_key_exists($warehouseKey, $warehouseInfo)) {
                    $quantity = (int)$warehouseInfo[$warehouseKey];
                }

                // Also check if item has types with warehouse quantities
                if ($quantity <= 0 && $item->types()->count() > 0) {
                    foreach ($item->types as $type) {
                        $typeWarehouseInfo = unserialize($type->warehouse);
                        if (!empty($typeWarehouseInfo) && array_key_exists($warehouseKey, $typeWarehouseInfo)) {
                            $quantity += (int)$typeWarehouseInfo[$warehouseKey];
                        }
                    }
                }

                return $quantity > $minQuantity;
            })
            ->map(function ($item) use ($warehouseKey) {
                // Calculate total quantity for this warehouse
                $warehouseInfo = unserialize($item->warehouse);
                $quantity = 0;
                
                if (!empty($warehouseInfo) && array_key_exists($warehouseKey, $warehouseInfo)) {
                    $quantity = (int)$warehouseInfo[$warehouseKey];
                }

                // Add quantities from types
                if ($item->types()->count() > 0) {
                    foreach ($item->types as $type) {
                        $typeWarehouseInfo = unserialize($type->warehouse);
                        if (!empty($typeWarehouseInfo) && array_key_exists($warehouseKey, $typeWarehouseInfo)) {
                            $quantity += (int)$typeWarehouseInfo[$warehouseKey];
                        }
                    }
                }

                $item->warehouse_quantity = $quantity;
                return $item;
            });

        if ($items->isEmpty()) {
            $this->warn('No items found with quantity > ' . $minQuantity . ' in warehouse ' . $warehouse);
            return 1;
        }

        $this->info('Found ' . $items->count() . ' items');

        // Generate CSV
        $csvData = [];
        $csvData[] = [
            'ID',
            'Производител',
            'Име',
            'Код',
            'URL',
            'Цена',
            'Категория',
            'Количество',
            'Описание',
            'Изображение 1',
            'Изображение 2',
            'Изображение 3'
        ];

        foreach ($items as $item) {
            // Get images using getBig() method to get full URLs
            $images = [];
            foreach ($item->media()->orderBy('sort')->limit(3)->get() as $media) {
                $images[] = $media->getBig();
            }
            
            // Get full URL for the item (absolute URL)
            $itemUrl = route('items.show', $item->url);
            
            $csvData[] = [
                $item->id,
                $item->brand ? decode_string($item->brand->name) : '',
                decode_string($item->name),
                $item->code,
                $itemUrl,
                $item->getFinalPrice(),
                $item->getCategoryForExport(),
                $item->warehouse_quantity,
                strip_tags(decode_string($item->description ?? '')),
                $images[0] ?? '',
                $images[1] ?? '',
                $images[2] ?? ''
            ];
        }

        // Always use the same filename
        $filename = 'dimitrovgrad-frogum-export.csv';
        $filePath = public_path($filename);

        $file = fopen($filePath, 'w');
        
        // Set UTF-8 BOM for proper encoding in Excel
        fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
        
        foreach ($csvData as $line) {
            fputcsv($file, $line, ';'); // Use semicolon as delimiter for better Excel compatibility
        }
        fclose($file);

        $this->info('CSV export generated successfully at ' . $filePath);
        $this->info('Total items exported: ' . $items->count());
        
        return 0;
    }
}
