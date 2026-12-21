<?php

declare(strict_types=1);

namespace Tests\Unit\Services\Landing;

use App\Models\ArticleTranslation;
use App\Models\LandingOffice;
use App\Services\Articles\LandingArticles;
use App\Services\Landing\LandingContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesCatalog;
use Tests\TestCase;

class LandingContentTest extends TestCase
{
    use CreatesCatalog;
    use RefreshDatabase;

    private function content(): LandingContent
    {
        return app(LandingContent::class);
    }

    public function test_it_finds_a_category_by_slug(): void
    {
        $this->createCatalog();

        $this->assertSame('Zinc Plating Chemicals', $this->content()->category('zinc-plating')['name'] ?? null);
        $this->assertNull($this->content()->category('unknown'));
    }

    public function test_there_are_no_locations_until_the_admin_adds_one(): void
    {
        $this->assertSame([], $this->content()->locations());

        LandingOffice::query()->create(['city' => 'Medan', 'name' => 'PT Metindo Surface Medan', 'latitude' => 3.5952, 'longitude' => 98.6722, 'timezone' => 'Asia/Jakarta', 'position' => 0, 'is_active' => true]);

        $this->assertSame(['Medan'], array_column($this->content()->locations(), 'city'));
    }

    public function test_menu_lists_articles_only_for_a_language_with_a_published_article(): void
    {
        $this->assertNotContains('landing.articles.index', array_column($this->content()->menu(), 'route'));

        ArticleTranslation::factory()->published('en')->create();
        app(LandingArticles::class)->flush();

        app()->setLocale('en');
        $this->assertContains('landing.articles.index', array_column($this->content()->menu(), 'route'));

        app()->setLocale('id');
        $this->assertNotContains('landing.articles.index', array_column($this->content()->menu(), 'route'));
    }
}
