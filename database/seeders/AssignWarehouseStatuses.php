<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class AssignWarehouseStatuses extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $items = Item::withoutGlobalScopes()->get();

        foreach ($items as $item) {
            $item->warehouse_1_status = $item->station;
            $item->warehouse_9_status = $item->station;
            $item->warehouse_plovdiv_status = $item->station;
            $items->save();
        }
    }
}
