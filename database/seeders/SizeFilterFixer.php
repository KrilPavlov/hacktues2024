<?php

namespace Database\Seeders;

use App\Models\ItemType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SizeFilterFixer extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $sizeFilter = ItemType::where('value', 'Размер')
            ->where(function($query) {
                $query->where('name', 'like', '%\'\'')
                    ->orWhere('name', 'like', '%"');
            })
            ->get();

        foreach ($sizeFilter as $size) {
            $size->name = Str::replace('\'\'', '', $size->name);
            $size->name = Str::replace('"', '', $size->name);
            $size->save();
        }
    }
}
