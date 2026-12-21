<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Models\LandingClient;
use Illuminate\Support\Facades\Cache;

/**
 * The slides of the clients section: clients first, then partners, PER_SLIDE logos to a slide, so a group with more logos spans
 * several slides under the same label. Once the admin has added a logo of a kind, only its active logos are shown, in the
 * admin's order. Until then the logos in public/images/landing/clients and partners are shown, and partners fall back to the
 * names in config. A group with nothing to show is left out. Cached and cleared whenever a logo changes (see `LandingClient`).
 *
 * @phpstan-type Item array{src: string|null, name: string}
 * @phpstan-type Slide array{key: string, label: string, items: list<Item>}
 */
class LandingClients
{
    public const PER_SLIDE = 9;

    private const KEY = 'landing.clients';

    /** @var list<string> */
    private const EXTENSIONS = ['svg', 'webp', 'png', 'jpg', 'jpeg'];

    public function __construct(private readonly LandingLogoStore $logoStore) {}

    /**
     * @return list<Slide>
     */
    public function slides(): array
    {
        $partners = $this->logos(LandingClient::PARTNER, 'partners');

        if ($partners === [] && ! $this->hasRows(LandingClient::PARTNER)) {
            $partners = array_values(array_map(
                fn (string $name): array => ['src' => null, 'name' => $name],
                array_slice(config()->array('landing.partners'), 0, self::PER_SLIDE),
            ));
        }

        $slides = [];

        foreach (['clients' => $this->logos(LandingClient::CLIENT, 'clients'), 'partners' => $partners] as $key => $items) {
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
     * The admin's logos of a kind when there are any, else the files of its folder.
     *
     * @return list<Item>
     */
    private function logos(string $kind, string $folder): array
    {
        $rows = array_values(array_filter($this->rows(), fn (array $row): bool => $row['kind'] === $kind));

        if ($rows !== []) {
            return array_values(array_map(
                fn (array $row): array => ['src' => $this->logoStore->url($row['logo_path']), 'name' => $row['name']],
                array_filter($rows, fn (array $row): bool => $row['is_active']),
            ));
        }

        return $this->folderLogos($folder);
    }

    private function hasRows(string $kind): bool
    {
        return array_filter($this->rows(), fn (array $row): bool => $row['kind'] === $kind) !== [];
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

    /**
     * @return list<Item>
     */
    private function folderLogos(string $folder): array
    {
        $directory = config()->string('landing.logo_directory').'/'.$folder;
        $files = is_dir($directory) ? (glob($directory.'/*') ?: []) : [];
        sort($files);

        $items = [];

        foreach ($files as $file) {
            if (! is_file($file) || ! in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), self::EXTENSIONS, true)) {
                continue;
            }

            $items[] = [
                'src' => asset("images/landing/{$folder}/".basename($file)),
                'name' => ucwords(str_replace(['-', '_'], ' ', pathinfo($file, PATHINFO_FILENAME))),
            ];
        }

        return $items;
    }
}
