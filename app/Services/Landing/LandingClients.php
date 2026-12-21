<?php

declare(strict_types=1);

namespace App\Services\Landing;

/**
 * The slides of the clients section: clients first, then partners. Logos come from
 * public/images/landing/clients and public/images/landing/partners, PER_SLIDE to a slide, so a
 * group with more logos spans several slides under the same label. Partners fall back to the
 * names in config. A group with nothing to show is left out.
 *
 * @phpstan-type Item array{src: string|null, name: string}
 * @phpstan-type Slide array{key: string, label: string, items: list<Item>}
 */
class LandingClients
{
    public const PER_SLIDE = 9;

    /** @var list<string> */
    private const EXTENSIONS = ['svg', 'webp', 'png', 'jpg', 'jpeg'];

    /**
     * @return list<Slide>
     */
    public function slides(): array
    {
        $partners = $this->logos('partners');

        if ($partners === []) {
            $partners = array_values(array_map(
                fn (string $name): array => ['src' => null, 'name' => $name],
                array_slice(config()->array('landing.partners'), 0, self::PER_SLIDE),
            ));
        }

        $slides = [];

        foreach (['clients' => $this->logos('clients'), 'partners' => $partners] as $key => $items) {
            foreach (array_chunk($items, self::PER_SLIDE) as $chunk) {
                $slides[] = ['key' => $key, 'label' => __("home.clients.{$key}"), 'items' => $chunk];
            }
        }

        return $slides;
    }

    /**
     * @return list<Item>
     */
    private function logos(string $folder): array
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
