<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemCompatible extends Model
{
    use HasFactory;

    protected $table = 'items_compatibles';
    public $timestamps = false;

    // Relations
    public function brandRelation()
    {
        return $this->belongsTo(Brand::class, 'brand');
    }

    public function modelRelation()
    {
        return $this->belongsTo(BrandModel::class, 'model');
    }

    public function yearRelation()
    {
        return $this->belongsTo(BrandModelYear::class, 'year');
    }
}
