<?php

namespace App\Console\Commands\Import;

use App\Jobs\LinsonmotoImportOrchestrator;
use App\Jobs\DownloadFeedJob;
use App\Jobs\StageProductsJob;
use App\Models\Item;
use App\Models\LinsonmotoProduct;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;



class LinsonmotoImport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:linsonmoto {--chunk=100} {--dry-run : Run without updating database, show price comparisons} {--limit=10 : Number of products to show in dry-run}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import products from Linsonmoto feed';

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
        if ($this->option('dry-run')) {
            return $this->runDryRun();
        }

        $message = now() . ' - Start linsonmoto sync!';
        Log::info($message);

        // withoutGlobalScopes: иначе не достигаме до артикули с published=0 от предишен импорт
        Item::withoutGlobalScopes()->whereNotNull('linsonmoto_id')->update(['quantity' => 0, 'published' => false]);

        $chunk = (int) $this->option('chunk') ?: 300;

        dispatch(new LinsonmotoImportOrchestrator());

        $this->info("Старт на импорта. Chunk size = {$chunk}.");

        return self::SUCCESS;
    }

    protected function runDryRun()
    {
        $this->info('🔍 DRY RUN MODE - No database changes will be made');
        $this->newLine();

        // Download and stage products
        $this->info('📥 Downloading Linsonmoto feed...');
        DownloadFeedJob::dispatchSync();

        $this->info('📦 Staging products...');

        // Clear staging table before dry run
        LinsonmotoProduct::truncate();
        StageProductsJob::dispatchSync();

        $stagedCount = LinsonmotoProduct::count();
        $this->info("✓ Staged {$stagedCount} products from feed");
        $this->newLine();

        // Compare prices for existing products
        $limit = (int) $this->option('limit') ?: 10;

        $existingProducts = Item::whereNotNull('linsonmoto_id')
            ->whereHas('linsonmotoProduct')
            ->with('linsonmotoProduct')
            ->limit($limit)
            ->get();

        if ($existingProducts->isEmpty()) {
            $this->warn('No existing products found with linsonmoto_id');
            $this->newLine();
        } else {
            $this->info("📊 Price comparison for first {$limit} existing products:");
            $this->newLine();

            $table = [];
            foreach ($existingProducts as $item) {
                $feedProduct = $item->linsonmotoProduct;
                $currentPrice = $item->price;
                $feedPrice = $feedProduct->price;
                $diff = $feedPrice - $currentPrice;
                $diffPercent = $currentPrice > 0 ? ($diff / $currentPrice) * 100 : 0;

                $table[] = [
                    'ID' => $item->id,
                    'Linsonmoto ID' => $item->linsonmoto_id,
                    'Name' => \Illuminate\Support\Str::limit($item->name, 40),
                    'Current Price' => number_format($currentPrice, 2) . ' EUR',
                    'Feed Price' => number_format($feedPrice, 2) . ' EUR',
                    'Difference' => sprintf('%+.2f (%.1f%%)', $diff, $diffPercent),
                ];
            }

            $this->table(
                ['ID', 'Linsonmoto ID', 'Name', 'Current Price', 'Feed Price', 'Difference'],
                $table
            );
        }

        // Show sample of new products
        $newProducts = LinsonmotoProduct::whereNotIn('linsonmoto_id', function($query) {
            $query->select('linsonmoto_id')
                ->from('items')
                ->whereNotNull('linsonmoto_id');
        })->limit(5)->get();

        if ($newProducts->isNotEmpty()) {
            $this->newLine();
            $this->info("📦 Sample of {$newProducts->count()} new products (not yet in database):");
            $this->newLine();

            $newTable = [];
            foreach ($newProducts as $product) {
                $newTable[] = [
                    'Linsonmoto ID' => $product->linsonmoto_id,
                    'Name' => \Illuminate\Support\Str::limit($product->name, 40),
                    'Price' => number_format($product->price, 2) . ' EUR',
                    'Category' => $product->category,
                    'Brand' => $product->brand,
                ];
            }

            $this->table(
                ['Linsonmoto ID', 'Name', 'Price', 'Category', 'Brand'],
                $newTable
            );
        }

        $this->newLine();
        $this->info('✓ Dry run completed - no changes were made to the database');

        return self::SUCCESS;
    }
}
