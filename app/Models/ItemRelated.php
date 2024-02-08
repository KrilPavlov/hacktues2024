<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemRelated extends Model
{
    use HasFactory;
    protected $table = 'items_related';
    public $timestamps = false;

}
