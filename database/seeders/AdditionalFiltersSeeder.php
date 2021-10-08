<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdditionalFiltersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $viskozitet = [
            '15W40',
            '10W40',
            '5W40',
            '5W30'
        ];

        foreach ($viskozitet as $value) {
            $items = Item::where('name', 'like', '% '.$value.' %')->whereHas('categories', function($query) {
                $query->where('categories.name', 'Автомобилни масла');
            })->get();

            foreach ($items as $item) {
                DB::table('items_types')->insert([
                    'item' => $item->id,
                    'class' => 2,
                    'name' => $value,
                    'value' => 'Вискозитет'
                ]);
            }
        }

        $lebedki = [
            'Ръчни',
            'Електрически'
        ];

        foreach ($lebedki as $value) {
            if ($value == 'Ръчни') {
                $items = Item::where('name', 'like', 'Ръчна лебедка%')->whereHas('categories', function($query) {
                    $query->where('categories.name', 'Лебедки');
                })->get();
            } else {
                $items = Item::where('name', 'like', 'Електрическа лебедка%')->whereHas('categories', function($query) {
                    $query->where('categories.name', 'Лебедки');
                })->get();
            }

            foreach ($items as $item) {
                DB::table('items_types')->insert([
                    'item' => $item->id,
                    'class' => 2,
                    'name' => $value,
                    'value' => 'Вид'
                ]);
            }
        }

        $halogeni = [
            'H1',
            'H3',
            'H4',
            'H7'
        ];

        foreach ($halogeni as $value) {
            $items = Item::where('name', 'like', '% '.$value.' %')->whereHas('categories', function($query) {
                $query->where('categories.name', 'Халогенни крушки');
            })->get();

            foreach ($items as $item) {
                DB::table('items_types')->insert([
                    'item' => $item->id,
                    'class' => 2,
                    'name' => $value,
                    'value' => 'Тип'
                ]);
            }
        }

        $diodni = [
            'H1',
            'H3',
            'H4',
            'H7'
        ];

        foreach ($diodni as $value) {
            $items = Item::where('name', 'like', '% '.$value.' %')->whereHas('categories', function($query) {
                $query->where('categories.name', 'Лед крушки за фарове');
            })->get();

            foreach ($items as $item) {
                DB::table('items_types')->insert([
                    'item' => $item->id,
                    'class' => 2,
                    'name' => $value,
                    'value' => 'Тип'
                ]);
            }
        }

        $xenon = [
            'H1',
            'H3',
            'H4',
            'H7',
            'D1S',
            'D2S'
        ];

        foreach ($xenon as $value) {
            $items = Item::where('name', 'like', '% '.$value.' %')->whereHas('categories', function($query) {
                $query->where('categories.name', 'Ксенон крушки');
            })->get();

            foreach ($items as $item) {
                DB::table('items_types')->insert([
                    'item' => $item->id,
                    'class' => 2,
                    'name' => $value,
                    'value' => 'Тип'
                ]);
            }
        }

        $balasti = [
            '55W',
            '35W'
        ];

        foreach ($balasti as $value) {
            $items = Item::where(function($query) use ($value) {
                $query->where('name', 'like', '% '.$value.' %')->orWhere('description', 'like', '% '.$value.' %')->orWhere('description', 'like', '% '.$value.'.%');
            })->whereHas('categories', function($query) {
                $query->where('categories.name', 'Баласти за ксенон');
            })->get();

            foreach ($items as $item) {
                DB::table('items_types')->insert([
                    'item' => $item->id,
                    'class' => 2,
                    'name' => $value,
                    'value' => 'Мощност'
                ]);
            }
        }

        $ledBars = [
            'До 50 см',
            '60 см',
            '80 см',
            'Над 110 см',
        ];

        foreach ($ledBars as $value) {
            if ($value == 'До 50 см') {
                $ids = [8161, 8170, 8158, 8157, 8156, 5635, 1396, 1475, 1852, 1855, 1319, 5638, 2979, 2053, 5636, 1395, 1853];
            } else if ($value == '60 см') {
                $ids = [];
            }

            $items = Item::where(function($query) use ($value) {
                $query->where('name', 'like', '% '.$value.' %');
            })->whereHas('categories', function($query) {
                $query->where('categories.name', 'ЛЕД барове');
            })->get();

            foreach ($items as $item) {
                DB::table('items_types')->insert([
                    'item' => $item->id,
                    'class' => 2,
                    'name' => $value,
                    'value' => 'Размер'
                ]);
            }
        }

        $ledPlafoni = [
            'За купе',
            'За регистрационен номер'
        ];

        foreach ($ledPlafoni as $value) {
            if ($value == 'За купе') {
                $nameSearch = '% купе %';
            } else if ($value == 'За регистрационен номер') {
                $nameSearch = '% номер %';
            }

            $items = Item::where(function($query) use ($value, $nameSearch) {
                $query->where('name', 'like', $nameSearch);
            })->whereHas('categories', function($query) {
                $query->where('categories.name', 'Лед плафони')->orWhere('categories.name', 'Лед плафон за номер');
            })->get();

            foreach ($items as $item) {
                DB::table('items_types')->insert([
                    'item' => $item->id,
                    'class' => 2,
                    'name' => $value,
                    'value' => 'Вид'
                ]);
            }
        }
    }
}
