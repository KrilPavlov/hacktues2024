<?php

namespace Database\Seeders;

use App\Models\Status;
use Illuminate\Database\Seeder;

class StatusSortSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $status = Status::where('name', 'Нова')->first();
        $status->sort = 5;
        $status->save();
        
        $status = Status::where('name', 'Потвърдена')->first();
        $status->sort = 4;
        $status->save();
        
        $status = Status::where('name', 'Изпълнение')->first();
        $status->sort = 3;
        $status->save();
        
        $status = Status::where('name', 'Обработка')->first();
        $status->sort = 2;
        $status->save();
        
        $status = Status::where('name', 'Предадена на куриер')->first();
        $status->sort = 1;
        $status->save();
        
        $status = Status::where('name', 'Анулирана')->first();
        $status->sort = 0;
        $status->save;

    }
}
