<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Spatie\Sitemap\SitemapGenerator;

class GenerateFiltersSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:filters:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generates sitemap for smart filters';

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
        $filters = [
            'stelki',
            'podlakatnitsi',
            'topki-za-skorosten-lost',
            'avtoalarmi',
            'moduli-za-tsentralno',
            'broni',
            'predni-chistachki',
            'zadni-chistachki-s-ramo',
            'akumulatori-za-koli',
            'vetrobrani',
            'tasove-za-dzhanti'
        ];

        $path = storage_path('sitemaps/filters.xml');
        SitemapGenerator::create('https://max0184.weband.bg')->shouldCrawl(function($url) use ($filters) {
//            return Str::contains($url->getPath(), $filters);
            return true;
        })->writeToFile($path);

        return 1;
    }
}
