<?php

namespace App\Console\Commands;

use App\Models\Item;
use Illuminate\Console\Command;

class ExportFacebook extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'export:facebook';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generates facebook export xml';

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
        $filePath = public_path('facebook.xml');
        $fileHandle = fopen($filePath, 'w');

        if ($fileHandle === false) {
            $this->error('Failed to open file for writing.');
            return 1;
        }

        // Write XML header
        fwrite($fileHandle, '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL);
        fwrite($fileHandle, '<rss xmlns:g="http://base.google.com/ns/1.0" version="2.0">' . PHP_EOL);
        fwrite($fileHandle, '<channel>' . PHP_EOL);

        fwrite($fileHandle, '<title>MaxAuto24 - Магазин за Автоаксесоари и Консумативи</title>' . PHP_EOL);
        fwrite($fileHandle, '<link>'.route('home').'</link>' . PHP_EOL);
        fwrite($fileHandle, '<description>Голям избор на автоаксесоари и консумативи за интериора и екстериора на много добри цени и за различни марки автомобили: БМВ, Мерцедес, Опел, Пежо, Рено и др.</description>' . PHP_EOL);

        $labelCount = 0;
        $processedCount = 0;

        // Process items in chunks to avoid memory exhaustion
        Item::where('quantity', '>', 0)
            ->with('brand') // Eager load brand to avoid N+1 queries
            ->chunk(100, function ($items) use ($fileHandle, &$labelCount, &$processedCount) {
                foreach ($items as $item) {
                    $itemXml = '<item>'.PHP_EOL;
                    $itemXml .= '<g:id>'.$item->id.'</g:id>'.PHP_EOL;
                    $itemXml .= '<g:title>'.htmlspecialchars(decode_string($item->name), ENT_XML1, 'UTF-8') .'</g:title>'.PHP_EOL;
                    
                    if($item->text) {
                        $itemXml .= '<g:description>'. htmlspecialchars(decode_string($item->text), ENT_XML1, 'UTF-8') .'</g:description>'.PHP_EOL;
                    }
                    else {
                        $itemXml .= '<g:description>'. htmlspecialchars(decode_string($item->description), ENT_XML1, 'UTF-8') .'</g:description>'.PHP_EOL;
                    }
                    
                    $itemXml .= '<g:link>'.htmlspecialchars(route('items.show', $item->url), ENT_XML1, 'UTF-8').'</g:link>'.PHP_EOL;
                    $itemXml .= '<g:image_link>'.htmlspecialchars($item->getImagePath('Big'), ENT_XML1, 'UTF-8') .'</g:image_link>'.PHP_EOL;
                    
                    if($item->brand) {
                        $itemXml .= '<g:brand>'. htmlspecialchars(decode_string($item->brand->name), ENT_XML1, 'UTF-8') .'</g:brand>'.PHP_EOL;
                    }
                    else {
                        $itemXml .= '<g:brand>MaxAuto24</g:brand>'.PHP_EOL;
                    }
                    
                    $itemXml .= '<g:condition>new</g:condition>'.PHP_EOL;
                    $itemXml .= '<g:availability>'. htmlspecialchars($item->getAvailabilityForFacebookExport(), ENT_XML1, 'UTF-8') .'</g:availability>'.PHP_EOL;
                    $itemXml .= '<g:price>'. number_format($item->price, 2) .' EUR</g:price>'.PHP_EOL;

                    if($item->hasPromo()) {
                        $itemXml .= '<g:sale_price>'. number_format($item->getFinalPrice(), 2) .' EUR</g:sale_price>'.PHP_EOL;
                        $itemXml .= '<g:custom_label_'. $labelCount .'>Намален</g:custom_label_'. $labelCount .'>'.PHP_EOL;
                        $labelCount++;
                    }
                    
                    if($item->isNew()) {
                        $itemXml .= '<g:custom_label_'. $labelCount .'>Ново</g:custom_label_'. $labelCount .'>'.PHP_EOL;
                        $labelCount++;
                    }

                    if($item->getLabel()) {
                        $itemXml .= '<g:custom_label_'. $labelCount .'>'. htmlspecialchars($item->getLabel(), ENT_XML1, 'UTF-8') .'</g:custom_label_'. $labelCount .'>'.PHP_EOL;
                        $labelCount++;
                    }
                    
                    $itemXml .= '<g:product_type>'. htmlspecialchars($item->getCategoryForExport(), ENT_XML1, 'UTF-8') .'</g:product_type>'.PHP_EOL;
                    $itemXml .= '</item>'.PHP_EOL;

                    fwrite($fileHandle, $itemXml);
                    $processedCount++;
                }
            });

        // Write XML footer
        fwrite($fileHandle, '</channel>'.PHP_EOL);
        fwrite($fileHandle, '</rss>');
        fclose($fileHandle);

        $this->info("Successfully exported {$processedCount} items to facebook.xml");
        return 0;
    }
}
