<?php


namespace App\Services\Admin;


use App\Models\Item;
use App\Models\ItemRelated;
use App\Models\Seo;

class ItemService
{

    public function store(array $data, Item $item)
    {
        $item->url = $data['url'];
        $item->status = $data['status'];
        $item->manufacturer = $data['manufacturer'];
        $item->published = $data['published'];
        $item->name = $data['product_name'];
        $item->url = $data['url'];
        $item->code = $data['code'];
        $item->ean = $data['ean'];
        $item->s_code = $data['s_code'];
        $item->quantity = $data['quantity'];
        $item->label = $this->getLabel($data, $item);
        $item->text = $data['short_text'];
        $item->description = $data['description'];
        $item->guaranty = $data['guaranty'];
        $item->price = $data['price'];
        $item->promo = $data['promo'];
        $item->delivery = $data['weight'];
        $item->warehouse = serialize($data['warehouse']);
        $item->promo = $data['promo'];
        $item->fdate = $this->getFormatedDate($data['fdate']);
        $item->tdate = $this->getFormatedDate($data['tdate']);
        $item->save();

        $this->setMarketplace($data, $item);
        $this->setSeo($data, $item);
        $this->setCategories($data, $item);
        $this->setItemRelated($data, $item);
        

        return $item;
    }
    public function update(array $data, Item $item)
    {
        $item->visibility = $data['visibility'];
        $item->status = $data['status'];
        $item->manufacturer = $data['manufacturer'];
        $item->published = $data['published'] ?? 0;
        $item->hide_price_when_out_of_stock = $data['stock_hide'] ?? 0;
        $item->status_delivery_on_request = $data['delivery_on_request'] ?? 0;
        $item->name = $data['product_name'];
        $item->url = $data['url'];
        $item->code = $data['code'];
        $item->ean = $data['ean'];
        $item->s_code = $data['s_code'];
        $item->quantity = $data['quantity'];
        $item->label = $this->getLabel($data, $item);
        $item->text = $data['short_text'];
        $item->description = $data['description'];
        $item->guaranty = $data['guaranty'];
        $item->price = $data['price'];
        $item->promo = $data['promo'];
        $item->delivery = $data['weight'];
        $item->warehouse = serialize($data['warehouse']);

        $item->promo = $data['promo'];
        $item->fdate = $this->getFormatedDate($data['fdate']);
        $item->tdate = $this->getFormatedDate($data['tdate']);
        $item->up = now()->getTimestamp();
        $item->save();
        $this->setMarketplace($data, $item);

        $this->setSeo($data, $item);
        $this->setCategories($data, $item);
        $this->setItemRelated($data, $item);
        

        return $item;
    }

    private function setSeo($data, $item){
        $seo = Seo::where('type' , 8)->where('value', $item->id)->first();
        if(!$seo->exists()){
            $seo = new Seo;
        }
        $seo_keys = json_decode($data['seo_keys'], true);
        $seo->seok = implode(', ',array_column($seo_keys,'value'));
        $seo->seot = $data['seo_title'];
        $seo->seod = $data['seo_description'];
        $seo->save();
    }

    private function setCategories($data, $item) {
        if ($item->categories()->exists()) {
            $item->categories()->detach();
        }
        $item->categories()->attach($data['category']);
    }

    private function setItemRelated($data, $item){
        // Should we look for reverse searching?
        ItemRelated::where('item', $item->id)->delete();
        foreach($data['connected_items'] as $product){
            $related_item = new ItemRelated;
            $related_item->item = $item->id;
            $related_item->product = $product;
            $related_item->save();
        }
    }

    private function getLabel($data, $item){
        $arr = [];
        $arr['background'] =  $data['background'];
        $arr['color']  = $data['color'];
        $arr['text' ] = $data['label'];
        return serialize($arr);
    }

    private function getFormatedDate($date) {
        if(!blank($date)){
            return date("Y-m-d", strtotime($date));
        }
        return null;
    }

    private function setMarketplace($data, $item){
        if(isset($data['emag'])){
            $item->emag = $data['emag'];
        }
        if(isset($data['olx'])){
            $item->olx = $data['olx'];
        }
        if(isset($data['bazar'])){
            $item->bazar = $data['bazar'];
        }
        $item->save();
    }
}
