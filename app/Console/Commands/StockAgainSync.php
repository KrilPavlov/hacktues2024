<?php

namespace App\Console\Commands;

use App\Models\Item;
use Carbon\Carbon;
use Illuminate\Console\Command;

class StockAgainSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stock-again-sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Занулява stock_again след 30 дни';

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
        $date = Carbon::now()->subDays(30);
        Item::whereNotNull('stock_again')
            ->where('stock_again', '<=', $date)
            ->update(['stock_again' => null]);
    }
}
