<?php

namespace App\Console\Commands;

use App\Models\Item;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class GenerateItemsImagesSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:sitemap-items-images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generates sitemap_items_images.xml';

    /**
     * @var string
     */
    private $changefreq;
    /**
     * @var string
     */
    private $lastmod;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();

        $this->changefreq = 'daily';
        $this->lastmod = now()->format('Y-m-d');
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL . '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="https://www.google.com/schemas/sitemap-image/1.1">' . PHP_EOL;

        $items = Item::all();

        foreach ($items as $item) {
            $xml .= '<url>' . PHP_EOL . '<loc>' . route('items.show', $item->url) . '</loc>' . PHP_EOL;

            foreach ($item->media as $media) {
                $xml .= '<image:image>' . PHP_EOL . '<image:loc>' . $media->getBig() . '</image:loc>' . PHP_EOL . '</image:image>' . PHP_EOL;
            }

            $xml .= '<lastmod>' . $this->lastmod . '</lastmod>'.PHP_EOL;
            $xml .= '<changefreq>' . $this->changefreq . '</changefreq>'.PHP_EOL;
            $xml .= '<priority>' . 0.5 . '</priority>'.PHP_EOL;

            $xml .= '</url>' . PHP_EOL;
        }

        $xml .= '</urlset>' . PHP_EOL;

        file_put_contents(public_path('sitemap_items_images.xml'), $xml);

        $this->info('Sitemap items images generated successfully');
    }
}
