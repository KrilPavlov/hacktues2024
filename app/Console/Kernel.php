<?php

namespace App\Console;

use App\Jobs\ReleaseStaleLockedOrders;
use App\Jobs\TestJob;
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
        $schedule->command('export:facebook')->daily();
        $schedule->command('sync:gensoft')->everyTwoHours();
        $schedule->command('generate:sitemap')->daily();
        $schedule->command('sync-new-products')->daily();
        //        $schedule->command('sync:deliveries')->daily();
        $schedule->command('generate:sitemap-items-images')->dailyAt('01:00');
        $schedule->command('generate:products-export-xml')->dailyAt('02:00');
        $schedule->command('generate:products-export-b2b-xml')->dailyAt('03:00');
        $schedule->command('generate:products-export-b2b-xml --warehouse=1')->dailyAt('04:00');
        $schedule->command('generate:products-export-b2b-xml --warehouse=9')->dailyAt('05:00');
        $schedule->command('generate:products-export-b2b-xml --warehouse=3')->dailyAt('06:00');
        $schedule->command('queue:work --tries=3 --stop-when-empty --timeout=200')->everyMinute()->withoutOverlapping();
        $schedule->command('orders:check-delivery')->hourly();
        $schedule->command('sync:emag')->hourly();
        $schedule->job(new ReleaseStaleLockedOrders())->everyFiveMinutes();
        $schedule->job(new TestJob())->everyMinute();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
