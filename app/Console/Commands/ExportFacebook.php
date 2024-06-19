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
        $items = Item::where('quantity', '>', 0)->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<rss xmlns:g="http://base.google.com/ns/1.0" version="2.0">' . PHP_EOL;
        $xml .= '<channel>' . PHP_EOL;

        $xml .= '<title>MaxAuto24 - Магазин за Автоаксесоари и Консумативи</title>' . PHP_EOL;
        $xml .= '<link>'.route('home').'</link>' . PHP_EOL;
        $xml .= '<description>Голям избор на автоаксесоари и консумативи за интериора и екстериора на много добри цени и за различни марки автомобили: БМВ, Мерцедес, Опел, Пежо, Рено и др.</description>' . PHP_EOL;

        $labelCount = 0;
        foreach ($items as $item) {
            $xml .= '<item>'.PHP_EOL;
            $xml .= '<g:id>{{ $item->id }}</g:id>'.PHP_EOL;
            $xml .= '<g:title>'.decode_string($item->name) .'</g:title>'.PHP_EOL;
            if($item->text) {
                $xml .= '<g:description>'. decode_string($item->text) .'</g:description>'.PHP_EOL;
            }
            else {
                $xml .= '<g:description>'. decode_string($item->description) .'</g:description>'.PHP_EOL;
            }
            $xml .= '<g:link>'.route('items.show', $item->url).'</g:link>'.PHP_EOL;
            $xml .= '<g:image_link>'.$item->getImagePath('Big') .'</g:image_link>'.PHP_EOL;
            if($item->brand) {
                $xml .= '<g:brand>'. decode_string($item->brand->name) .'</g:brand>'.PHP_EOL;
            }
            else {
                $xml .= '<g:brand>MaxAuto24</g:brand>'.PHP_EOL;
            }
            $xml .= '<g:condition>new</g:condition>'.PHP_EOL;
            $xml .= '<g:availability>'. $item->getAvailabilityForFacebookExport() .'</g:availability>'.PHP_EOL;
            $xml .= '<g:price>'. $item->price .' BGN</g:price>'.PHP_EOL;
            if($item->hasPromo()) {
                $xml .= '<g:sale_price>'. $item->getFinalPrice() .' BGN</g:sale_price>'.PHP_EOL;
                $xml .= '<g:custom_label_'. $labelCount .'>Намален</g:custom_label_'. $labelCount .'>'.PHP_EOL;
                $labelCount++;
            }
            if($item->isNew()) {
                $xml .= '<g:custom_label_'. $labelCount .'>Ново</g:custom_label_'. $labelCount .'>'.PHP_EOL;
                $labelCount++;
            }

            if($item->getLabel()) {
                $xml .= '<g:custom_label_'. $labelCount .'>'. $item->getLabel() .'</g:custom_label_'. $labelCount .'>'.PHP_EOL;
                $labelCount++;
            }
            $xml .= '<g:product_type>'. $item->getCategoryForExport() .'</g:product_type>'.PHP_EOL;
            $xml .= '</item>'.PHP_EOL;
        }

        $xml .= '</channel>'.PHP_EOL;
        $xml .= '</rss>';

        file_put_contents(public_path('facebook.xml'), $xml);
    }
}
