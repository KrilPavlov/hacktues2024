<?php


namespace App\Services;


use App\Models\Brand;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class SeoService
{
    public function getCategorySeo(Category $category, $page, $min = 0, $max = 0)
    {
        $seo = DB::table('seo')
            ->join('categories', 'seo.value', '=', 'categories.id')
            ->where([
                ['seo.type', 7],
                ['categories.url', $category->url]
            ])
            ->first();

        $title = null;
        $description = null;

        if ($seo) {
            // Title
            $title = $seo->seot;
            if(empty($seo->seot) && !empty($seo->name)) {
                $title = $seo->name;
                if ($page > 1) {
                    $title .= ' ≫ Страница ' . $page;
                }
                $title .= ' • Цени | '.config('app.name');
            }
            else if($page > 1) {
                $title = $seo->seot . ' - страница ' . $page;
            }

            // Description
            $description = $seo->seod;
            if(empty($seo->seod) && !empty($seo->name)){
                if ($page > 1) {
                    $description = 'Виж страница ' . $page . ' от ';
                }
                $description .= $seo->name . ' от 【MaxAuto24】 На цени от ' . $min . ' лв. до ' . $max . ' лв. ✈ Сигурна и бърза доставка до 48 часа ☛ Поръчай онлайн или на 0700 50 006';

            } else if($page > 1) {
                $description = $seo->seod . ' - страница ' . $page;
            }
        }

        /*$title = $category->name . ' • Цени | '.config('app.name');
        $description = $category->name . ' от 【MaxAuto24】 На цени от '.number_format($min, 2, ',', '').' лв. до '.number_format($max, 2, ',', '').' лв. ✈ Сигурна и бърза доставка до 48 часа ☛ Поръчай онлайн или на 0700 50 006';

        if ($page > 1) {
            $title = $category->name . ' ≫ Страница '.$page.' • Цени | '.config('app.name');
            $description = 'Виж страница '.$page.' от '.$category->name.' в 【MaxAuto24】 На цени от '.number_format($min, 2, ',', '').' лв. до '.number_format($max, 2, ',', '').' лв. ✈ Сигурна и бърза доставка до 48 часа ☛ Поръчай онлайн или на 0700 50 006';
        }*/

        return [
            'title' => $title,
            'description' => $description
        ];
    }

    public function getBrandFilterCategorySeo(Category $category, Brand $brand, $page, $min = 0, $max = 0)
    {
        $title = $category->name . ' ≫ за '. $brand->name .' • Цени | MaxAuto24';
        $description = $category->name . ' за автомобили '.$brand->name.' ➤ Разгледай в 【MaxAuto24】 над [брой продукти на страница] продукта. Бърза доставка до 48 часа ☛ Поръчай сега 0700 50 006.';

        return [
            'title' => $title,
            'description' => $description
        ];
    }
}
