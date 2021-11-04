<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MigrateB2bOrders extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $oldB2bOrders = DB::connection('old_db')->table('orders')->whereNotNull('b2b_delivery_method')->where('id', '>', 37358)->get();

        foreach ($oldB2bOrders->toArray() as $oldB2bOrder) {
            $orderArray = [];
            foreach ($oldB2bOrder as $key => $value) {
                if ($key != 'id') {
                    $orderArray[$key] = $value;
                }
            }
            $orderId = DB::table('orders')->insertGetId($orderArray);


        }
    }
}
