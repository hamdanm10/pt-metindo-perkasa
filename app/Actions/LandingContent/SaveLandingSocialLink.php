<?php

declare(strict_types=1);

namespace App\Actions\LandingContent;

use App\Models\LandingSocialLink;

/**
 * Saves a social media account. A new one goes last in the admin's order and starts active.
 */
class SaveLandingSocialLink
{
    public function execute(?LandingSocialLink $link, string $platform, string $url): LandingSocialLink
    {
        if ($link === null) {
            $last = LandingSocialLink::query()->max('position');
            $link = new LandingSocialLink(['position' => is_numeric($last) ? (int) $last + 1 : 0, 'is_active' => true]);
        }

        $link->fill(['platform' => $platform, 'url' => $url])->save();

        return $link;
    }
}
