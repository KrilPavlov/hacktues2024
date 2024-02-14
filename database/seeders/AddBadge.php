<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Status;

class AddBadge extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {


        $status = Status::findOrFail(1);
        $status->badge = 'dark';
        $status->name = 'Анулирана';
        $status->save();

        $status = Status::findOrFail(6);
        $status->badge = 'secondary';
        $status->name = 'Нова';
        $status->save();

        $status = Status::findOrFail(4);
        $status->badge = 'primary';
        $status->name = 'Обработка';
        $status->save();

        $status = Status::findOrFail(9);
        $status->badge = 'success';
        $status->name = 'Потвърдена';
        $status->save();

        $status = Status::findOrFail(5);
        $status->badge = 'processing';
        $status->name = 'Изпълнение';
        $status->save();

        $status = Status::findOrFail(10);
        $status->badge = 'courier';
        $status->name = 'Предадена на куриер';
        $status->save();
       
        $status = Status::findOrFail(12);
        $status->badge = 'courier';
        $status->name = 'В изчакване на доставка';
        $status->save();
       
        $status = Status::findOrFail(2);
        $status->badge = 'courier';
        $status->name = 'Доставена';
        $status->save();
       
        $status = Status::findOrFail(11);
        $status->badge = 'danger';
        $status->name = 'Върната от клиент';
        $status->save();
       
        $status = Status::findOrFail(3);
        $status->badge = 'warning';
        $status->name = 'Плащане';
        $status->save();
    
        $status = Status::findOrFail(7);
        $status->badge = 'waiting';
        $status->name = 'Изчакване';
        $status->save();
        
        $status = Status::findOrFail(16);
        $status->badge = 'waiting';
        $status->name = 'Не потърсена';
        $status->save();
  
        $status = Status::findOrFail(13);
        $status->badge = 'waiting';
        $status->name = 'Не вдига';
        $status->save();
  
        $status = Status::findOrFail(14);
        $status->badge = 'waiting';
        $status->name = 'Изчерпана наличност';
        $status->save();

        $status = Status::findOrFail(15);
        $status->badge = 'priority';
        $status->name = 'Приоритетна';
        $status->save();
    }
}