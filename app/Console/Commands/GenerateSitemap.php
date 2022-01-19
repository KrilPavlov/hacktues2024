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
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml.= '<urlset xmlns="https://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="https://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="https://www.sitemaps.org/schemas/sitemap/0.9 https://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">'.PHP_EOL;
        $xml .= '<url><loc>' . route('home') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('about_us') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('partners') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('blog') . '</loc></url>'.PHP_EOL;

        $articles = Blog::published()->get();

        foreach ($articles as $article) {
            $xml .= '<url><loc>' . route('blog.show', $article->url) . '</loc></url>' . PHP_EOL;
        }

        $xml .= '<url><loc>' . route('contacts') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('products') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('products.new') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('categories.show', 'promotsii') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('manufacturers.index') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('compatibility') . '</loc></url>'.PHP_EOL;

        $brands = Brand::where('class', 1)->get();

        foreach ($brands as $brand) {
            foreach ($brand->models as $model) {
                $xml .= '<url><loc>' . route('compatibility.model', ['brand' => $brand->url, 'brand_model' => $model->url]) . '</loc></url>' . PHP_EOL;
            }
        }

        $xml .= '<url><loc>' . route('info') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('payments') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('delivery') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('return') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('guarantee') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('faq') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('replacement') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('terms') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('cookies') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('privacy_policy') . '</loc></url>'.PHP_EOL;
        $xml .= '<url><loc>' . route('sitemap') . '</loc></url>'.PHP_EOL;

        $categories = Category::published()->whereIn('visibility', [0,1])->get();

        foreach ($categories as $category) {
            $xml .= '<url><loc>' . TypesHelper::getTypeUrl($category->typeRelation->url, $category->url) . '</loc></url>'.PHP_EOL;
        }

        $xml .= '</urlset>' . PHP_EOL;

        file_put_contents(public_path('sitemap.xml'), $xml);

        $this->info('Sitemap generated successfully');
    }
}
