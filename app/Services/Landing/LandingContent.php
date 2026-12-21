<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Services\Articles\LandingArticles;

/**
 * @phpstan-import-type Category from LandingProcesses
 * @phpstan-import-type Process from LandingProcesses
 * @phpstan-import-type Product from LandingProcesses
 *
 * The landing content: the process catalog from the dashboard, the group locations, and the menu.
 */
class LandingContent
{
    public function __construct(
        private readonly LandingArticles $articles,
        private readonly LandingServices $services,
        private readonly LandingProcesses $catalog,
    ) {}

    /**
     * The catalog the admin set in the dashboard.
     *
     * @return list<Category>
     */
    private function source(): array
    {
        return $this->catalog->all(app()->getLocale());
    }

    /**
     * @return list<array{slug: string, name: string, description: string, image: string|null, processes: list<array{slug: string, name: string}>}>
     */
    public function categories(): array
    {
        return array_map(fn (array $category): array => [
            'slug' => $category['slug'],
            'name' => $category['name'],
            'description' => $category['description'] ?? '',
            'image' => $category['image'],
            'processes' => array_map(fn (array $process): array => ['slug' => $process['slug'], 'name' => $process['name']], $category['processes']),
        ], $this->source());
    }

    /**
     * @return array{slug: string, name: string, description: string, image: string|null, processes: list<array{slug: string, name: string}>}|null
     */
    public function category(string $slug): ?array
    {
        foreach ($this->categories() as $category) {
            if ($category['slug'] === $slug) {
                return $category;
            }
        }

        return null;
    }

    /**
     * The processes of a category with their slug and short description.
     *
     * @param  array{slug: string, name: string, description: string, image: string|null, processes: list<array{slug: string, name: string}>}  $category
     * @return list<array{slug: string, name: string, description: string}>
     */
    public function processes(array $category): array
    {
        foreach ($this->source() as $item) {
            if ($item['slug'] === $category['slug']) {
                return array_map(fn (array $process): array => [
                    'slug' => $process['slug'],
                    'name' => $process['name'],
                    'description' => $process['description'] ?? __('pages.process.flow', ['name' => $process['name']]),
                ], $item['processes']);
            }
        }

        return [];
    }

    /**
     * One process with its category, steps, products, and the other processes of that category.
     *
     * @return array{slug: string, name: string, description: string, video: array{type: 'embed'|'file', src: string}|null, category: array{slug: string, name: string}, steps: list<array{name: string, animation: string|null, description: string, products: list<array{slug: string, name: string, description: string|null, image: string|null, documents: array<string, array{type: 'file'|'link'|'request', url: string}|null>, video: array{type: 'embed'|'file', src: string}|null, price: string|null, links: list<array{label: string, url: string}>}>}>, products: int, others: list<array{slug: string, name: string, description: string}>}|null
     */
    public function process(string $slug): ?array
    {
        foreach ($this->source() as $category) {
            foreach ($category['processes'] as $process) {
                if ($process['slug'] !== $slug) {
                    continue;
                }

                $steps = array_map(fn (array $step): array => [
                    'name' => $step['name'],
                    'animation' => $step['animation'],
                    'description' => $step['description'] ?? '',
                    'products' => $step['products'],
                ], $process['steps']);

                return [
                    'slug' => $process['slug'],
                    'name' => $process['name'],
                    'description' => $process['description'] ?? __('pages.process.flow', ['name' => $process['name']]),
                    'video' => $process['video'],
                    'category' => ['slug' => $category['slug'], 'name' => $category['name']],
                    'steps' => $steps,
                    'products' => array_sum(array_map(fn (array $step): int => count($step['products']), $steps)),
                    'others' => array_values(array_map(
                        fn (array $other): array => [
                            'slug' => $other['slug'],
                            'name' => $other['name'],
                            'description' => $other['description'] ?? __('pages.process.flow', ['name' => $other['name']]),
                        ],
                        array_filter($category['processes'], fn (array $other): bool => $other['slug'] !== $slug),
                    )),
                ];
            }
        }

        return null;
    }

    /**
     * The figures the About page shows, all counted from what the site itself holds.
     *
     * @return array{categories: int, processes: int, languages: int}
     */
    public function figures(): array
    {
        $categories = $this->categories();

        return [
            'categories' => count($categories),
            'processes' => array_sum(array_map(fn (array $category): int => count($category['processes']), $categories)),
            'languages' => count(config('locales.landing')),
        ];
    }

    /**
     * The group's offices, as the admin set them (or the configured ones until then).
     *
     * @return list<array{key: string, city: string, name: string, description: string|null, lat: float, lng: float, timezone: string}>
     */
    public function locations(): array
    {
        return app(LandingOffices::class)->all();
    }

    /**
     * Menu entries for pages that exist right now.
     *
     * @return list<array{route: string, label: string, active: string}>
     */
    public function menu(): array
    {
        $items = [
            ['route' => 'landing.home', 'label' => 'landing.nav.home', 'active' => 'landing.home'],
            ['route' => 'landing.about', 'label' => 'landing.nav.about', 'active' => 'landing.about'],
            ['route' => 'landing.processes.index', 'label' => 'landing.nav.processes', 'active' => 'landing.processes.*'],
        ];

        if ($this->services->all(app()->getLocale()) !== []) {
            $items[] = ['route' => 'landing.services.index', 'label' => 'landing.nav.services', 'active' => 'landing.services.*'];
        }

        if ($this->articles->hasAny(app()->getLocale())) {
            $items[] = ['route' => 'landing.articles.index', 'label' => 'landing.nav.articles', 'active' => 'landing.articles.*'];
        }

        $items[] = ['route' => 'landing.contact', 'label' => 'landing.nav.contact', 'active' => 'landing.contact*'];

        return $items;
    }
}
