<?php

namespace App\Console\Commands;

use App\Libraries\Econt;
use App\Models\City;
use Illuminate\Console\Command;

class SyncCities extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync-cities';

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
        $econt = new Econt;

        $cities = $econt->getCities();

        if (count($cities)) {
            foreach ($cities as $city) {
                $econtCity = new City;
                $econtCity->zip = $city['postCode'];
                $econtCity->name = $city['name'];
                $econtCity->country = 'Bulgaria';
                $econtCity->save();
            }
        }
    }
}
