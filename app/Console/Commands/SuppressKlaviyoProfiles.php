<?php

namespace App\Console\Commands;

use App\Models\Newsletter;
use App\Services\KlaviyoService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class SuppressKlaviyoProfiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'klaviyo:suppress-profiles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Suppress old Klaviyo Profiles';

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
//        $newsletters = Newsletter::where('active', 0)->get();
//
//        foreach ($newsletters as $newsletter) {
//            $klaviyoService = new KlaviyoService();
//            $klaviyoService->suppressProfile($newsletter->email);
//        }

    }
}
