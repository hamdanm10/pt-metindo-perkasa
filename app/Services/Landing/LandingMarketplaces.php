<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Models\LandingMarketplace;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * The online stores the hero "E-commerce" button lists in its dialog. Once the admin has added a store, only the active ones are
 * shown, in the admin's order; turn them all off to hide the button. Until then the stores in `config/landing.php`
 * (`marketplaces`) are shown. Cached and cleared whenever a store changes (see `LandingMarketplace`).
 */
class LandingMarketplaces
{
    private const KEY = 'landing.marketplaces';

    /**
     * @return list<array{key: string, name: string, url: string, host: string, color: string}>
     */
    public function all(): array
    {
        $rows = $this->rows();
        $stores = [];

        foreach ($rows === [] ? $this->defaults() : array_filter($rows, fn (array $row): bool => $row['is_active']) as $store) {
            if (! str_starts_with($store['url'], 'https://')) {
                continue;
            }

            $stores[] = [
                'key' => $store['key'],
                'name' => $store['name'],
                'url' => $store['url'],
                'host' => preg_replace('/^www\./', '', (string) parse_url($store['url'], PHP_URL_HOST)) ?? '',
                'color' => $store['color'],
            ];
        }

        return $stores;
    }

    public function flush(): void
    {
        Cache::forget(self::KEY);
    }

    /**
     * Every store as stored, active or not.
     *
     * @return list<array{key: string, name: string, url: string, color: string, is_active: bool}>
     */
    private function rows(): array
    {
        /** @var list<array{key: string, name: string, url: string, color: string, is_active: bool}> $rows */
        $rows = Cache::rememberForever(self::KEY, fn (): array => LandingMarketplace::query()
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->map(fn (LandingMarketplace $store): array => [
                'key' => (Str::slug($store->name) ?: 'store').'-'.$store->id,
                'name' => $store->name,
                'url' => $store->url,
                'color' => $store->color,
                'is_active' => $store->is_active,
            ])
            ->all());

        return $rows;
    }

    /**
     * @return list<array{key: string, name: string, url: string, color: string, is_active: bool}>
     */
    private function defaults(): array
    {
        $stores = [];

        foreach ((array) config('landing.marketplaces', []) as $store) {
            if (is_array($store) && is_string($store['url'] ?? null)) {
                $stores[] = ['key' => (string) $store['key'], 'name' => (string) $store['name'], 'url' => $store['url'], 'color' => (string) $store['color'], 'is_active' => true];
            }
        }

        return $stores;
    }
}
