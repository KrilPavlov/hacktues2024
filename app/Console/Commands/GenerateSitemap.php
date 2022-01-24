<?php

namespace App\Console\Commands;

use App\Models\Blog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Console\Command;
use TypesHelper;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:sitemap';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generates sitemap.xml';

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
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml.= '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="https://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="https://www.sitemaps.org/schemas/sitemap/0.9 https://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">'.PHP_EOL;
        $xml .= $this->generateSitemapRow(route('home'));
        $xml .= $this->generateSitemapRow(route('about_us'));
        $xml .= $this->generateSitemapRow(route('partners'));
        $xml .= $this->generateSitemapRow(route('blog'));

        $articles = Blog::published()->get();

        foreach ($articles as $article) {
            $xml .= $this->generateSitemapRow(route('blog.show', $article->url));
        }

        $xml .= $this->generateSitemapRow(route('contacts'));
        $xml .= $this->generateSitemapRow(route('products'));
        $xml .= $this->generateSitemapRow(route('products.new'));
        $xml .= $this->generateSitemapRow(route('categories.show', 'promotsii'));
        $xml .= $this->generateSitemapRow(route('manufacturers.index'));
        $xml .= $this->generateSitemapRow(route('compatibility'));

        $brands = Brand::where('class', 1)->get();

        foreach ($brands as $brand) {
            foreach ($brand->models as $model) {
                $xml .= $this->generateSitemapRow(route('compatibility.model', ['brand' => $brand->url, 'brand_model' => $model->url]));
            }
        }

        $xml .= $this->generateSitemapRow(route('info'));
        $xml .= $this->generateSitemapRow(route('payments'));
        $xml .= $this->generateSitemapRow(route('delivery'));
        $xml .= $this->generateSitemapRow(route('return'));
        $xml .= $this->generateSitemapRow(route('guarantee'));
        $xml .= $this->generateSitemapRow(route('faq'));
        $xml .= $this->generateSitemapRow(route('replacement'));
        $xml .= $this->generateSitemapRow(route('terms'));
        $xml .= $this->generateSitemapRow(route('cookies'));
        $xml .= $this->generateSitemapRow(route('privacy_policy'));
        $xml .= $this->generateSitemapRow(route('sitemap'));

        $categories = Category::published()->whereIn('visibility', [0,1])->get();

        foreach ($categories as $category) {
            $xml .= $this->generateSitemapRow(TypesHelper::getTypeUrl($category->typeRelation->url, $category->url));
        }

        /*$items = Item::all();

        foreach ($items as $item) {
            $xml .= $this->generateSitemapRow(route('items.show', $item->url), 0.5);
        }*/

        $xml .= '</urlset>' . PHP_EOL;

        file_put_contents(public_path('sitemap.xml'), $xml);

        $this->info('Sitemap generated successfully');
    }

    private function generateSitemapRow($url, $priority = 0.8)
    {
        $xml = '<url>'.PHP_EOL;
        $xml .= '<loc>' . $url . '</loc>'.PHP_EOL;
        $xml .= '<lastmod>' . $this->lastmod . '</lastmod>'.PHP_EOL;
        $xml .= '<changefreq>' . $this->changefreq . '</changefreq>'.PHP_EOL;
        $xml .= '<priority>' . $priority . '</priority>'.PHP_EOL;
        $xml .= '</url>'.PHP_EOL;

        return $xml;
    }
}
