<?php

namespace App\Console\Commands;

use App\Libraries\Gensoft;
use App\Models\Item;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncGensoft extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:gensoft {products?*}';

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
        $productIds = $this->argument('products');

        if (!empty($productIds)) {
            $gensoft = new Gensoft;
            $products = $gensoft->getProductsByCodes($productIds);
//            dd($products);
        } else {
            // In format - 2020-10-18T22:00:00.000
            $dateTime = now()->subHours(4);
            $lastSyncDT = $dateTime->format('Y-m-d') . 'T' . $dateTime->format('H:i:s.000');

            $gensoft = new Gensoft;
            $products = $gensoft->getProducts($lastSyncDT);
        }

        if (is_array($products)) {
            // insert into DB
            foreach ($products as $genSoftProduct) {
                $productsWithCode = Item::withoutGlobalScopes()->where('sync_gensoft', 1)->where('code', $genSoftProduct['Code'])->get();

                if ($productsWithCode) {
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
                        $product->warehouse = serialize($warehouse);
                        $product->save();
                    }
                }
            }
        }

        return 1;
    }
}
