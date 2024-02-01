<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrandModelYear extends Model
{
    use HasFactory;

    protected $table = 'brands_models_years';
    public $timestamps = false;

    public function getRouteKeyName()
    {
        return 'url';
    }

    // Relations
    public function brandRelation()
    {
        return $this->belongsTo(Brand::class, 'brand');
    }

    public function modelRelation()
    {
        return $this->belongsTo(BrandModel::class, 'model');
    }

    public function getModel(){
        $model = BrandModel::find($this->model);
        if($model){
            return $model;
        }
        return null;
    }
    public function getBrand(){
        $brand = Brand::find($this->brand);
        if($brand){
            return $brand;
        }
        return null;
    }

    public function getTreeName()
    {
        $brand = $this->getBrand();
        $model = $this->getModel();
        if($brand && $model){
            return $brand->name . ' -> ' . $model->name . ' -> ' . $this->year;
        }
        return $this->year;
    }
}
