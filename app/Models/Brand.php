<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable =
    [
        'type',
        'class',
        'url',
        'name',
    ];

    public function getRouteKeyName()
    {
        return 'url';
    }

    // Relations
    public function models()
    {
        return $this->hasMany(BrandModel::class, 'brand');
    }

    public function items()
    {
        return $this->hasMany(Item::class, 'manufacturer');
    }

    public function userDiscount()
    {
        return $this->belongsToMany(User::class, 'brand_user_discount')->withPivot('discount');;
    }

    // Helper functions
    public function getTextCutted()
    {
        return substr(strip_tags($this->text), 0, 130) . '...';
    }

    public function getBrandType()
    {
        return Type::find($this->type);
    }

    public function getImagePath()
    {
        return asset('Images/Brands/' . $this->image);
    }

    public function freeDelivery()
    {
        return $this->hasOne(FreeDelivery::class, 'product_id')->where('type', 2);
    }
}
