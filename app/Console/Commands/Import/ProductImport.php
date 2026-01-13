<?php

namespace App\Console\Commands\Import;

use App\Services\ProductImportService;
use App\Traits\HttpRetryTrait;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class ProductImport extends Command
{
    use HttpRetryTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:products';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Imports products from carmedia.bg';
    /**
     * @var ProductImportService
     */
    private $productImportService;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(ProductImportService $productImportService)
    {
        parent::__construct();
        $this->productImportService = $productImportService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $response = $this->makeHttpRequestWithRetry(function() {
            return Http::get('https://carmedia.bg/product_feed.php?token=afaa7c229c4dd06cb858eb73296099f6&format=json');
        }, 'Carmedia', 'product_feed');

        $this->productImportService->import($response->json());
        
        return 0;
    }
}
