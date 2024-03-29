<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class RenameProductURLSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $item = Item::where('name', 'Каска за скутер AIROH HELIOS ANTHRACITE MATT')->first();
        $new_item = Item::find($item->id - 1);
        if($new_item && $new_item->name == "Каска за скутер AIROH HELIOS ANTHRACITE MATT"){
            $item->url = "pr-promeni-url";
            $item->save();
        }
    }
}
