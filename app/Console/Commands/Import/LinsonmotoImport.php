<?php

namespace App\Console\Commands\Import;

use App\Jobs\LinsonmotoImportOrchestrator;
use App\Models\Item;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;



class LinsonmotoImport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:linsonmoto {--chunk=100}';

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
        $message = now() . ' - Start linsonmoto sync!';
        Log::info($message);

        Item::whereNotNull('linsonmoto_id')->update(['quantity' => 0, 'published' => false]);

        $chunk = (int) $this->option('chunk') ?: 300;

        dispatch(new LinsonmotoImportOrchestrator($chunk));

        $this->info("Старт на импорта. Chunk size = {$chunk}.");

        return self::SUCCESS;
    }
}
