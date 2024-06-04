<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;
    public $timestamps = false;

    const DATE_FORMAT = 'd.m.Y';
    public function getType(){
        return $this->belongsTo(Type::class, 'type');
    }

    public function getPeriod() {
       $start_date = Carbon::parse($this->fdate)->format(self::DATE_FORMAT);
       $end_date = Carbon::parse($this->tdate)->format(self::DATE_FORMAT);

       return $start_date . ' - ' .  $end_date;

    }

    public function getDate($date){
        return Carbon::parse($date)->format(self::DATE_FORMAT);
    }

    public function getImagePath(){
        return asset('Images/Messages/' . $this->image);
    }
}
