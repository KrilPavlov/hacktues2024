<?php

namespace App\Console\Commands;

use App\Models\Item;
use Illuminate\Console\Command;

class UpdateStockAgainTimestamp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'items:update-stock-again';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Актуализира всички продукти с stock_again като им слага текущия timestamp';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $timestamp = time();
        
        $count = Item::withoutGlobalScopes()
            ->whereNotNull('stock_again')
            ->where('stock_again', '>', 0)
            ->update(['stock_again' => $timestamp]);

        $this->info("Актуализирани {$count} продукта с timestamp: {$timestamp}");

        return 0;
    }
}
