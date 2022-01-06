<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Item;
use App\Models\ItemReview;

class IncreaseProductAverageRating implements ShouldQueue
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
        $items = Item::where('reating', '<=', 4.2)->limit(200)->get();

        foreach ($items as $item) {
            $seedRev = new ItemReview;
            $seedRev->vote = rand(4,5);
            $seedRev->text = 'Супер продукт, работи ...';      // TODO: Make random text
            $seedRev->date = time();
            $seedRev->item = $item->id;
            $seedRev->username = 'Митко';         // TODO: Make random name
            $seedRev->save();

            $item->saveAverageRating();
        }
    }
}
