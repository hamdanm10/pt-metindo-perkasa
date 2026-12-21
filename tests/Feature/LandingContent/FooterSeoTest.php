<?php

declare(strict_types=1);

namespace Tests\Feature\LandingContent;

use App\Livewire\LandingContent\Editor;
use App\Models\LandingText;
use App\Models\Service;
use App\Models\User;
use App\Services\Landing\LandingSeo;
use App\Services\Landing\LandingTexts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class FooterSeoTest extends TestCase
{
    use RefreshDatabase;

    private function set(string $key, string $locale, string $value): void
    {
        LandingText::query()->create(['key' => $key, 'locale' => $locale, 'value' => $value]);
    }

    public function test_only_admins_open_the_footer_and_search_engines_pages(): void
    {
        foreach (['footer', 'seo'] as $page) {
            $this->actingAs(User::factory()->admin()->create())->get("/app/landing-content/{$page}")->assertOk()->assertSeeText(__("landing_content.pages.{$page}.title"));
            $this->actingAs(User::factory()->staff()->create())->get("/app/landing-content/{$page}")->assertForbidden();
            $this->actingAs(User::factory()->customer()->create())->get("/app/landing-content/{$page}")->assertForbidden();
        }
    }

    public function test_every_default_fits_its_limit_and_every_description_exists_in_all_languages(): void
    {
        foreach (['footer', 'seo'] as $page) {
            foreach (config()->array("landing_content.pages.{$page}.fields") as $key => $field) {
                foreach (config()->array('locales.landing') as $locale) {
                    $text = app(LandingTexts::class)->defaultFor($key, $locale);

                    if (str_ends_with($key, '.title') && str_starts_with($key, 'seo.')) {
                        $this->assertSame('', $text, "{$key} has no default title");

                        continue;
                    }

                    $this->assertNotSame('', $text, "{$key} has no text in {$locale}");
                    $this->assertLessThanOrEqual($field['max'], mb_strlen($text), "{$key} is longer than its limit in {$locale}");
                }
            }
        }
    }

    public function test_admin_saves_the_footer_and_seo_texts(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'seo'])
            ->set('form.values.seo-about-title.id', 'Tentang Metindo')
            ->set('form.values.seo-home-description.en', 'Metal finishing in Indonesia')
            ->call('save')->assertHasNoErrors();

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'seo'])
            ->set('form.values.seo-about-title.en', str_repeat('a', 71))
            ->set('form.values.seo-about-description.en', str_repeat('a', 161))
            ->call('save')->assertHasErrors(['form.values.seo-about-title.en', 'form.values.seo-about-description.en']);

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'footer'])
            ->set('form.values.landing-footer-tagline.en', 'Plating · Finishing')
            ->call('save')->assertHasNoErrors();

        $this->assertSame(3, LandingText::query()->count());
    }

    public function test_the_footer_shows_the_admin_texts_and_the_default_of_each_language(): void
    {
        $this->set('landing.footer.description', 'id', 'Deskripsi footer admin');
        $this->set('landing.footer.tagline', 'id', 'Slogan admin');

        $this->get('/id')->assertOk()->assertSee('Deskripsi footer admin')->assertSee('Slogan admin');
        $this->get('/en')->assertOk()->assertDontSee('Deskripsi footer admin')->assertSee(__('landing.footer.description', [], 'en'));
    }

    public function test_every_page_has_a_description_by_default_and_the_admin_one_wins(): void
    {
        Service::factory()->create()->translations()->create(['locale' => 'en', 'title' => 'Service']);

        foreach (['/en', '/en/about', '/en/processes', '/en/services', '/en/contact'] as $path) {
            $html = (string) $this->get($path)->assertOk()->getContent();

            $this->assertMatchesRegularExpression('/<meta name="description" content="[^"]+">/', $html, $path);
            $this->assertStringContainsString('<meta property="og:description"', $html, $path);
        }

        $this->get('/id/about')->assertSee('<meta name="description" content="'.e(__('seo.about.description', [], 'id')).'">', false);

        $this->set('seo.about.description', 'id', 'Deskripsi admin untuk About');
        $this->set('seo.about.title', 'id', 'Judul SEO admin');

        $this->get('/id/about')->assertOk()
            ->assertSee('<meta name="description" content="Deskripsi admin untuk About">', false)
            ->assertSee('<title>Judul SEO admin</title>', false);
        $this->get('/en/about')->assertOk()->assertDontSee('Judul SEO admin')->assertSee('<title>About Us | PT Metindo Perkasa</title>', false);
    }

    public function test_the_texts_are_escaped_and_pages_without_seo_keep_their_title_and_have_no_description(): void
    {
        $this->set('seo.home.title', 'en', 'A "quoted" <b>title</b>');
        $this->set('seo.home.description', 'en', 'Say "hi" & <i>bye</i>');

        $html = (string) $this->get('/en')->assertOk()->getContent();

        $this->assertStringContainsString('<title>A &quot;quoted&quot; &lt;b&gt;title&lt;/b&gt;</title>', $html);
        $this->assertStringContainsString('content="Say &quot;hi&quot; &amp; &lt;i&gt;bye&lt;/i&gt;"', $html);
        $this->assertStringNotContainsString('<b>title</b>', $html);

        $this->assertSame(['title' => null, 'description' => null], app(LandingSeo::class)->forRoute('landing.articles.show'));
        $this->assertSame(['title' => null, 'description' => null], app(LandingSeo::class)->forRoute(null));
    }

    public function test_the_page_query_count_does_not_grow_with_the_texts(): void
    {
        $this->get('/id/about')->assertOk();

        $this->set('seo.about.title', 'id', 'Satu');
        DB::enableQueryLog();
        $this->get('/id/about')->assertOk();
        $few = count(DB::getQueryLog());

        foreach (['seo.about.description', 'seo.home.title', 'seo.contact.title', 'landing.footer.tagline'] as $key) {
            $this->set($key, 'id', "Teks {$key}");
        }

        DB::flushQueryLog();
        $this->get('/id/about')->assertOk();

        $this->assertSame($few, count(DB::getQueryLog()));
    }
}
