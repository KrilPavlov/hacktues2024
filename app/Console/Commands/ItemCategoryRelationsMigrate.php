<?php

namespace App\Console\Commands;

use App\Models\Category;
use Illuminate\Console\Command;

class ItemCategoryRelationsMigrate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'items-categories:connect';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Connects the parent category of child categories directly to the items';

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
        // Get all child categories
        $childCategories = Category::has('parent');
    }
}
