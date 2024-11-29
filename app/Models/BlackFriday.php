<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class BlackFriday extends Model
{
    use HasFactory;

    protected $fillable = [
        'start_date',
        'end_date',
        'limit',
        'title'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    protected $table = 'black_friday';

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('start_date', '<=', now())->where('end_date', '>=', now());
    }

    //Methods
    public function getFormattedDateRange()
    {
        Carbon::setLocale('bg');

        $startDate = Carbon::parse($this->start_date);
        $endDate = Carbon::parse($this->end_date);

        $formattedStartDate = $startDate->translatedFormat('d F Y');
        $formattedEndDate = $endDate->translatedFormat('d F Y');

        if ($startDate->format('F Y') === $endDate->format('F Y')) {
            $formattedDateRange = "от {$startDate->day} до {$endDate->day} {$startDate->translatedFormat('F Y')}";
        } else {
            $formattedDateRange = "от {$formattedStartDate} до {$formattedEndDate}";
        }

        return $formattedDateRange;
    }

}
