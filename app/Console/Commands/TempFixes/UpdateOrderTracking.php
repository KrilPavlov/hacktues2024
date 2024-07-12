<?php

namespace App\Console\Commands\TempFixes;

use Illuminate\Console\Command;

class UpdateOrderTracking extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:update-tracking';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Updates the tracking column for all orders because of a text to array migration';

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
        $orders = \App\Models\Order::all();
        foreach ($orders as $order) {
            $order->tracking = $order->tracking;
            $order->save();
        }
        return 0;
    }
}
