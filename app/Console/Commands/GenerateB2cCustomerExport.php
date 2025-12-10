<?php

namespace App\Console\Commands;

use App\Jobs\B2cCustomerExportOrchestrator;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class GenerateB2cCustomerExport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'export:b2c-customers {--chunk-size=500 : Размер на chunk за обработка}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Генерира експорт на B2C клиенти за Google и Facebook';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        try {
            $chunkSize = (int) $this->option('chunk-size');
            
            if ($chunkSize < 1) {
                $this->error('Chunk size трябва да е поне 1');
                return Command::FAILURE;
            }

            $this->info('Стартиране на експорт на B2C клиенти...');
            
            B2cCustomerExportOrchestrator::dispatch($chunkSize);
            
            $this->info('Експортът е стартиран успешно. Файлът ще бъде генериран в storage/app/exports/');
            
            return Command::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('Грешка при стартиране на експорта: ' . $e->getMessage());
            Log::error('Грешка в GenerateB2cCustomerExport команда', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return Command::FAILURE;
        }
    }
}

