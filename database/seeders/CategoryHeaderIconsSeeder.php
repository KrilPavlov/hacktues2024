<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoryHeaderIconsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $map = [
            1 => 'interior-accessories.svg',
            2 => 'exterior-accessories.svg',
            7 => 'auto-body-parts.svg',
            16 => 'insoles.svg',
            165 => 'audio-electronics.svg',
            166 => 'automotive-lighting.svg',
            213 => 'automotive-tools.svg',
        ];

        foreach ($map as $id => $icon) {
            $category = Category::find($id);
            $category->header_icon = $icon;
            $category->save();
        }
    }
}
