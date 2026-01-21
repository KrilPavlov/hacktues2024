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
        DownloadFeedJob::dispatchSync();

        StageProductsJob::dispatchSync();

        $jobs = [];
        LinsonmotoProduct::where('in_stock', true)->orderBy('id')->chunkById($this->chunkSize, function ($rows) use (&$jobs) {
            $ids = $rows->pluck('id')->all();
            $jobs[] = new ProcessProductChunkJob($ids);
        });

        // withoutGlobalScopes: след началния reset всички linsonmoto артикули са published=false
        Item::withoutGlobalScopes()->whereNotNull('linsonmoto_id')->where('quantity', '=', 0)->chunkById($this->chunkSize, function ($rows) use (&$jobs) {
            $ids = $rows->pluck('id')->all();
            $jobs[] = new CheckExistingItemInLinsonmotoJob($ids);
        });

        Bus::batch($jobs)
            ->catch(function (Batch $batch, Throwable $e) {
                Log::error('Linsonmoto batch failed', ['error' => $e->getMessage()]);
            })
            ->name('linsonmoto-import')
            ->onQueue('linsonmoto')   // <- задава опашката за всички джобове в batch-а
            ->dispatch();
    }
}
