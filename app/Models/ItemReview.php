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

        for ($i = 5; $i > 0; $i--) {
            if ($i > $this->vote) {
                $rating .= '<em class="null"></em>';
            } else {
                $rating .= '<em class="full"></em>';
            }
        }

        return $rating;
    }
}
