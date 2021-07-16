<?php


namespace App\Services;


use App\Models\Category;
use Illuminate\Support\Facades\DB;

class SeoService
{
    public function getCategorySeo(Category $category, $page, $min = 0, $max = 0)
    {
        $title = null;

        $seo = DB::table('seo')
            ->join('categories', 'seo.value', '=', 'categories.id')
            ->where([
                ['seo.type', 7],
                ['categories.url', $category->url]
            ])
            ->first();

        // Title
        if ($seo) {
            if(empty($seo->seot) && !empty($seo->name)) {
                $title = $seo['name'];
                if ($category->url == 'promotsii' && $page > 1) {
                    $title .= ' ≫ Страница ' . $page;
                }
                $title .= ' • Цени | '.config('app.name');
            }
            else if($category->url == 'promotsii' && $page > 1) {
                $title = $seo->seot . ' - страница ' . $page;
            }
        }

        // Description
        $description = null;
        if(empty($seo->seod) && !empty($seo->name)){
            if ($category->url == 'promotsii' && $page > 1) {
                $description = 'Виж страница ' . $page . ' от ';
            }
            $description .= $seo->name . ' от 【MaxAuto24】 На цени от ' . $min . ' лв. до ' . $max . ' лв. ✈ Сигурна и бърза доставка до 48 часа ☛ Поръчай онлайн или на 0700 50 006';

        } else if($category->url == 'promotsii' && $page > 1) {
            $description = $seo->seod . ' - страница ' . $page;
        }

        return [
            'title' => $title,
            'description' => $description
        ];
    }
}
