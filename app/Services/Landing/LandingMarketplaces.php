<?php

declare(strict_types=1);

namespace App\Services\Landing;

/**
 * The online stores the hero "E-commerce" button lists in its dialog. For now they are fixed in `config/landing.php`
 * (`marketplaces`); later the admin will manage them, and only this class changes.
 */
class LandingMarketplaces
{
    /**
     * @return list<array{key: string, name: string, url: string, host: string, color: string}>
     */
    public function all(): array
    {
        $stores = [];

        foreach ((array) config('landing.marketplaces', []) as $store) {
            if (! is_array($store) || ! is_string($store['url'] ?? null) || ! str_starts_with($store['url'], 'https://')) {
                continue;
            }

            $stores[] = [
                'key' => (string) $store['key'],
                'name' => (string) $store['name'],
                'url' => $store['url'],
                'host' => preg_replace('/^www\./', '', (string) parse_url($store['url'], PHP_URL_HOST)) ?? '',
                'color' => (string) $store['color'],
            ];
        }

        return $stores;
    }
}
