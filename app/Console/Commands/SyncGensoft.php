<?php

namespace App\Console\Commands;

use App\Libraries\Gensoft;
use App\Models\Item;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class SyncGensoft extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:gensoft {products?*} {--all} {--dry-run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Gets product info from gensoft';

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
        $message = now() . ' - Start gensoft sync!';
        Log::info($message);
        $all = $this->option('all');
        $dryRun = $this->option('dry-run');
        $productIds = $this->argument('products');

        if ($dryRun) {
            $this->warn('DRY RUN MODE - No changes will be saved to database');
            $this->line('');
        }

        $gensoft = new Gensoft;

        if ($all) {
            $products = $gensoft->getAllProducts();
        } elseif (!empty($productIds)) {
            $products = $gensoft->getProductsByCodes($productIds);
        } else {
            // In format - 2020-10-18T22:00:00.000
            $dateTime = now()->subHours(2);
            $lastSyncDT = $dateTime->format('Y-m-d') . 'T' . $dateTime->format('H:i:s.000');

            $products = $gensoft->getProducts($lastSyncDT);
        }

        $changesCollected = [];
        $totalProducts = 0;
        $updatedProducts = 0;

        if (is_array($products)) {
            $totalProducts = count($products);

            // insert into DB
            foreach ($products as $genSoftProduct) {
                $productsWithCode = Item::withoutGlobalScopes()->where('sync_gensoft', 1)->where('code', $genSoftProduct['Code'])->get();

                if ($productsWithCode->isNotEmpty()) {
                    foreach ($productsWithCode as $product) {
                        $changes = [];
                        $oldValue = $product->value;
                        $oldQty = $product->qty;
                        $oldWarehouse = unserialize($product->warehouse) ?: [];

                        if (empty($genSoftProduct['WholeSalePrice']['Amount'])) {
                            $newValue = null;
                        } else {
                            $newValue = ($genSoftProduct['WholeSalePrice']['Amount'] / 0.65);
                        }

                        $quantity = 0;
                        $warehouse = [];
                        foreach ($genSoftProduct['WarehouseInformation'] as $warehouseInfo) {
                            $quantity += $warehouseInfo['Quantity'];
                            $warehouse[$warehouseInfo['Name']] = $warehouseInfo['Quantity'];
                        }

                        // Track changes
                        if ($oldValue != $newValue) {
                            $changes['value'] = ['old' => $oldValue, 'new' => $newValue];
                        }
                        if ($oldQty != $quantity) {
                            $changes['qty'] = ['old' => $oldQty, 'new' => $quantity];
                        }
                        if ($oldWarehouse != $warehouse) {
                            $changes['warehouse'] = ['old' => $oldWarehouse, 'new' => $warehouse];
                        }

                        if (!$dryRun) {
                            $product->value = $newValue;
                            $product->qty = $quantity;
                            $product->gensoft_synchronized_at = now();
                            $product->warehouse = serialize($warehouse);
                            $product->save();
                            $this->info('Product updated: ' . $product->code);
                        } else {
                            $changesCollected[] = [
                                'code' => $product->code,
                                'id' => $product->id,
                                'changes' => $changes
                            ];
                        }

                        $updatedProducts++;
                    }
                }
            }
        }

        if ($dryRun) {
            $this->displayDryRunSummary($totalProducts, $updatedProducts, $changesCollected);
        } else {
            $this->info('Синхронизирането завърши.');
        }

        return 1;
    }

    protected function displayDryRunSummary($totalProducts, $updatedProducts, $changesCollected)
    {
        $this->line('');
        $this->line('===========================================');
        $this->line('          DRY RUN SUMMARY');
        $this->line('===========================================');
        $this->line('');

        $this->table(
            ['Metric', 'Count'],
            [
                ['Products from Gensoft', $totalProducts],
                ['Products to be updated', $updatedProducts],
                ['Products with changes', count($changesCollected)],
            ]
        );

        if (!empty($changesCollected)) {
            $this->line('');
            $this->line('DETAILED CHANGES:');
            $this->line('');

            foreach ($changesCollected as $productChange) {
                if (!empty($productChange['changes'])) {
                    $this->line('<fg=cyan>Product: ' . $productChange['code'] . ' (ID: ' . $productChange['id'] . ')</>');

                    foreach ($productChange['changes'] as $field => $change) {
                        if ($field === 'warehouse') {
                            $this->line('  ' . $field . ':');
                            $this->line('    Old: ' . json_encode($change['old'], JSON_UNESCAPED_UNICODE));
                            $this->line('    New: ' . json_encode($change['new'], JSON_UNESCAPED_UNICODE));
                        } else {
                            $this->line('  ' . $field . ': ' . ($change['old'] ?? 'null') . ' → ' . ($change['new'] ?? 'null'));
                        }
                    }

                    $this->line('');
                }
            }
        }

        $this->line('');
        $this->warn('No changes were saved (dry run mode)');
        $this->info('Run without --dry-run to apply these changes.');
    }
}
