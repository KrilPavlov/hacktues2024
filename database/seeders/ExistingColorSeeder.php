<?php

namespace Database\Seeders;

use App\Models\ItemVariationType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class ExistingColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $colors = DB::table('items_types')
        // ->where('class', 1)->get();
        // foreach($colors as $color){
            // if(!ItemVariationType::where('value', $color->value)->exists()){
                // $choosed_color = new ItemVariationType;
                // $choosed_color->name = $color->name;
                // $choosed_color->value = $color->value;
                // $choosed_color->type = 'color';
                // $choosed_color->save();
            // }
        // }

        $color = new ItemVariationType;
        $color->name = 'Черен';
        $color->value = '#000000';
        $color->type = 'color';
        $color->save();

        
        $color = new ItemVariationType;
        $color->name = 'Бял';
        $color->value = '#FFFFFF';
        $color->type = 'color';
        $color->save();
        
        $color = new ItemVariationType;
        $color->name = 'Сив';
        $color->value = '#808080';
        $color->type = 'color';
        $color->save();
        
        $color = new ItemVariationType;
        $color->name = 'Лилав';
        $color->value = '#800080';
        $color->type = 'color';
        $color->save();

        $color = new ItemVariationType;
        $color->name = 'Червен';
        $color->value = '#FF0000';
        $color->type = 'color';
        $color->save();

        $color = new ItemVariationType;
        $color->name = 'Зелен';
        $color->value = '#008000';
        $color->type = 'color';
        $color->save();

        $color = new ItemVariationType;
        $color->name = 'Жълт';
        $color->value = '#FFFF00';
        $color->type = 'color';
        $color->save();

        $color = new ItemVariationType;
        $color->name = 'Син';
        $color->value = '#0000FF';
        $color->type = 'color';
        $color->save();


    }
}
