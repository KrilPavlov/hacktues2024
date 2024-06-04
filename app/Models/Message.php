<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;
    public $timestamps = false;

    public function getType(){
        return $this->belongsTo(Type::class, 'type');
    }

    public function getPeriod() {
       $start_date = Carbon::parse($this->fdate)->format(config('app.date_format'));
       $end_date = Carbon::parse($this->tdate)->format(config('app.date_format'));

       return $start_date . ' - ' .  $end_date;

    }

    public function getDate($date){
        return Carbon::parse($date)->format(config('app.date_format'));
    }

    public function getImagePath(){
        return asset('Images/Messages/' . $this->image);
    }
}
