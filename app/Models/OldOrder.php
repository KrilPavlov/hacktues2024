<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OldOrder extends Model
{
    use HasFactory;

    protected $connection = 'old_db';
    protected $table = 'orders';
}
