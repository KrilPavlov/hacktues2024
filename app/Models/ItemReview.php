<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ItemReview extends Model
{
    use HasFactory;

    protected $table = 'items_reviews';
    public $timestamps = false;

    // Relations
    public function itemRelation()
    {
        return $this->belongsTo(Item::class, 'item');
    }

    public function userRelation()
    {
        return $this->belongsTo(User::class, 'user');
    }

    // Helper functions
    public function getRatingHtml()
    {
        $rating = '';

        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $this->vote) {
                $rating .= '<em class="full"></em>';
            } else {
                $rating .= '<em class="null"></em>';
            }
        }

        return $rating;
    }
}
