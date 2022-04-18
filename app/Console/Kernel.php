<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        /*$schedule->command('add:fake-reviews')->twiceDaily(13, 19);
        $schedule->command('increase:product-ratings')->daily();*/
        $schedule->command('sync:gensoft')->everyFifteenMinutes();
        $schedule->command('generate:sitemap')->daily();
        $schedule->command('generate:sitemap-items-images')->daily();
        $schedule->command('generate:sitemap-blog-images')->daily();
        $schedule->command('generate:products-export-xml')->daily();
        $schedule->command('generate:products-export-b2b-xml')->daily();
        $schedule->command('queue:work --tries=3 --stop-when-empty --timeout=200')->everyMinute()->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
