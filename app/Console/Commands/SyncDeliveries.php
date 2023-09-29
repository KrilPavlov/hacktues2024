<?php

namespace App\Console\Commands;

use App\Libraries\Econt;
use App\Libraries\SpeedyRest;
use App\Models\Delivery;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;

class SyncDeliveries extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:deliveries';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Syncs delivery prices with speedy and econt apis';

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
        $weights = [1, 2, 5, 10, 15];

        $speedyRest = new SpeedyRest();
        $speedySiteId = 68134; // Sofia
        $speedyOfficeId = $speedyRest->getOffices()[0]['id'];
        foreach ($weights as $weight) {
            $toAddress = $speedyRest->calculateDelivery('address', null, $speedySiteId, 1000, 100, $weight);
            $this->updateDelivery(2, 2, 'Speedy до адрес', $weight, '1-2', $toAddress['calculations'][0]['price']['total']);
            $toOffice = $speedyRest->calculateDelivery('office', $speedyOfficeId, null, null, 100, $weight);
            $this->updateDelivery(2, 1, 'Speedy до офис', $weight, '1-2', $toOffice['calculations'][0]['price']['total']);
        }

        $econt = new Econt();
        $econtCityId = 41; // Sofia
        $offices = $econt->getOffices($econtCityId);
        $office = $offices[array_keys($offices)[0]];

        foreach ($weights as $weight) {
            $label = $econt->claculateDeliveryOffice($office['code'], $weight);
            $this->updateDelivery(1, 1, 'Еконт до офис', $weight, '1-2', $label['label']['totalPrice']);
            $label = $econt->claculateDelivery('София', 1000, null, null, null, "Младост 4", $weight);
            $this->updateDelivery(1, 2, 'Еконт до адрес', $weight, '1-2', $label['label']['totalPrice']);
        }

        return 0;
    }

    private function updateDelivery($courier, $type, $name, $weight, $time, $price)
    {
        $delivery = Delivery::where('courier', $courier)->where('type', $type)->where('weight', $weight)->first();
        if (!$delivery) {
            $delivery = new Delivery;
        }
        $delivery->courier = $courier;
        $delivery->type = $type;
        $delivery->name = $name;
        $delivery->text = 'Тарифата е на база тегло и размери на доставката. ';
        $delivery->weight = $weight;
        $delivery->time = $time;
        $delivery->price = $price;
        $delivery->free = 0;
        $delivery->sort = $weight;
        $delivery->save();

        return $delivery;
    }
}
