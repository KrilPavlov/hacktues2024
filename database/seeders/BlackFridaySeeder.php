<?php

namespace Database\Seeders;

use App\Models\BlackFriday;
use Illuminate\Database\Seeder;

class BlackFridaySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BlackFriday::create([
            'start_date' => '2021-11-26',
            'end_date' => '2021-11-29',
            'limit' => 8,
            'title' => 'MaxAuto24 - Black Friday'
        ]);
    }
}
