<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Models\LandingSocialLink;
use Illuminate\Support\Facades\Cache;

/**
 * The social media accounts the Contact page lists: the active ones the admin set, in the admin's order. None, no section. Cached and
 * cleared whenever an account changes (see `LandingSocialLink`).
 *
 * @phpstan-type SocialLink array{platform: string, name: string, url: string, handle: string}
 */
class LandingSocialLinks
{
    private const KEY = 'landing.social_links';

    /**
     * @return list<SocialLink>
     */
    public function all(): array
    {
        $links = [];

        foreach ($this->rows() as $row) {
            if (! $row['is_active'] || ! str_starts_with($row['url'], 'https://') || ! isset(LandingSocialLink::PLATFORMS[$row['platform']])) {
                continue;
            }

            $path = trim((string) parse_url($row['url'], PHP_URL_PATH), '/');

            $links[] = [
                'platform' => $row['platform'],
                'name' => LandingSocialLink::PLATFORMS[$row['platform']],
                'url' => $row['url'],
                'handle' => $path === '' ? (preg_replace('/^www\./', '', (string) parse_url($row['url'], PHP_URL_HOST)) ?? '') : $path,
            ];
        }

        return $links;
    }

    public function flush(): void
    {
        Cache::forget(self::KEY);
    }

    /**
     * Every account as stored, active or not.
     *
     * @return list<array{platform: string, url: string, is_active: bool}>
     */
    private function rows(): array
    {
        /** @var list<array{platform: string, url: string, is_active: bool}> $rows */
        $rows = Cache::rememberForever(self::KEY, fn (): array => LandingSocialLink::query()
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->map(fn (LandingSocialLink $link): array => ['platform' => $link->platform, 'url' => $link->url, 'is_active' => $link->is_active])
            ->all());

        return $rows;
    }
}
