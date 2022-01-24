<?php

namespace Database\Seeders;

use App\Models\Category;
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
            'kaski-123' => [
                'url' => 'kaski-za-motori',
            ],
            'krosovi' => [
                'url' => 'krosovi-kaski',
            ],
            'shlemove' => [
                'url' => 'kaski-shlemove',
            ],
            'otvoreni' => [
                'url' => 'otvoreni-kaski',
            ],
            'gumi' => [
                'url' => 'gumi-za-motori',
            ],
            'akumulatori' => [
                'url' => 'akumulatori-za-motori',
            ],
            'rakavitsi' => [
                'url' => 'rakavitsi-za-motori',
            ],
            'ochila' => [
                'url' => 'ochila-za-motori',
            ],
            'ogledala' => [
                'url' => 'ogledala-za-motori',
            ],
            'aksesoari-134' => [
                'url' => 'aksesoari-za-motori',
            ],
            'sedalki' => [
                'url' => 'sedalki-za-velosipedi'
            ],
            'svetlini-246' => [
                'url' => 'svetlini-za-velosipedi',
                'name' => 'Светлини'
            ],
            'pedali' => [
                'url' => 'pedali-za-velosipedi'
            ],
            'postavki-i-chanti' => [
                'url' => 'chanti-za-velosipedi',
                'name' => 'Чанти'
            ],
            'drazhki-138' => [
                'name' => 'Грипове'
            ],
            'zaklyuchvashti-ustroystva' => [
                'name' => 'Катинари'
            ],
            'drugi-aksesoari-142' => [
                'name' => 'Аксесоари'
            ],
            'kaski' => [
                'name' => 'Каски',
                'sub' => 'ekipirovka-za-velosipedi',
                'url' => 'kaski-za-velosipedi'
            ],
            'gumi-139' => [
                'name' => 'Гуми',
                'url' => 'gumi-za-velosipedi'
            ],
            'verigi' => [
                'url' => 'verigi-za-kamioni'
            ],
            'drugi-aksesoari-114' => [
                'url' => 'aksesoari-za-kamioni'
            ],
            'kalafi-za-volani-113' => [
                'url' => 'kalafi-za-volani-za-kamioni',
                'sub' => 'aksesoari-za-kamioni'
            ],
            'gabariti' => [
                'url' => 'stopove-i-gabariti-za-kamioni',
                'name' => 'Стопове и габарити'
            ]
        ];

        $newCategories = [
            [
                'type' => 5,
                'name' => 'Екипировка',
                'url' => 'ekipirovka-za-velosipedi'
            ],
            [
                'type' => 5,
                'name' => 'Каски',
                'url' => 'kaski-za-velosipedi',
                'sub' => 'ekipirovka-za-velosipedi'
            ],
            [
                'type' => 5,
                'name' => 'Ръкавици',
                'url' => 'rukavici-za-velosipedi',
                'sub' => 'ekipirovka-za-velosipedi'
            ],
            [
                'type' => 5,
                'name' => 'Наколенки',
                'url' => 'nakolenki-za-velosipedi',
                'sub' => 'ekipirovka-za-velosipedi'
            ],
            [
                'type' => 5,
                'name' => 'Гуми',
                'url' => 'gumi-za-velosipedi',
            ],
            [
                'type' => 3,
                'name' => 'Огледала',
                'url' => 'ogledala-za-kamioni',
            ],
            [
                'type' => 3,
                'name' => 'Печки и вентилатори',
                'url' => 'pechki-i-ventilatori-za-kamioni',
            ],
            [
                'type' => 3,
                'name' => 'Калъфи за волани',
                'url' => 'kalafi-za-volani-za-kamioni',
                'sub' => 'aksesoari-za-kamioni',
            ],
            [
                'type' => 3,
                'name' => 'Тромби',
                'url' => 'trombi-za-kamioni',
                'sub' => 'aksesoari-za-kamioni',
            ],
            [
                'type' => 3,
                'name' => 'Декорации',
                'url' => 'dekoratsii-za-kamioni',
                'sub' => 'aksesoari-za-kamioni',
            ],
            [
                'type' => 3,
                'name' => 'Туби за гориво',
                'url' => 'tubi-za-gorivo-183',
                'sub' => 'aksesoari-za-kamioni',
            ],
            [
                'type' => 3,
                'name' => 'Пердета',
                'url' => 'perdeta-za-kamioni',
                'sub' => 'aksesoari-za-kamioni',
            ],
            [
                'type' => 3,
                'name' => 'Сандъци',
                'url' => 'sandatsi-za-kamioni'
            ]
        ];

        foreach ($map as $categoryMap => $new) {
            $category = Category::where('url', $categoryMap)->first();
            if ($category) {
                if (array_key_exists('url', $new)) {
                    $category->url = $new['url'];
                }
                if (array_key_exists('name', $new)) {
                    $category->name = $new['name'];
                }
                if (array_key_exists('sub', $new)) {
                    $sub = Category::where('url', $new['sub'])->first();
                    if ($sub) {
                        $category->sub = $sub->id;
                    }
                }
                $category->save();
            }
        }

        foreach ($newCategories as $newCategory) {
            $category = new Category;
            $category->name = $newCategory['name'];
            $category->url = $newCategory['url'];
            $category->type = $newCategory['type'];
            if (array_key_exists('sub', $newCategory)) {
                $sub = Category::where('url', $newCategory['sub'])->first();
                if ($sub) {
                    $category->sub = $sub->id;
                }
            }
            $category->published = 1;
            $category->save();
        }
    }
}
