<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Models\LandingOffice;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * The offices of the group on the landing. Once the admin has added an office, only the active ones are shown, in the admin's
 * order; turn them all off to hide the list. Until then the list in `config/landing.php` is shown. Cached and cleared whenever an
 * office changes (see `LandingOffice`).
 *
 * @phpstan-type Office array{key: string, city: string, name: string, description: string|null, lat: float, lng: float, timezone: string}
 */
class LandingOffices
{
    private const KEY = 'landing.offices';

    /**
     * @return list<Office>
     */
    public function all(): array
    {
        $rows = $this->rows();

        if ($rows === []) {
            return $this->defaults();
        }

        $locale = app()->getLocale();
        $fallback = config()->string('locales.default');
        $offices = [];

        foreach ($rows as $row) {
            if (! $row['is_active']) {
                continue;
            }

            $offices[] = [
                'key' => Str::slug($row['city']).'-'.$row['id'],
                'city' => $row['city'],
                'name' => $row['name'],
                'description' => ($row['descriptions'][$locale] ?? '') ?: ($row['descriptions'][$fallback] ?? '') ?: null,
                'lat' => $row['latitude'],
                'lng' => $row['longitude'],
                'timezone' => $row['timezone'],
            ];
        }

        return $offices;
    }

    public function flush(): void
    {
        Cache::forget(self::KEY);
    }

    /**
     * Every office as stored, active or not, cached for every language at once.
     *
     * @return list<array{id: int, city: string, name: string, descriptions: array<string, string>, latitude: float, longitude: float, timezone: string, is_active: bool}>
     */
    private function rows(): array
    {
        /** @var list<array{id: int, city: string, name: string, descriptions: array<string, string>, latitude: float, longitude: float, timezone: string, is_active: bool}> $rows */
        $rows = Cache::rememberForever(self::KEY, fn (): array => LandingOffice::query()
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->map(fn (LandingOffice $office): array => [
                'id' => $office->id,
                'city' => $office->city,
                'name' => $office->name,
                'descriptions' => $office->descriptions ?? [],
                'latitude' => $office->latitude,
                'longitude' => $office->longitude,
                'timezone' => $office->timezone,
                'is_active' => $office->is_active,
            ])
            ->all());

        return $rows;
    }

    /**
     * @return list<Office>
     */
    private function defaults(): array
    {
        return array_map(fn (array $office): array => [
            'key' => $office['key'],
            'city' => ucfirst($office['key']),
            'name' => $office['name'],
            'description' => __("pages.about.subsidiaries.items.{$office['key']}"),
            'lat' => $office['lat'],
            'lng' => $office['lng'],
            'timezone' => $office['timezone'],
        ], array_values(config()->array('landing.subsidiaries')));
    }
}
