<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Console\Command;

class NewProductsSync extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync-new-products';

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
        // $new_items_category = Category::withoutGlobalScopes()->where('url', 'novi-predlozheniya')->first();

        // $items = Item::where(function ($query) {
        //     $query->where('new', '>', time())
        //         ->orWhere('up', '>', time());
        // })
        //     ->where('published', 1)
        //     ->whereIn('status', [1, 2, 3])
        //     ->get(['id'])
        //     ->pluck('id');

        // $new_items_category->items()->sync($items);

        Item::where('new', '<=', time())
            ->update(['new' => null]);

        Item::where('up', '<=', time())
            ->update(['up' => null]);
    }
}
