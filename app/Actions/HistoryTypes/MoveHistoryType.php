<?php

declare(strict_types=1);

namespace App\Actions\HistoryTypes;

use App\Models\HistoryType;
use Illuminate\Support\Facades\DB;

/**
 * Moves a type one place up or down. The positions are renumbered first, so gaps and duplicates never get in the way.
 */
class MoveHistoryType
{
    public function execute(HistoryType $type, bool $up): void
    {
        DB::transaction(function () use ($type, $up): void {
            $ids = array_map('intval', HistoryType::query()
                ->orderBy('position')
                ->orderBy('id')
                ->lockForUpdate()
                ->pluck('id')
                ->all());

            $index = array_search($type->id, $ids, true);

            if (is_int($index)) {
                $target = $index + ($up ? -1 : 1);

                if (isset($ids[$target])) {
                    [$ids[$index], $ids[$target]] = [$ids[$target], $ids[$index]];
                }
            }

            foreach ($ids as $position => $id) {
                HistoryType::query()->whereKey($id)->update(['position' => $position + 1]);
            }
        });
    }
}
