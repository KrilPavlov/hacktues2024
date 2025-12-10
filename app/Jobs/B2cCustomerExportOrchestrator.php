<?php

namespace App\Jobs;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Bus\Batch;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class B2cCustomerExportOrchestrator implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 3600;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(public int $chunkSize = 500)
    {
        $this->queue = 'exports';
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle(): void
    {
        try {
            // Генерираме уникално име на файл с дата
            $exportFileName = 'b2c_customers_export_' . date('Y-m-d_His') . '.csv';
            
            // Изтриваме стари експорти (по-стари от 7 дни)
            $this->cleanOldExports();

            // Създаваме директорията ако не съществува
            if (!Storage::exists('exports')) {
                Storage::makeDirectory('exports');
            }

            // Създаваме файл с заглавен ред
            $filePath = 'exports/' . $exportFileName;
            $headers = ['Email', 'Phone', 'Name', 'Addresses', 'Orders Count'];
            $handle = fopen(Storage::path($filePath), 'w');
            if ($handle === false) {
                throw new \RuntimeException('Не може да се създаде файл за запис: ' . $filePath);
            }
            fputcsv($handle, $headers);
            fclose($handle);

            $jobs = [];

            // Взимаме само B2C клиенти (не B2B, не админи)
            User::where(function ($query) {
                $query->where('wholesale', 0)
                    ->orWhereNull('wholesale');
            })
            ->where('admin', 0)
            ->orderBy('id')
            ->chunkById($this->chunkSize, function ($customers) use (&$jobs, $exportFileName) {
                try {
                    $ids = $customers->pluck('id')->all();
                    $jobs[] = new ProcessB2cCustomerChunkJob($ids, $exportFileName);
                } catch (Throwable $e) {
                    Log::error('Грешка при създаване на chunk job', [
                        'chunk_size' => count($customers),
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            });

            if (empty($jobs)) {
                Log::info('Няма B2C клиенти за експорт');
                return;
            }

            // Стартираме batch обработка
            Bus::batch($jobs)
                ->catch(function (Batch $batch, Throwable $e) use ($exportFileName) {
                    Log::error('B2C Customer Export batch failed', [
                        'export_file' => $exportFileName,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                })
                ->finally(function (Batch $batch) use ($exportFileName) {
                    try {
                        Log::info('B2C Customer Export completed', [
                            'export_file' => $exportFileName,
                            'total_jobs' => $batch->totalJobs,
                            'failed_jobs' => $batch->failedJobs,
                            'processed_jobs' => $batch->processedJobs()
                        ]);
                    } catch (Throwable $e) {
                        Log::error('Грешка в finally callback', [
                            'error' => $e->getMessage()
                        ]);
                    }
                })
                ->name('b2c-customer-export')
                ->onQueue('exports')
                ->dispatch();
        } catch (Throwable $e) {
            Log::error('Грешка в B2cCustomerExportOrchestrator', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Изтрива стари експорти (по-стари от 7 дни)
     */
    private function cleanOldExports(): void
    {
        try {
            $files = Storage::files('exports');
            $sevenDaysAgo = now()->subDays(7)->timestamp;

            foreach ($files as $file) {
                try {
                    if (strpos($file, 'b2c_customers_export_') === false) {
                        continue;
                    }

                    $lastModified = Storage::lastModified($file);
                    if ($lastModified < $sevenDaysAgo) {
                        Storage::delete($file);
                        Log::info('Изтрит стар експорт файл', ['file' => $file]);
                    }
                } catch (Throwable $e) {
                    Log::warning('Грешка при изтриване на стар експорт файл', [
                        'file' => $file,
                        'error' => $e->getMessage()
                    ]);
                }
            }
        } catch (Throwable $e) {
            Log::error('Грешка при почистване на стари експорти', [
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Handle a job failure.
     *
     * @param  \Throwable  $exception
     * @return void
     */
    public function failed(Throwable $exception): void
    {
        Log::error('B2cCustomerExportOrchestrator failed', [
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}

