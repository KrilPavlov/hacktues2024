<?php

namespace Database\Seeders;

use App\Models\FakeReview;
use Illuminate\Database\Seeder;

class FakeReviewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $fakeReview = new FakeReview();
        $fakeReview->day = 0;
        $fakeReview->created_reviews = 0;
        $fakeReview->seed_time = 0;
        $fakeReview->save();
    }
}
