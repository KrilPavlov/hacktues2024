<?php

namespace App\Console\Commands\Import;

use App\Jobs\LinsonmotoImportJob;
use App\Jobs\LinsonmotoImportOrchestrator;
use App\Models\Brand;
use App\Models\Item;
use App\Models\ItemMedia;
use App\Models\ItemType;
use App\Models\LinsonmotoCategory;
use App\Models\LinsonmotoProduct;
use App\Models\Seo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;



class LinsonmotoImport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:linsonmoto {--chunk=300}';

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
        Item::whereNotNull('linsonmoto_id')->update(['quantity' => 0]);

        $chunk = (int) $this->option('chunk') ?: 300;

        dispatch(new LinsonmotoImportOrchestrator($chunk));

        $this->info("Старт на импорта. Chunk size = {$chunk}.");

        return self::SUCCESS;
    }
}
