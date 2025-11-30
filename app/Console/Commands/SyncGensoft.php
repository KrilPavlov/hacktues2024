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
    protected $signature = 'sync:gensoft {products?*} {--all}';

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
        $productIds = $this->argument('products');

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

        if (is_array($products)) {
            // insert into DB
            foreach ($products as $genSoftProduct) {
                $productsWithCode = Item::withoutGlobalScopes()->where('sync_gensoft', 1)->where('code', $genSoftProduct['Code'])->get();

                if ($productsWithCode->isNotEmpty()) {
                    foreach ($productsWithCode as $product) {
                        if (empty($genSoftProduct['WholeSalePrice']['Amount'])) {
                            $product->value = null;
                        } else {
                            $product->value = ($genSoftProduct['WholeSalePrice']['Amount'] / 0.65);
                        }
                        $quantity = 0;
                        $warehouse = [];
                        foreach ($genSoftProduct['WarehouseInformation'] as $warehouseInfo) {
                            $quantity += $warehouseInfo['Quantity'];
                            $warehouse[$warehouseInfo['Name']] = $warehouseInfo['Quantity'];
                        }
                        $product->qty = $quantity;
                        $product->gensoft_synchronized_at = now();
                        $product->warehouse = serialize($warehouse);
                        $product->save();
                        $this->info('Product updated: ' . $product->code);
                    }
                }
            }
        }
        $this->info('Синхронизирането завърши.');
        return 1;
    }
}
