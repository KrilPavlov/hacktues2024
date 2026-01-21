<?php

namespace App\Console\Commands;

use App\Models\Item;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanupDuplicateLinsonmotoProducts extends Command
{
    protected $signature = 'linsonmoto:cleanup-duplicates {--dry-run : Показва какво ще се направи без да записва промени}';

    protected $description = 'Изтрива дублирани продукти с еднакъв linsonmoto_id (непубликуваните) и заменя в поръчките изтритите продукти с останалия published продукт';

    public function handle(): int
    {
        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->warn('Режим DRY-RUN – няма да се правят промени в базата.');
            $this->newLine();
        }

        $duplicateLinsonmotoIds = Item::withoutGlobalScopes()
            ->whereNotNull('linsonmoto_id')
            ->select('linsonmoto_id')
            ->groupBy('linsonmoto_id')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('linsonmoto_id');

        if ($duplicateLinsonmotoIds->isEmpty()) {
            $this->info('Няма продукти с дублирани linsonmoto_id.');
            return self::SUCCESS;
        }

        $this->info('Намерени ' . $duplicateLinsonmotoIds->count() . ' linsonmoto_id с по повече от един продукт.');
        $this->newLine();

        $totalDeleted = 0;
        $totalOrdersItemsUpdated = 0;
        $totalOrdersFastUpdated = 0;

        foreach ($duplicateLinsonmotoIds as $linsonmotoId) {
            $items = Item::withoutGlobalScopes()
                ->where('linsonmoto_id', $linsonmotoId)
                ->orderByRaw('published DESC')
                ->orderBy('id')
                ->get();

            // Оставащ продукт: ако има published – този с най-малко id; иначе първият (най-малък id)
            $keeper = $items->where('published', 1)->first() ?? $items->first();

            // За изтриване: само непубликуваните, различни от keeper
            $toDelete = $items->filter(fn ($i) => (int) $i->id !== (int) $keeper->id && (int) $i->published !== 1);

            if ($toDelete->isEmpty()) {
                continue;
            }

            $toDeleteIds = $toDelete->pluck('id')->toArray();
            $keeperId = $keeper->id;

            $ordersItemsCount = DB::table('orders_items')->whereIn('item', $toDeleteIds)->count();
            $ordersFastCount = DB::table('orders_fast')->whereIn('item', $toDeleteIds)->count();

            $this->line("linsonmoto_id={$linsonmotoId}: ще се запази item id={$keeperId} (published=" . ($keeper->published ? '1' : '0') . ')');
            foreach ($toDelete as $item) {
                $this->line("  - ще се изтрие item id={$item->id}, name=" . \Illuminate\Support\Str::limit($item->name, 50));
            }
            if ($ordersItemsCount > 0 || $ordersFastCount > 0) {
                $this->line("  - поръчки: orders_items={$ordersItemsCount}, orders_fast={$ordersFastCount} → item ще стане {$keeperId}");
            }
            $this->newLine();

            if (!$dryRun) {
                DB::transaction(function () use ($toDeleteIds, $keeperId, &$totalOrdersItemsUpdated, &$totalOrdersFastUpdated) {
                    $totalOrdersItemsUpdated += DB::table('orders_items')
                        ->whereIn('item', $toDeleteIds)
                        ->update(['item' => $keeperId]);

                    $totalOrdersFastUpdated += DB::table('orders_fast')
                        ->whereIn('item', $toDeleteIds)
                        ->update(['item' => $keeperId]);

                    Item::withoutGlobalScopes()->whereIn('id', $toDeleteIds)->delete();
                });

                $totalDeleted += count($toDeleteIds);
            }
        }

        if ($dryRun) {
            $this->info('DRY-RUN приключи. Стартирай командата без --dry-run, за да приложиш промените.');
            return self::SUCCESS;
        }

        $this->info("Готово: изтрити {$totalDeleted} продукта, обновени orders_items: {$totalOrdersItemsUpdated}, orders_fast: {$totalOrdersFastUpdated}.");

        return self::SUCCESS;
    }
}
