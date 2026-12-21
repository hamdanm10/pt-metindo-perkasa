<?php

declare(strict_types=1);

namespace App\Actions\LandingContent;

use App\Models\LandingMarketplace;

/**
 * Saves an online store. A new one goes last in the admin's order and starts active.
 */
class SaveLandingMarketplace
{
    public function execute(?LandingMarketplace $store, string $name, string $url, string $color): LandingMarketplace
    {
        if ($store === null) {
            $last = LandingMarketplace::query()->max('position');
            $store = new LandingMarketplace(['position' => is_numeric($last) ? (int) $last + 1 : 0, 'is_active' => true]);
        }

        $store->fill(['name' => $name, 'url' => $url, 'color' => strtolower($color)])->save();

        return $store;
    }
}
