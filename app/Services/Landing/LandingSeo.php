<?php

declare(strict_types=1);

namespace App\Services\Landing;

/**
 * The title and the description of a landing page in search results, as the admin wrote them for the language of the page
 * (`seo.<page>.title` and `seo.<page>.description`, see `LandingTexts`). The description falls back to the intro of the page
 * in `lang/<locale>/seo.php`. The title has no default: a page without one keeps the title its view sets.
 */
class LandingSeo
{
    /** The pages that have their own title and description, by route name. */
    public const PAGES = [
        'landing.home' => 'home',
        'landing.about' => 'about',
        'landing.processes.index' => 'processes',
        'landing.services.index' => 'services',
        'landing.articles.index' => 'articles',
        'landing.contact' => 'contact',
    ];

    public function __construct(private readonly LandingTexts $texts) {}

    /**
     * @return array{title: string|null, description: string|null}
     */
    public function forRoute(?string $routeName): array
    {
        $page = $routeName === null ? null : (self::PAGES[$routeName] ?? null);

        if ($page === null) {
            return ['title' => null, 'description' => null];
        }

        return ['title' => $this->texts->get("seo.{$page}.title"), 'description' => $this->texts->get("seo.{$page}.description")];
    }
}
