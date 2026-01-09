<?php

namespace App\Jobs;

use App\Models\Item;
use Illuminate\Bus\Queueable;
use Illuminate\Bus\Batch;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Models\LinsonmotoProduct;

class LinsonmotoImportOrchestrator implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 3600;
    public int $chunkSize = 300;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->queue = 'linsonmoto';
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Log::info('[LinsonmotoImportOrchestrator] Job started', [
            'chunk_size' => $this->chunkSize,
            'queue' => $this->queue,
        ]);

        Log::info('[LinsonmotoImportOrchestrator] Dispatching DownloadFeedJob');
        DownloadFeedJob::dispatchSync();
        Log::info('[LinsonmotoImportOrchestrator] DownloadFeedJob completed');

        Log::info('[LinsonmotoImportOrchestrator] Dispatching StageProductsJob');
        StageProductsJob::dispatchSync();
        Log::info('[LinsonmotoImportOrchestrator] StageProductsJob completed');

        $jobs = [];
        $productChunkCount = 0;
        $itemChunkCount = 0;

        Log::info('[LinsonmotoImportOrchestrator] Processing in-stock products', ['chunk_size' => $this->chunkSize]);
        LinsonmotoProduct::where('in_stock', true)->orderBy('id')->chunkById($this->chunkSize, function ($rows) use (&$jobs, &$productChunkCount) {
            $ids = $rows->pluck('id')->all();
            $jobs[] = new ProcessProductChunkJob($ids);
            $productChunkCount++;
            Log::info('[LinsonmotoImportOrchestrator] Created ProcessProductChunkJob', [
                'chunk_number' => $productChunkCount,
                'product_ids_count' => count($ids),
                'product_ids' => $ids,
            ]);
        });
        Log::info('[LinsonmotoImportOrchestrator] Finished processing in-stock products', [
            'total_chunks' => $productChunkCount,
            'total_jobs_created' => count($jobs),
        ]);

        Log::info('[LinsonmotoImportOrchestrator] Processing existing items with zero quantity', ['chunk_size' => $this->chunkSize]);
        Item::whereNotNull('linsonmoto_id')->where('quantity', '=', 0)->chunkById($this->chunkSize, function ($rows) use (&$jobs, &$itemChunkCount) {
            $ids = $rows->pluck('id')->all();
            $jobs[] = new CheckExistingItemInLinsonmotoJob($ids);
            $itemChunkCount++;
            Log::info('[LinsonmotoImportOrchestrator] Created CheckExistingItemInLinsonmotoJob', [
                'chunk_number' => $itemChunkCount,
                'item_ids_count' => count($ids),
                'item_ids' => $ids,
            ]);
        });
        Log::info('[LinsonmotoImportOrchestrator] Finished processing existing items', [
            'total_chunks' => $itemChunkCount,
            'total_jobs_created' => count($jobs),
        ]);

        Log::info('[LinsonmotoImportOrchestrator] Dispatching batch', [
            'total_jobs' => count($jobs),
            'batch_name' => 'linsonmoto-import',
            'queue' => 'linsonmoto',
        ]);

        Bus::batch($jobs)
            ->catch(function (Batch $batch, Throwable $e) {
                Log::error('[LinsonmotoImportOrchestrator] Batch failed', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'batch_id' => $batch->id,
                ]);
            })
            ->name('linsonmoto-import')
            ->onQueue('linsonmoto')   // <- задава опашката за всички джобове в batch-а
            ->dispatch();

        Log::info('[LinsonmotoImportOrchestrator] Batch dispatched successfully', [
            'total_jobs' => count($jobs),
        ]);
    }
}
