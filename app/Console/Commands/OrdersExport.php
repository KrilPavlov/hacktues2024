<?php

namespace App\Console\Commands;

use App\Exports\OrdersExport as OrdersExportCommand;
use App\Models\User;
use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class OrdersExport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:export';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Export orders grouped by user with their total order values';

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
//        $user = User::find(5);
//        dd($user->orders->count());
        $filename = 'orders_export_' . Carbon::now()->format('Y_m_d_His') . '.csv';

        Excel::store(new OrdersExportCommand(), $filename, 'public');

        $this->info('Export completed successfully!');
        $this->info('File saved as: ' . $filename);

        return 0;
    }
}
