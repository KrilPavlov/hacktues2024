<?php

namespace App\Console\Commands;

use App\Models\Blog;
use App\Models\Item;
use Illuminate\Console\Command;

class GenerateBlogImagesSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'generate:sitemap-blog-images';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generates sitemap_blog_images.xml';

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

        $articles = Blog::published()->get();

        foreach ($articles as $article) {
            $xml .= '<url>' . PHP_EOL . '<loc>' . route('blog.show', $article->url) . '</loc>' . PHP_EOL;

            foreach ($article->media as $media) {
                $xml .= '<image:image>' . PHP_EOL . '<image:loc>' . asset('Images/Blog/Big/'.$media->image) . '</image:loc>' . PHP_EOL . '</image:image>' . PHP_EOL;
            }

            $xml .= '<lastmod>' . $this->lastmod . '</lastmod>'.PHP_EOL;
            $xml .= '<changefreq>' . $this->changefreq . '</changefreq>'.PHP_EOL;
            $xml .= '<priority>' . 0.8 . '</priority>'.PHP_EOL;

            $xml .= '</url>' . PHP_EOL;
        }

        $xml .= '</urlset>' . PHP_EOL;

        file_put_contents(public_path('sitemap_blog_images.xml'), $xml);

        $this->info('Sitemap blog images generated successfully');
    }
}
