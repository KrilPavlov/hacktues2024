<?php

namespace App\Jobs;

use App\Models\FakeReview;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Item;
use App\Models\ItemReview;

class AddFakeReview implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $items = Item::whereDoesntHave('reviews');
        $fakeReview = FakeReview::limit(1)->latest()->first();

        // get in if its the first or second time seeding for today ... because we seed 2 times daily
        if($fakeReview->seed_time <= 1) {

            $createdReviews = 0;
            // 20% chance to skip the day or to skip the second seed for the day
            if (rand(1, 100) >= 20) {

                // if its the last day get all items and fill
                if ($fakeReview->day == 30) {
                    $items = $items->get();
                } else {
                    $currentDayPercent = rand(1, 5) + ($fakeReview->day / 2);
                    $numberOfRecords = $items->count() * ($currentDayPercent / 100);
                    $items = $items->limit($numberOfRecords)->get();
                }

                foreach ($items as $item) {
                    $reviewsForItem = rand(1,19);
                    for ($i = 0; $i <= $reviewsForItem; $i++) {
                        $seedRev = new ItemReview;
                        $seedRev->vote = rand(3,5);
                        $seedRev->text = 'Доволен съм, върши ми страхотна работа !';      // TODO: Make random text
                        $seedRev->date = time();            // TODO: Make random time
                        $seedRev->item = $item->id;
                        $seedRev->username = 'Петър';         // TODO: Make random name
                        $seedRev->save();

                        $item->saveAverageRating();
                        $createdReviews++;
                    }
                }
            } else {
                $fakeReview->seed_time = 2;
            }

            $fakeReview->created_reviews += $createdReviews;
            $fakeReview->seed_time += 1;
            $fakeReview->save();
        } else {
            // its a new day so we create new fake review
            $newFakeReview = new FakeReview();
            $createdReviews = 0;
            // 20% chance to skip the first seed
            if(rand(1, 100) >= 20) {
                // take between 1 and 5 % + current day / 2
                $currentDayPercent = rand(1, 5) + ($fakeReview->day / 2);
                $numberOfRecords = $items->count() * ($currentDayPercent / 100);
                $items = $items->limit($numberOfRecords)->get();

                foreach ($items as $item) {
                    $reviewsForItem = rand(1,19);
                    for ($i = 0; $i <= $reviewsForItem; $i++) {
                        $seedRev = new ItemReview;
                        $seedRev->vote = rand(3,5);
                        $seedRev->text = 'Супер качество !';      // TODO: Make random text
                        $seedRev->date = time();            // TODO: Make random time
                        $seedRev->item = $item->id;
                        $seedRev->username = 'Ивайло';         // TODO: Make random name
                        $seedRev->save();

                        $item->saveAverageRating();
                        $createdReviews++;
                    }
                }
            }

            $newFakeReview->created_reviews = $createdReviews;
            $newFakeReview->day = $fakeReview->day + 1;
            $newFakeReview->seed_time = 0;
            $newFakeReview->save();
        }
    }
}
