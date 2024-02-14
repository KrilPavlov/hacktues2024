<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrandModel extends Model
{
    use HasFactory;

    protected $table = 'brands_models';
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

    public function years()
    {
        return $this->hasMany(BrandModelYear::class, 'model');
    }

    public function getBrand(){
        return Brand::find($this->brand);
    }

    public function getTreeName()
    {
        return $this->brandRelation->name . ' -> ' . $this->name;
    }
}
