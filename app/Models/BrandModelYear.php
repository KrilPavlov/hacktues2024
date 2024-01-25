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
    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand');
    }

    public function model()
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
}
