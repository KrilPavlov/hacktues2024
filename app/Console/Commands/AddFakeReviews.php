<?php

namespace App\Console\Commands;

use App\Jobs\AddFakeReview;
use Illuminate\Console\Command;

class AddFakeReviews extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'add:fake-reviews';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Adding fake reviews and ratings to products';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        AddFakeReview::dispatch();
    }
}
