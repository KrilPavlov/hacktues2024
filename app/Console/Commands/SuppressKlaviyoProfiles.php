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
        $now = Carbon::now();
        $aprilFirst2024 = Carbon::create(2024, 4, 1);

        $newsletters = Newsletter::where('date', '<', $aprilFirst2024)
            ->orWhere('date', '>', $now)
            ->get();

        dd($newsletters->count());
        $klaviyoService = new KlaviyoService();

        $klaviyoService->suppressProfile('apavlov@weband.bg');
    }
}
