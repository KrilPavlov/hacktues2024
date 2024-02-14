<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EcontStreet extends Model
{
    use HasFactory;
    public function econtCity()
    {
        return $this->belongsTo(EcontCity::class);
    }
}
