<?php


namespace App\Services;


use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use App\Models\SmartFilterText;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

        /*$seo = [
            'h1' => config('website.types_h1')[$type->url],
            'title' => config('website.types_titles')[$type->url],
            'description' => config('website.types_descriptions')[$type->url],
        ];*/

        $title = null;
        $description = null;

        if ($seo) {
            // Title
            $title = $seo->seot;
            if(empty($seo->seot) && !empty($seo->name)) {
                $title = $seo->name;

                // Types
                if ($category->typeRelation->url !== null) {
                    $title .= ' за ' . Str::lower($category->typeRelation->name);
                }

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
                $description .= $seo->name;
                if ($category->typeRelation->url !== null) {
                    $description .= ' за ' . Str::lower($category->typeRelation->name);
                }
                $description .= ' от 【MaxAuto24】 На цени от ' . $min . ' лв. до ' . $max . ' лв. ✈ Сигурна и бърза доставка до 48 часа ☛ Поръчай онлайн или на 0895 536 988';

            } else if($page > 1) {
                $description = $seo->seod . ' - страница ' . $page;
            }
        } else {
            $title = $category->name;
            if ($category->typeRelation) {
                $title .= ' за '.$category->typeRelation->name;
            }
            if ($page > 1) {
                $title .= ' ≫ Страница '.$page;
            }
            $title .= ' • Цени | '.config('app.name');

            if ($page > 1) {
                $description = 'Виж страница '. $page. ' от ' . $category->name;
                if ($category->typeRelation) {
                    $description .= ' за '.$category->typeRelation->name;
                }
                $description .= ' в 【MaxAuto24】 На цени от '.number_format($min, 2, ',', '').' лв. до '.number_format($max, 2, ',', '').' лв. ✈ Сигурна и бърза доставка до 48 часа ☛ Поръчай онлайн или на 0895 536 988';
            } else {
                $description = $category->name;
                if ($category->typeRelation) {
                    $description .= ' за '.$category->typeRelation->name;
                }
                $description .= ' от 【MaxAuto24】 На цени от '.number_format($min, 2, ',', '').' лв. до '.number_format($max, 2, ',', '').' лв. ✈ Сигурна и бърза доставка до 48 часа ☛ Поръчай онлайн или на 0895 536 988';
            }
        }

        return [
            'title' => $title,
            'description' => $description
        ];
    }

    public function getBrandFilterCategorySeo(Category $category, Brand $brand, $page, $url, $min = 0, $max = 0, $show = 20)
    {
        $title = config('smart-filters.title.'.$category->url);
        $title = Str::replace('{category}', $category->name, $title);
        $title = Str::replace('{brand}', $brand->name, $title);

        if ($page > 1) {
            $title .= ' - страница ' . $page;
        }

        $description = config('smart-filters.description.'.$category->url);
        $description = Str::replace('{category}', $category->name, $description);
        $description = Str::replace('{brand}', $brand->name, $description);
        $description = Str::replace('{show}', $show, $description);

        if ($page > 1) {
            $description .= ' - страница ' . $page;
        }

        $h1 = config('smart-filters.h1.'.$category->url);
        $h1 = Str::replace('{category}', $category->name, $h1);
        $h1 = Str::replace('{brand}', $brand->name, $h1);

        if ($page > 1) {
            $h1 .= ' - страница ' . $page;
        }

        $smartFilterText = SmartFilterText::where('url', $url)->first();

        $page_description = null;
        if($smartFilterText) {
            $page_description = $smartFilterText->page_description;
        }

        return [
            'title' => $title,
            'description' => $description,
            'h1' => $h1,
            'page_description' => $page_description
        ];
    }

    public function getSizeFilterCategorySeo(Category $category, $size, $page, $url, $min = 0, $max = 0, $show = 20)
    {
        $title = config('smart-filters.title.'.$category->url);
        $title = Str::replace('{category}', $category->name, $title);
        $title = Str::replace('{size}', $size, $title);

        if ($page > 1) {
            $title .= ' - страница ' . $page;
        }

        $description = config('smart-filters.description.'.$category->url);
        $description = Str::replace('{category}', $category->name, $description);
        $description = Str::replace('{size}', $size, $description);
        $description = Str::replace('{show}', $show, $description);

        if ($page > 1) {
            $description .= ' - страница ' . $page;
        }

        $h1 = config('smart-filters.h1.'.$category->url);
        $h1 = Str::replace('{category}', $category->name, $h1);
        $h1 = Str::replace('{size}', $size, $h1);

        if ($page > 1) {
            $h1 .= ' - страница ' . $page;
        }

        $smartFilterText = SmartFilterText::where('url', $url)->first();

        $page_description = null;
        if($smartFilterText) {
            $page_description = $smartFilterText->page_description;
        }

        return [
            'title' => $title,
            'description' => $description,
            'h1' => $h1,
            'page_description' => $page_description
        ];
    }

    public function getTypeFilterCategorySeo(Category $category, $type, $page, $url, $min = 0, $max = 0, $show = 20)
    {
        $title = config('smart-filters.title.'.$category->url);
        $title = Str::replace('{category}', $category->name, $title);
        $title = Str::replace('{type}', $type, $title);

        if ($page > 1) {
            $title .= ' - страница ' . $page;
        }

        $description = config('smart-filters.description.'.$category->url);
        $description = Str::replace('{category}', $category->name, $description);
        $description = Str::replace('{type}', $type, $description);
        $description = Str::replace('{show}', $show, $description);

        if ($page > 1) {
            $description .= ' - страница ' . $page;
        }

        $h1 = config('smart-filters.h1.'.$category->url);
        $h1 = Str::replace('{category}', $category->name, $h1);
        $h1 = Str::replace('{type}', $type, $h1);

        if ($page > 1) {
            $h1 .= ' - страница ' . $page;
        }

        $smartFilterText = SmartFilterText::where('url', $url)->first();

        $page_description = null;
        if($smartFilterText) {
            $page_description = $smartFilterText->page_description;
        }

        return [
            'title' => $title,
            'description' => $description,
            'h1' => $h1,
            'page_description' => $page_description
        ];
    }

    public function getBrandViskoFilterCategorySeo(Category $category, $brand, $page, $url, $min = 0, $max = 0, $show = 20)
    {
        $title = config('smart-filters.title.'.$category->url);
        $title = Str::replace('{category}', $category->name, $title);
        if (is_object($brand)) {
            $brandName = $brand->name;
        } else {
            $brandName = $brand;
        }
        $title = Str::replace('{brand}', $brandName, $title);

        if ($page > 1) {
            $title .= ' - страница ' . $page;
        }

        $description = config('smart-filters.description.'.$category->url);
        $description = Str::replace('{category}', $category->name, $description);
        $description = Str::replace('{brand}', $brandName, $description);
        $description = Str::replace('{show}', $show, $description);

        if ($page > 1) {
            $description .= ' - страница ' . $page;
        }

        $h1 = config('smart-filters.h1.'.$category->url);
        $h1 = Str::replace('{category}', $category->name, $h1);
        $h1 = Str::replace('{brand}', $brandName, $h1);

        if ($page > 1) {
            $h1 .= ' - страница ' . $page;
        }

        $smartFilterText = SmartFilterText::where('url', $url)->first();

        $page_description = null;
        if($smartFilterText) {
            $page_description = $smartFilterText->page_description;
        }

        return [
            'title' => $title,
            'description' => $description,
            'h1' => $h1,
            'page_description' => $page_description
        ];
    }

    public function getItemSeo(Item $item)
    {
        $seo = DB::table('seo')
            ->join('items', 'seo.value', '=', 'items.id')
            ->where([
                ['seo.type', 8],
                ['items.url', $item->url]
            ])
            ->first();

        $title = null;
        $description = null;
        $keywords = null;

        if ($seo) {
            // Title
            $title = $seo->seot;
            if(empty($seo->seot) && !empty($item->name)) {
                $title = $seo->name;
                $title .= ' • Топ цена | '.config('app.name');
            }

            // Description
            $description = $seo->seod;
            if(empty($seo->seod) && !empty($item->name)) {
                $description = $seo->name;
                $description .= ' ☛ Купи онлайн от 【MaxAuto24】 или на ✆ 0895 536 988 ✈ Сигурна и бърза доставка до 48 часа.';
            }

            if ($seo->seok) {
                $keywords = $seo->seok;
            }
        }

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords
        ];
    }

    public function manufacturerSeo(Brand $brand)
    {
        $seo = DB::table('seo')
            ->join('brands', 'seo.value', '=', 'brands.id')
            ->where([
                ['seo.type', 3],
                ['brands.id', $brand->id]
            ])
            ->first();

        $title = null;
        $description = null;
        $keywords = null;

        if ($seo) {
            // Title
            $title = $seo->seot;
            if(empty($seo->seot) && !empty($brand->name)) {
                $title = 'Производител '. $brand->name .' | '.config('app.name');
            }

            // Description
            $description = $seo->seod;
            if(empty($seo->seod) && !empty($brand->name)) {
                $description = null;
            }

            if ($seo->seok) {
                $keywords = $seo->seok;
            }
        }

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => $keywords
        ];
    }
}
