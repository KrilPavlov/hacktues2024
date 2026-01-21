<?php

namespace App\Jobs;

use App\Models\Item;
use Illuminate\Bus\Batchable;
use App\Models\ItemType;
use App\Models\LinsonmotoProduct;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class CheckExistingItemInLinsonmotoJob implements ShouldQueue
{
    use Batchable, Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public array $ids;

    public int $tries = 5;
    public int $timeout = 1200;
    public $backoff = [60, 120, 300];


    public function __construct(array $ids)
    {
        $this->ids = $ids;
        $this->queue = 'linsonmoto';
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // withoutGlobalScopes: артикулите с quantity=0 са с published=false след началния reset
        $products = Item::withoutGlobalScopes()->whereIn('id', $this->ids)->get();
        foreach ($products as $product) {

            $item = LinsonmotoProduct::where('linsonmoto_id', $product->linsonmoto_id)->where('in_stock', true)->first();
            if ($item) {
                $product->quantity   = 10;
                $product->synced_at  = now();
                $product->price      = $item->price;
                $product->published  = true;
                $product->save();
            }

            if ($item && $item->options) {
                $this->setVariations($product, (string) $item->options);
            }
        }
    }

    private function setVariations($item, $options)
    {
        ItemType::where('item', $item->id)->update(['quantity' => 0]);
        if ($options) {
            $decoded = @unserialize($options);
            if (!is_array($decoded)) {
                Log::warning('Невалидни опции за продукт', [
                    'item_id' => $item->id,
                    'options' => $options,
                ]);
                $item->save();
                return;
            }
            foreach ($decoded as $option) {
                if (strtolower($option['stock']) === 'in stock') {
                    $exist_option = ItemType::where('name', $option['name'])
                        ->where('item', $item->id)
                        ->where('class', 2)->first();
                    if (!$exist_option) {
                        $exist_option = new ItemType;
                        $exist_option->item = $item->id;
                        $exist_option->class = 2;
                        $exist_option->price = 0;
                        $exist_option->quantity = 10;
                        $exist_option->name = $option['name'];
                        $exist_option->value = 'Конфигурация';
                        $exist_option->type_id = 0;
                        $exist_option->save();
                    }
                    $exist_option->quantity = 10;
                    $exist_option->class = 2;
                    $exist_option->save();
                }
            }
        }
        $item->quantity = ItemType::where('item', $item->id)->sum('quantity');
        $item->save();
    }
}
