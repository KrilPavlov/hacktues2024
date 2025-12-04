<?php

namespace App\Console\Commands;

use App\Models\Item;
use Illuminate\Console\Command;

class DeleteLinsonmotoItemsWithoutCategories extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'delete-linsonmoto-items-with-no-categories';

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
        Item::whereNotNull('linsonmoto_id')
            ->whereDoesntHave('categories')
            ->delete();
    }
}
