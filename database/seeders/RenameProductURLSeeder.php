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
        $item = Item::where('name', 'Каска за скутер AIROH HELIOS ANTHRACITE MATT')->skip(1)->first();
        $item->url = "pr-promeni-url";
        $item->save();
    }
}
