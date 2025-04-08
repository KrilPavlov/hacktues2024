<?php

namespace App\Console\Commands;

use App\Events\NewSubscriberToNewsletter;
use App\Models\Newsletter;
use Illuminate\Console\Command;

class UploadExistingSubscribersToKlaviyo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'klaviyo:subscribers-upload';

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
        Newsletter::where('active', '!=', 0)
            ->chunk(100, function ($subscribers) {
                foreach ($subscribers as $subscriber) {
                    NewSubscriberToNewsletter::dispatch($subscriber);
                }
            });
    }
}
