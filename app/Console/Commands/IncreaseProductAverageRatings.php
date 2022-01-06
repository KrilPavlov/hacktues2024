<?php

namespace App\Console\Commands;

use App\Jobs\IncreaseProductAverageRating;
use Illuminate\Console\Command;

class IncreaseProductAverageRatings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'increase:product-ratings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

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
        IncreaseProductAverageRating::dispatch();
    }
}
