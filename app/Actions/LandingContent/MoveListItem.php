<?php

declare(strict_types=1);

namespace App\Actions\LandingContent;

use App\Models\LandingMarketplace;
use App\Models\LandingOffice;
use Illuminate\Support\Facades\DB;

/**
 * Moves an item of an ordered landing list (offices, stores) one place up or down. The positions are renumbered first, so gaps
 * and duplicates never get in the way.
 */
class MoveListItem
{
    public function execute(LandingOffice|LandingMarketplace $item, bool $up): void
    {
        DB::transaction(function () use ($item, $up): void {
            $ids = array_map('intval', $item::query()
                ->orderBy('position')
                ->orderBy('id')
                ->lockForUpdate()
                ->pluck('id')
                ->all());

            $index = array_search($item->id, $ids, true);

            if (is_int($index)) {
                $target = $index + ($up ? -1 : 1);

                if (isset($ids[$target])) {
                    [$ids[$index], $ids[$target]] = [$ids[$target], $ids[$index]];
                }
            }

            foreach ($ids as $position => $id) {
                $item::query()->whereKey($id)->update(['position' => $position]);
            }
        });

        $item->refresh();
    }
}
