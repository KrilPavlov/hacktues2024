<?php


namespace App\Services\Admin;

use App\Models\Brand;
use App\Models\BrandModel;
use App\Models\BrandModelYear;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemCompatible;
use App\Models\ItemMedia;
use App\Models\ItemMediaB2b;
use App\Models\ItemRelated;
use App\Models\ItemType;
use App\Models\ItemVariationType;
use App\Models\Seo;
use App\Models\Warehouse;
use Carbon\Carbon;
use DateTime;
use Illuminate\Support\Str;
use App\Services\Admin\EmagService;

class ItemService
{
    protected $emagService;
    public function __construct(EmagService $emagService)
    {
        $this->emagService = $emagService;
    }

    public function store(array $data, Item $item)
    {
        // Generate slug
        if (blank($data['url'])) {
            $data['url'] = $this->generateSlug($data['product_name']);
        }

        $item->url = $data['url'];
        $item->status = $data['status'];
        $item->manufacturer = $data['manufacturer'];
        $item->manufacturer = $data['manufacturer'];
        $item->published = isset($data['published']) ? 1 : 0;
        $item->hide_price_when_out_of_stock = isset($data['stock_hide']) ? 1 : 0;
        $item->status_delivery_on_request = isset($data['delivery_on_request']) ? 1 : 0;
        $item->is_in_black_friday = isset($data['is_in_black_friday']) ? 1 : 0;
        $item->name = $data['product_name'];
        $item->url = $data['url'];
        $item->code = $data['code'];
        $item->ean = $data['ean'];
        $item->s_code = $data['s_code'];
        $item->quantity = $data['quantity'];
        $item->label = $this->getLabel($data, $item);
        $item->text = $data['short_text'];
        $item->description = $data['description'];
        $item->description_b2b = $data['description_b2b'];
        $item->b2b_text = $data['b2b_short_text'];
        $item->guaranty = $data['guaranty'];
        $item->price = $data['price'];
        $item->value = $data['b2b_price'];
        $item->promo = $data['promo'];
        $item->delivery = $data['weight'];
        $item->promo = $data['promo'];
        $item->admin_note = $data['admin_note'];
        if (isset($data['fdate']) && $data['promo']) {
            $item->fdate = DateTime::createFromFormat('d.m.Y', $data['fdate'])->getTimestamp();
        }
        if (isset($data['tdate']) && $data['promo']) {
            $item->tdate = DateTime::createFromFormat('d.m.Y', $data['tdate'])->getTimestamp();
        }
        if (isset($data['sdate']) && $data['b2b_promo']) {
            $item->sdate = DateTime::createFromFormat('d.m.Y', $data['sdate'])->getTimestamp();
        }
        if (isset($data['edate']) && $data['b2b_promo']) {
            $item->edate = DateTime::createFromFormat('d.m.Y', $data['edate'])->getTimestamp();
        }
        $new = Carbon::now()->addMonth()->timestamp;
        if (isset($data['new_product'])) {
            $item->new = $new;
        }
        if (isset($data['b2b_new_product'])) {
            $item->up = $new;
        }
        $item->save();




        $this->setWarehouseStatus($data, $item);
        $this->setMarketplace($data, $item);
        $this->setSeo($data, $item);
        $this->setCategories($data, $item);
        $this->setItemRelated($data, $item);
        $this->setCompatibleModels($item, $data);
        $this->setVariations($item, $data);
        $item->setQuantityStatus();
        $response = [];
        if ($item->emag && $item->published) {
            $response = $this->emagService->uploadProduct($item);
            if (isset($response['isError']) && $response['isError']) {
                $item->emag = false;
                $item->save();
            }
        }
        //$this->emagService->readCategory(3950);
        //$this->emagService->readVat();
        return $response;
    }
    public function update(array $data, Item $item)
    {
        // Generate slug
        if (blank($data['url'])) {
            $data['url'] = $this->generateSlug($data['product_name']);
        }

        $item->visibility = $data['visibility'];
        $item->status = $data['status'];
        $item->manufacturer = $data['manufacturer'];
        $item->published = isset($data['published']) ? 1 : 0;
        $item->hide_price_when_out_of_stock = isset($data['stock_hide']) ? 1 : 0;
        $item->status_delivery_on_request = isset($data['delivery_on_request']) ? 1 : 0;
        $item->is_in_black_friday = isset($data['is_in_black_friday']) ? 1 : 0;
        $item->name = $data['product_name'];
        $item->url = $data['url'];
        $item->code = $data['code'];
        $item->ean = $data['ean'];
        $item->s_code = $data['s_code'];
        $item->quantity = $data['quantity'];
        $item->label = $this->getLabel($data, $item);
        $item->text = $data['short_text'];
        $item->description = $data['description'];
        $item->description_b2b = $data['description_b2b'];
        $item->b2b_text = $data['b2b_short_text'];
        $item->guaranty = $data['guaranty'];
        $item->price = $data['price'];
        $item->value = $data['b2b_price'];
        $item->promo = $data['promo'];
        $item->sale = $data['b2b_promo'];
        $item->delivery = $data['weight'];
        $item->fdate = null;
        $item->tdate  = null;
        $item->sdate = null;
        $item->edate = null;

        if (isset($data['fdate']) && $data['promo']) {
            $dt = DateTime::createFromFormat('d.m.Y', $data['fdate']);
            $dt->setTime(0, 0, 0); // 00:00:00
            $item->fdate = $dt->getTimestamp();
        }
        if (isset($data['tdate']) && $data['promo']) {
            $dt = DateTime::createFromFormat('d.m.Y', $data['tdate']);
            $dt->setTime(23, 59, 59); // 23:59:59
            $item->tdate = $dt->getTimestamp();
        }
        if (isset($data['sdate']) && $data['b2b_promo']) {
            $item->sdate = DateTime::createFromFormat('d.m.Y', $data['sdate'])->getTimestamp();
        }
        if (isset($data['edate']) && $data['b2b_promo']) {
            $item->edate = DateTime::createFromFormat('d.m.Y', $data['edate'])->getTimestamp();
        }
        $item->save();

        $this->setWarehouseStatus($data, $item);
        $this->setMarketplace($data, $item);
        $this->setSeo($data, $item);
        $this->setCategories($data, $item);
        $this->setItemRelated($data, $item);
        $this->setVariations($item, $data);
        $this->setCompatibleModels($item, $data);
        $item->setQuantityStatus();
        $response = [];

        if ($item->emag && $item->published) {
            $response = $this->emagService->updateProduct($item);
            if (isset($response['isError']) && $response['isError']) {
                $item->emag = false;
                $item->save();
            }
        } else {
            $this->emagService->makeInactive($item);
        }
        //$this->emagService->readCategory(3950);
        //$this->emagService->readVat();

        return $response;
    }

    // TODO extract to a helper
    private function generateSlug($name)
    {
        $slug = 'pr-' . Str::slug($name);
        $count = Item::where('url', $slug)->count();
        if ($count > 0) {
            $slug = $slug . '-' . $count;
        }
        return $slug;
    }

    public function clone(Item $product)
    {
        if ($product) {
            $new_product = $product->replicate();
            $new_product->published = 0;
            $new_product->new = Carbon::now()->addMonth()->timestamp;
            $new_product->up = Carbon::now()->addMonth()->timestamp;
            $new_name = $product->name;
            $new_url = $product->url;
            do {
                $new_name = $new_name . '-copy';
                $new_url = $new_url . '-copy';
            } while (Item::withoutGlobalScopes()->where('url', $new_url)->exists());
            $new_product->name = $new_name;
            $new_product->url = $new_url;
            $new_product->save();

            $old_compatible = ItemCompatible::where('item', $product->id)->get();
            foreach ($old_compatible as $compatible) {
                $new_compatible = $compatible->replicate();
                $new_compatible->item = $new_product->id;
                $new_compatible->save();
            }

            $old_seo = Seo::where('type', 8)->where('value', $product->id)->first();
            if ($old_seo) {
                $new_seo = $old_seo->replicate();
                $new_seo->value = $new_product->id;
                $new_seo->save();
            }

            if ($product->categories()->exists()) {
                foreach ($product->categories() as $category) {
                    $new_product->categories()->attach($category);
                }
            }
            $old_item_related = ItemRelated::where('item', $product->id)->get();
            if ($old_item_related->count()) {
                foreach ($old_item_related as $item) {
                    $new_product_related = $item->replicate();
                    $new_product_related->item = $new_product->id;
                    $new_product_related->save();
                }
            }

            $old_variations = ItemType::where('item', $product->id)->get();
            if ($old_variations->count()) {
                foreach ($old_variations as $variation) {
                    $new_product_variation = $variation->replicate();
                    $new_product_variation->item = $new_product->id;
                    $new_product_variation->save();
                }
            }

            $old_item_media = ItemMedia::where('item', $product->id)->get();
            if ($old_item_media->count()) {
                foreach ($old_item_media as $image) {
                    $new_item_image = $image->replicate();
                    $new_item_image->item = $new_product->id;
                    $new_item_image->save();
                }
            }
            $old_item_b2b_media = ItemMediaB2b::where('item', $product->id)->get();
            if ($old_item_b2b_media->count()) {
                foreach ($old_item_b2b_media as $image) {
                    $new_item_image = $image->replicate();
                    $new_item_image->item = $new_product->id;
                    $new_item_image->save();
                }
            }
            $new_products_category = Category::where('url', 'novi-predlozheniya')->first();
            $new_product->categories()->attach($new_products_category->id);
            return $new_product;
        }
        return null;
    }

    private function setWarehouseStatus($data, $item)
    {
        $warehouses = Warehouse::all();
        $item->warehouse_1_status = 0;
        $item->warehouse_9_status = 0;
        $item->warehouse_plovdiv_status = 0;
        foreach ($warehouses as $warehouse) {
            if (isset($data['warehouse-' . $warehouse->id])) {
                switch ($warehouse->id) {
                    case 1:
                        $item->warehouse_1_status = 1;
                        break;

                    case 2:
                        $item->warehouse_9_status = 1;
                        break;

                    case 3:
                        $item->warehouse_plovdiv_status = 1;
                        break;
                }
            }
        }
        $item->save();
    }
    private function setCompatibleModels($item, $data)
    {
        $old_compatible = ItemCompatible::where('item', $item->id)->get();
        foreach ($old_compatible as $compatibility) {
            $compatibility->delete();
        }

        if (isset($data['compatibility_brands'])) {
            foreach ($data['compatibility_brands'] as $key => $value) {
                if (isset($data['compatibility_models']) && count($data['compatibility_models']) > 0) {
                    $this->setModels($data['compatibility_models'], $item, $data['compatibility_years']);
                } else {
                    $compatibility = new ItemCompatible;
                    $compatibility->item = $item->id;
                    $compatibility->brand = $value;
                    $compatibility->model = null;
                    $compatibility->year = null;
                    $compatibility->save();
                }
            }
        }
    }

    private function setModels(&$models_ids, $item, &$years_ids)
    {
        foreach ($models_ids as $key => $model) {
            if ($years_ids && count($years_ids) > 0) {
                $this->setModelYears($item, $years_ids);
            } else {
                $brand_model = BrandModel::find($model);
                if ($brand_model) {
                    $compatibility = new ItemCompatible;
                    $compatibility->item = $item->id;
                    $compatibility->brand = $brand_model->brandRelation->id;
                    $compatibility->model = $model;
                    $compatibility->year = null;
                    $compatibility->save();
                }
            }
            unset($models_ids[$key]);
        }
    }

    private function setModelYears($item, &$years_ids)
    {
        foreach ($years_ids as $key => $year) {
            $model_year = BrandModelYear::find($year);
            if ($model_year) {
                $compatibility = new ItemCompatible;
                $compatibility->item = $item->id;
                $compatibility->brand = $model_year->getBrand()->id;
                $compatibility->model = $model_year->getModel()->id;
                $compatibility->year = $year;
                $compatibility->save();
            }
            unset($years_ids[$key]);
        }
    }

    private function setVariations(Item $item, $data)
    {
        if (isset($data['color_id'])) {
            foreach ($data['color_id'] as $i => $value) {
                if ($data['color_id'][$i] && $data['color_code'][$i]) {
                    $color = null;
                    $new_color = null;
                    if (is_numeric($data['color_id'][$i])) {
                        $color = ItemVariationType::find(intval($data['color_id'][$i]));
                        $new_color = new ItemType;
                    } else {
                        $exist = ItemType::where('name', $data['color_id'][$i])
                            ->where('item', $item->id)
                            ->where('class', 1)->first();

                        if ($exist) {
                            $new_color = $exist;
                        } else {
                            $new_color = new ItemType;
                        }
                        $color = ItemVariationType::where('name', $data['color_id'][$i])->first();
                    }
                    if ($color) {
                        $new_color->name = $color ? $color->name : $data['color_id'][$i];
                        $new_color->item = $item->id;
                        $new_color->class = 1;
                        $new_color->price = $data['color_price'][$i] ?? 0;
                        $new_color->quantity = $data['color_quantity'][$i] ?? 1;
                        $new_color->value = $data['color_code'][$i];
                        $new_color->sort = $data['color_sort'][$i];
                        $new_color->type_id = $color->id;
                        $new_color->save();
                    }
                }
            }
        }

        $size_quantity = count($data['new_size_name']);
        if ($size_quantity) {
            for ($i = 0; $i < $size_quantity; ++$i) {
                if ($data['new_size_name'][$i]) {
                    $new_size = null;
                    $exist = ItemType::where('name', $data['new_size_name'][$i])
                        ->where('item', $item->id)
                        ->where('class', 2)
                        ->where('value', 'Размер')->first();
                    if ($exist) {
                        $new_size = $exist;
                    } else {
                        $new_size = new ItemType;
                    }
                    $new_size->name = $data['new_size_name'][$i];
                    $new_size->item = $item->id;
                    $new_size->class = 2;
                    $new_size->price = $data['size_price'][$i] ?? 0;
                    $new_size->quantity = $data['size_quantity'][$i] ?? 0;
                    $new_size->value = 'Размер';
                    $new_size->sort = $data['size_sort'][$i] ?? 0;
                    $new_size->is_filter_only = $data['size_filter'][$i] ?? 0;
                    $new_size->type_id = 0;
                    $new_size->save();
                }
            }
        }

        $custom_quantity = count($data['custom_name']);
        if ($custom_quantity) {
            for ($i = 0; $i < $custom_quantity; ++$i) {
                if ($data['custom_name'][$i]) {
                    $custom = null;
                    $exist = ItemType::where('name', $data['custom_name'][$i])
                        ->where('item', $item->id)
                        ->where('class', 2)->first();

                    if ($exist) {
                        $custom = $exist;
                    } else {
                        $custom = new ItemType;
                    }
                    $custom->name = $data['custom_name'][$i];
                    $custom->item = $item->id;
                    $custom->class = 2;
                    $custom->price = $data['custom_price'][$i] ?? 0;
                    $custom->quantity = $data['custom_quantity'][$i] ?? 0;
                    $custom->value = $data['custom_value'][$i];
                    $custom->sort = $data['custom_sort'][$i];
                    $custom->is_filter_only = $data['custom_filter'][$i] ?? 0;
                    $custom->type_id = 0;
                    $custom->save();
                }
            }
        }
        if (!ItemType::where('item', $item->id)->where('is_filter_only', 0)->get()->isEmpty()) {
            $item->quantity = ItemType::where('item', $item->id)->where('is_filter_only', 0)->sum('quantity');
        }
    }
    private function setSeo($data, $item)
    {
        $seo = Seo::where('type', 8)->where('value', $item->id)->first();
        if (!$seo) {
            $seo = new Seo;
            $seo->value = $item->id;
            $seo->type = 8;
        }
        $seo_keys = json_decode($data['seo_keys'], true);
        if ($seo_keys) {
            $valuesArray = array_column($seo_keys, 'value');
            $seo->seok = implode(', ', $valuesArray);
        }
        $seo->seot = $data['seo_title'];
        $seo->seod = $data['seo_description'];
        $seo->save();
    }

    private function setCategories($data, $item)
    {
        $new_products_category = Category::where('url', 'novi-predlozheniya')->first();
        $is_new_product = $item->isNew() ||  $item->isUp();
        if ($item->categories()->exists()) {
            $item->categories()->detach();
        }
        $item->categories()->attach($data['category']);
        $is_in_new_category = $item->categories()->where('url', 'novi-predlozheniya')->exists();
        if ($is_new_product && !$is_in_new_category) {
            $item->categories()->attach($new_products_category->id);
        } else if (!$is_new_product && $is_in_new_category) {
            $item->categories()->detach($new_products_category->id);
        }
    }

    private function setItemRelated($data, $item)
    {
        // Should we look for reverse searching?
        ItemRelated::where('item', $item->id)->delete();
        if (isset($data['connected_items'])) {
            foreach ($data['connected_items'] as $product) {
                $related_item = new ItemRelated;
                $related_item->item = $item->id;
                $related_item->product = $product;
                $related_item->save();
            }
        }
    }

    private function getLabel($data, $item)
    {
        $arr = [];
        $arr['background'] =  $data['background'];
        $arr['color']  = $data['color'];
        $arr['text'] = $data['label'];
        return serialize($arr);
    }

    private function getFormatedDate($date)
    {
        if ($date) {
            return DateTime::createFromFormat('d.m.Y', $date)->getTimestamp();
        }
        return null;
    }

    private function setMarketplace($data, $item)
    {
        $item->emag = isset($data['emag']) ? 1 : 0;
        $item->olx = isset($data['olx']) ? 1 : 0;
        $item->bazar = isset($data['bazar']) ? 1 : 0;
        $item->save();
    }
}
