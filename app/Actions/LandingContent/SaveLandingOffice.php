<?php

declare(strict_types=1);

namespace App\Actions\LandingContent;

use App\Models\LandingOffice;

/**
 * Saves an office. A new one goes last in the admin's order and starts active.
 */
class SaveLandingOffice
{
    /**
     * @param  array<string, string>  $descriptions  The line under the name per language; blank ones are dropped.
     */
    public function execute(?LandingOffice $office, string $city, string $name, array $descriptions, float $latitude, float $longitude, string $timezone): LandingOffice
    {
        if ($office === null) {
            $last = LandingOffice::query()->max('position');
            $office = new LandingOffice(['position' => is_numeric($last) ? (int) $last + 1 : 0, 'is_active' => true]);
        }

        $office->fill([
            'city' => $city,
            'name' => $name,
            'descriptions' => array_filter($descriptions, fn (string $text): bool => $text !== '') ?: null,
            'latitude' => $latitude,
            'longitude' => $longitude,
            'timezone' => $timezone,
        ])->save();

        return $office;
    }
}
