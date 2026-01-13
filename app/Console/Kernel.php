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
        \App\Console\Commands\TestScheduleCommand::class,
    ];

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function bootstrap()
    {
        parent::bootstrap();

        // Увеличаване на лимита на паметта за console командите
        ini_set('memory_limit', '512M');
    }

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('export:facebook')->daily();
        $schedule->command('sync:gensoft --all')->everyTwoHours();
        $schedule->command('generate:sitemap')->daily();
        $schedule->command('sync-new-products')->daily();
        $schedule->command('stock-again-sync')->daily();
        //        $schedule->command('sync:deliveries')->daily();
        $schedule->command('generate:sitemap-items-images')->dailyAt('01:00');
        $schedule->command('generate:products-export-xml')->everyFourHours();
        $schedule->command('generate:products-export-b2b-xml')->everyFourHours();
        $schedule->command('generate:products-export-b2b-xml --warehouse=1')->everyFourHours();
        $schedule->command('generate:products-export-b2b-xml --warehouse=9')->everyFourHours();
        $schedule->command('generate:products-export-b2b-xml --warehouse=3')->everyFourHours();

        $schedule->command('generate:products-export-b2b-csv --warehouse=9')->everyFourHours();
        $schedule->command('export:dimitrovgrad-csv --category-slug=gumeni-stelki --manufacturer=2')->everyThreeHours();

        $schedule->command('queue:work --tries=3 --stop-when-empty --timeout=200')->everyMinute()->withoutOverlapping();
        $schedule->command('orders:check-delivery')->hourly();
        $schedule->command('sync:emag')->hourly();
        $schedule->job(new ReleaseStaleLockedOrders())->everyFiveMinutes();
        $schedule->command('import:linsonmoto')->dailyAt('06:00');
        $schedule->command('queue:work --queue=linsonmoto --tries=5 --timeout=120 --stop-when-empty');
        $schedule->command('export:b2c-customers')->dailyAt('06:00');
        $schedule->command('queue:work --queue=exports --tries=5 --timeout=120 --stop-when-empty');

        // New Year's Eve 2025 - Put site in maintenance mode at 23:59
        $schedule->command('down')->dailyAt('23:59')->when(function () {
            return now()->format('Y-m-d') === '2025-12-31';
        });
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
