<?php

namespace App\Console\Commands;

use App\Models\Item;
use Illuminate\Console\Command;
use App\Services\Admin\EmagService;


class SyncEmagQty extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:emag';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync Emag products qty';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    protected $emag;
    public function __construct()
    {
        parent::__construct();
        $this->emag = new EmagService();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $items = Item::where('emag', 1)->get();
        foreach ($items as $item) {
            try {
                $this->emag->updateStock($item);
            } catch (\Exception $e) {
                $item->emag = 0;
                $item->save();
            }
        }
    }
}
