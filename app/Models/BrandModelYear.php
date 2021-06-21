<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BrandModelYear extends Model
{
    use HasFactory;

    protected $table = 'brands_models_years';

    // Relations
    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand');
    }

    public function model()
    {
        return $this->belongsTo(BrandModel::class, 'model');
    }
}
