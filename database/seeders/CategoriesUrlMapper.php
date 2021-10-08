<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategoriesUrlMapper extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $map = [
            'kaski-123' => 'kaski-za-motori',
            'krosovi' => 'krosovi-kaski',
//            '' => 'detski-kaski-za-motori',
            'shlemove' => 'kaski-shlemove',
            'otvoreni' => 'otvoreni-kaski',
            'gumi' => 'gumi-za-motori',
            'akumulatori' => 'akumulatori-za-motori',
            'rakavitsi' => 'rakavitsi-za-motori',
            'ochila' => 'ochila-za-motori',
            'ogledala' => 'ogledala-za-motori',
            'aksesoari-134' => 'aksesoari-za-motori'
        ];
    }
}
