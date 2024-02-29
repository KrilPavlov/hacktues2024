<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class CheckOrdersDelivery extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:check-delivery';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and update delivery status for orders';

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
        $orders = Order::where('tracking', '!=', null)->where('status', '!=', 2)->orderByDesc('id')->take(100)->get();
        $cnt = 0;

        foreach ($orders as $order) {
            try {
                if ($order->isDeliveredByCourierStatus()) {
                    $order->status = 2;
                    $order->save();
                    ++$cnt;
                }
            } catch (\Exception $e) {
                Log::error('Грешка при обновяване на поръчка: ' . $e->getMessage());
            }
        }

        $this->info($cnt . ' поръчки бяха променени на статус "Доставена".');
    }
}
