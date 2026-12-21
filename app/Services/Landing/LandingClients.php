<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Models\LandingClient;
use Illuminate\Support\Facades\Cache;

/**
 * The slides of the clients section: clients first, then partners, PER_SLIDE logos to a slide, so a group with more logos spans
 * several slides under the same label. Only the active logos the admin set are shown, in the admin's order; a group with none is
 * left out. Cached and cleared whenever a logo changes (see `LandingClient`).
 *
 * @phpstan-type Item array{src: string|null, name: string}
 * @phpstan-type Slide array{key: string, label: string, items: list<Item>}
 */
class LandingClients
{
    public const PER_SLIDE = 9;

    private const KEY = 'landing.clients';

    public function __construct(private readonly LandingLogoStore $logoStore) {}

    /**
     * @return list<Slide>
     */
    public function slides(): array
    {
        $slides = [];

        foreach (['clients' => $this->logos(LandingClient::CLIENT), 'partners' => $this->logos(LandingClient::PARTNER)] as $key => $items) {
            foreach (array_chunk($items, self::PER_SLIDE) as $chunk) {
                $slides[] = ['key' => $key, 'label' => __("home.clients.{$key}"), 'items' => $chunk];
            }
        }

        return $slides;
    }

    public function flush(): void
    {
        Cache::forget(self::KEY);
    }

    /**
     * The active logos of a kind.
     *
     * @return list<Item>
     */
    private function logos(string $kind): array
    {
        return array_values(array_map(
            fn (array $row): array => ['src' => $this->logoStore->url($row['logo_path']), 'name' => $row['name']],
            array_filter($this->rows(), fn (array $row): bool => $row['kind'] === $kind && $row['is_active']),
        ));
    }

    /**
     * Every logo as stored, active or not.
     *
     * @return list<array{kind: string, name: string, logo_path: string, is_active: bool}>
     */
    private function rows(): array
    {
        /** @var list<array{kind: string, name: string, logo_path: string, is_active: bool}> $rows */
        $rows = Cache::rememberForever(self::KEY, fn (): array => LandingClient::query()
            ->orderBy('position')
            ->orderBy('id')
            ->get()
            ->map(fn (LandingClient $client): array => ['kind' => $client->kind, 'name' => $client->name, 'logo_path' => $client->logo_path, 'is_active' => $client->is_active])
            ->all());

        return $rows;
    }
}
