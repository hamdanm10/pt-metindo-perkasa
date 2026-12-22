<?php

declare(strict_types=1);

namespace App\Actions\LandingContent;

use App\Models\LandingBubble;
use App\Models\LandingClient;
use App\Models\LandingMarketplace;
use App\Models\LandingOffice;
use App\Models\LandingSocialLink;
use App\Models\LandingTestimonial;
use Illuminate\Support\Facades\DB;

/**
 * Moves an item of an ordered landing list (offices, stores, logos, testimonials, speech bubbles, social media) one place up or down. The positions are
 * renumbered first, so gaps and duplicates never get in the way. Logos and testimonials are ordered within their kind.
 */
class MoveListItem
{
    public function execute(LandingOffice|LandingMarketplace|LandingClient|LandingTestimonial|LandingBubble|LandingSocialLink $item, bool $up): void
    {
        $kind = $item instanceof LandingClient || $item instanceof LandingTestimonial ? $item->kind : null;

        DB::transaction(function () use ($item, $up, $kind): void {
            $ids = array_map('intval', $item::query()
                ->when($kind !== null, fn ($query) => $query->where('kind', $kind))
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
