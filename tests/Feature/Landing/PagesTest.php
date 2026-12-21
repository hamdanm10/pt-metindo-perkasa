<?php

declare(strict_types=1);

namespace Tests\Feature\Landing;

use App\Models\ArticleTranslation;
use App\Models\WhatsappAgent;
use App\Services\Landing\LandingContact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesCatalog;
use Tests\Concerns\CreatesServices;
use Tests\Concerns\SeedsLandingContent;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use CreatesCatalog;
    use CreatesServices;
    use RefreshDatabase;
    use SeedsLandingContent;

    /** @var list<array{slug: string, name: string, processes: list<string>}> */
    private array $categories = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $this->landing('contact.email', 'hello@example.test');
        foreach (config('locales.landing') as $code) {
            $this->landing('contact.address', 'Test address', $code);
            $this->landing('contact.hours', 'Mon-Fri', $code);
        }
        WhatsappAgent::factory()->create(['name' => 'Sales', 'number' => '6281200000000']);

        $this->createServices();
        $this->categories = $this->createCatalog();
    }

    public function test_every_inner_page_renders_in_every_locale(): void
    {
        $paths = ['about', 'processes', 'processes/zinc-plating', 'services', 'contact'];

        foreach (config('locales.landing') as $code) {
            $locale = config("locales.locales.{$code}");

            foreach ($paths as $path) {
                $this->get("/{$code}/{$path}")
                    ->assertOk()
                    ->assertSee('<html lang="'.$locale['html_lang'].'" dir="'.$locale['dir'].'">', false);
            }
        }
    }

    public function test_inner_pages_mark_headings_and_steps_for_animation(): void
    {
        $this->get('/en/about')->assertSee('data-anim="hero-title"', false)->assertSee('data-anim="heading"', false);
        $this->get('/en/services')
            ->assertSee('data-svc-steps', false)
            ->assertSee('data-svc-art', false);
    }

    public function test_header_is_sticky_and_has_a_sentinel_to_detect_scrolling(): void
    {
        $this->get('/en/about')
            ->assertSee('<header data-header class="sticky top-0 z-50', false)
            ->assertSee('data-header-sentinel', false)
            ->assertSee('header-chip--logo', false)
            ->assertSee('header-chip--nav', false)
            ->assertSee('aria-current="page"', false);
    }

    public function test_header_menu_has_no_home_item_and_the_chosen_language_shows_a_short_code(): void
    {
        $html = (string) $this->get('/en/about')->getContent();
        $start = (int) strpos($html, '<header data-header');
        $header = substr($html, $start, (int) strpos($html, '</header>', $start) - $start);

        $this->assertStringNotContainsString('aria-current="page">Home', $header);
        $this->assertStringNotContainsString('>'.__('landing.nav.home', [], 'en').'<', str_replace(['<span class="uline">', '</span>'], ['>', '<'], $header));
        $this->assertMatchesRegularExpression('/>\s*EN\s*</', $header);
        $this->assertMatchesRegularExpression('/>\s*Bahasa Indonesia\s*</', $header);
        $this->assertMatchesRegularExpression('/>\s*English\s*</', $header);
    }

    public function test_desktop_header_menu_lists_contact_beside_the_lets_talk_button(): void
    {
        $html = (string) $this->get('/en/about')->getContent();
        $start = (int) strpos($html, '<header data-header');
        $header = substr($html, $start, (int) strpos($html, '</header>', $start) - $start);
        $nav = substr($header, (int) strpos($header, 'header-links'));

        $this->assertStringContainsString(route('landing.contact', ['locale' => 'en']), substr($nav, 0, (int) strpos($nav, '</nav>')));
    }

    public function test_footer_has_the_logo_with_the_name_back_to_top_button_menu_and_no_marquee(): void
    {
        $html = (string) $this->get('/en/about')->getContent();
        $start = (int) strpos($html, '<footer');
        $footer = substr($html, $start, (int) strpos($html, '</footer>', $start) - $start);

        $this->assertStringContainsString('footer-brand__first', $footer);
        $this->assertStringContainsString('Metindo', $footer);
        $this->assertStringNotContainsString('footer-wordmark', $footer);
        $this->assertStringContainsString('data-to-top', $footer);
        $this->assertStringContainsString('aria-label="'.__('landing.footer.top', [], 'en').'"', $footer);
        $this->assertStringContainsString(__('landing.footer.description', [], 'en'), $footer);
        $this->assertStringContainsString(__('landing.footer.menu', [], 'en'), $footer);
        $this->assertStringContainsString('href="'.route('landing.home', ['locale' => 'en']).'"', $footer);
        $this->assertStringNotContainsString('marquee', strtolower($footer));
    }

    public function test_footer_texts_exist_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $response = $this->get("/{$code}/about")->assertOk();

            foreach (['menu', 'top', 'contact', 'description'] as $key) {
                $text = __("landing.footer.{$key}", [], $code);

                $this->assertNotSame("landing.footer.{$key}", $text);
                $response->assertSee($text, false);
            }
        }
    }

    public function test_mobile_menu_is_a_full_screen_panel_opened_by_a_hamburger(): void
    {
        $html = (string) $this->get('/en/about')->getContent();

        $this->assertStringContainsString('data-menu-toggle', $html);
        $this->assertStringContainsString('aria-controls="mobile-menu"', $html);
        $this->assertStringContainsString('aria-expanded="false"', $html);
        $this->assertStringContainsString('id="mobile-menu" data-menu hidden', $html);

        $start = (int) strpos($html, 'id="mobile-menu"');
        $menu = substr($html, $start, (int) strpos($html, '</aside>', $start) - $start);

        foreach (['landing.about', 'landing.processes.index', 'landing.services.index', 'landing.contact'] as $route) {
            $this->assertStringContainsString('href="'.route($route, ['locale' => 'en']).'"', $menu);
        }

        $this->assertStringNotContainsString('href="'.route('landing.home', ['locale' => 'en']).'"', $menu);
        $this->assertStringContainsString('aria-current="page"', $menu);
        $this->assertMatchesRegularExpression('/>\s*Bahasa Indonesia\s*</', $menu);
        $this->assertStringNotContainsString('<details class="pointer-events-auto relative lg:hidden"', $html);
    }

    public function test_the_language_dropdown_is_a_dark_panel_listing_codes_and_full_names(): void
    {
        $html = (string) $this->get('/en/about')->getContent();

        $this->assertStringContainsString('lang-panel', $html);
        $this->assertStringContainsString('lang-list', $html);
        $this->assertStringNotContainsString('shadow-xl ring-1 ring-ink/10', substr($html, (int) strpos($html, '<header data-header'), 6000));

        foreach (config('locales.landing') as $code) {
            $locale = config("locales.locales.{$code}");

            $this->assertStringContainsString('hreflang="'.$locale['html_lang'].'"', $html);
            $this->assertMatchesRegularExpression('/>\s*'.preg_quote($locale['name'], '/').'\s*</', $html);
        }

        $this->assertStringContainsString('aria-current="true"', $html);
    }

    public function test_page_titles_use_the_active_language(): void
    {
        $this->get('/id/about')->assertSee('<title>'.__('landing.nav.about', [], 'id').' | PT Metindo Perkasa</title>', false);
        $this->get('/ja/services')->assertSee(__('pages.services.title', [], 'ja'));
    }

    public function test_page_title_escapes_special_characters_only_once(): void
    {
        ArticleTranslation::factory()->published('en')->create(['title' => 'Plating & Coating', 'meta_title' => null, 'slug' => 'plating-coating']);

        $this->get('/en/articles/plating-coating')->assertSee('<title>Plating &amp; Coating | PT Metindo Perkasa</title>', false);
    }

    public function test_every_category_page_lists_its_processes(): void
    {
        foreach ($this->categories as $category) {
            $response = $this->get('/en/processes/'.$category['slug'])->assertOk()->assertSee($category['name']);

            foreach ($category['processes'] as $process) {
                $response->assertSee($process);
            }
        }
    }

    public function test_category_page_shows_its_position_and_process_count(): void
    {
        $categories = $this->categories;
        $category = $categories[1];

        $this->get('/en/processes/'.$category['slug'])->assertOk()
            ->assertSee(__('pages.processes.position', ['number' => '02', 'total' => count($categories)], 'en'))
            ->assertSee('>'.count($category['processes']).'</span>', false);

        $this->get('/id/processes/'.$category['slug'])->assertOk()
            ->assertSee(__('pages.processes.position', ['number' => '02', 'total' => count($categories)], 'id'));
    }

    public function test_the_category_pages_are_called_processes_in_every_language_and_products_is_free(): void
    {
        foreach (config('locales.landing') as $code) {
            $this->get("/{$code}")->assertSee(__('landing.nav.processes', [], $code));
            $this->get("/{$code}/processes")->assertOk();
            $this->get("/{$code}/products")->assertNotFound();
        }
    }

    public function test_unknown_category_and_article_return_not_found(): void
    {
        $this->get('/en/processes/unknown')->assertNotFound();
        $this->get('/en/articles/unknown')->assertNotFound();
    }

    public function test_menu_links_every_existing_page_and_marks_the_current_one(): void
    {
        ArticleTranslation::factory()->published('en')->create();

        $response = $this->get('/en/processes/zinc-plating')->assertOk();

        foreach (['about', 'processes', 'services', 'articles', 'contact'] as $path) {
            $response->assertSee('href="'.url("/en/{$path}").'"', false);
        }

        $response->assertSee('aria-current="page"', false);
    }

    public function test_contact_shows_only_configured_details(): void
    {
        $this->get('/en/contact')
            ->assertSee('Test address')
            ->assertSee('href="tel:+6281200000000"', false)
            ->assertSee('href="mailto:hello@example.test"', false)
            ->assertSee('href="https://wa.me/6281200000000?text=', false);

        $this->landing('contact.email', null);
        $this->landing('contact.address', null, 'en');
        $this->landing('contact.hours', null, 'en');
        WhatsappAgent::query()->get()->each->delete();

        $this->get('/en/contact')
            ->assertSee(__('pages.contact.empty', [], 'en'))
            ->assertDontSee('wa.me', false)
            ->assertDontSee('mailto:', false);
    }

    public function test_about_subsidiaries_are_pins_on_a_map_with_a_card_each(): void
    {
        $html = (string) $this->get('/en/about')->getContent();

        $this->assertSame(6, substr_count($html, 'data-pin="'));
        $this->assertSame(6, substr_count($html, 'data-sub="'));
        $this->assertStringContainsString('data-map-land', $html);
        $this->assertStringContainsString('aria-label="'.__('pages.about.subsidiaries.map', [], 'en').'"', $html);
        $this->assertMatchesRegularExpression('/data-pin="jakarta-\d+"[^>]*style="left: 26\.27%; top: 70\.6%"/s', $html);
        $this->assertStringContainsString('google.com/maps/search/?api=1&query=3.5952,98.6722', $html);
    }

    public function test_about_texts_and_map_label_exist_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $response = $this->get("/{$code}/about")->assertOk();

            foreach (['pages.about.title', 'pages.about.intro', 'pages.about.approach.title', 'pages.about.vision.text', 'pages.about.subsidiaries.map'] as $key) {
                $text = __($key, [], $code);

                $this->assertNotSame($key, $text);
                $response->assertSee($text, false);
            }
        }
    }

    public function test_about_figures_are_counted_from_the_catalog_and_locales(): void
    {
        $categories = $this->categories;
        $processes = array_sum(array_map(fn (array $category): int => count($category['processes']), $categories));
        $html = (string) $this->get('/en/about')->getContent();

        $this->assertStringContainsString('data-stat="'.count($categories).'"', $html);
        $this->assertStringContainsString('data-stat="'.$processes.'"', $html);
        $this->assertStringContainsString('data-stat="'.count(config('locales.landing')).'"', $html);
        $this->assertSame(3, substr_count($html, 'data-stat="'));
    }

    public function test_about_principles_and_figure_labels_exist_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $response = $this->get("/{$code}/about")->assertOk();
            $keys = ['pages.about.principles.title', 'pages.about.figures.categories', 'pages.about.figures.processes', 'pages.about.figures.languages'];

            foreach (['document', 'repeat', 'verify'] as $principle) {
                $keys[] = "pages.about.principles.items.{$principle}.title";
                $keys[] = "pages.about.principles.items.{$principle}.text";
            }

            foreach ($keys as $key) {
                $text = __($key, [], $code);

                $this->assertNotSame($key, $text);
                $response->assertSee($text, false);
            }
        }
    }

    public function test_about_sections_are_named_by_their_headings(): void
    {
        $html = (string) $this->get('/en/about')->getContent();

        foreach (['about-approach', 'about-facilities', 'about-subsidiaries'] as $id) {
            $this->assertStringContainsString('aria-labelledby="'.$id.'"', $html);
            $this->assertStringContainsString('id="'.$id.'"', $html);
        }

        $this->assertStringContainsString('id="about-principles"', $html);

        $this->assertSame(1, substr_count($html, '<h1'));
    }

    public function test_process_index_is_a_tab_list_with_a_panel_per_category_and_no_catalogue_label(): void
    {
        $categories = $this->categories;
        $html = (string) $this->get('/en/processes')->getContent();

        $this->assertSame(count($categories), preg_match_all('/data-ptab\s/', $html));
        $this->assertSame(count($categories), preg_match_all('/<article role="tabpanel"/', $html));
        $this->assertSame(1, substr_count($html, 'data-active'));
        $this->assertStringContainsString('role="tablist"', $html);
        $this->assertStringContainsString('data-count="'.count($categories).'"', $html);
        $this->assertStringNotContainsString('Process catalogue', $html);

        foreach ($categories as $category) {
            $slug = $category['slug'];

            $this->assertStringContainsString('id="tab-'.$slug.'" aria-controls="panel-'.$slug.'"', $html);
            $this->assertStringContainsString('id="panel-'.$slug.'" aria-labelledby="tab-'.$slug.'"', $html);
            $this->assertStringContainsString('href="'.route('landing.processes.show', ['locale' => 'en', 'category' => $slug]).'"', $html);
            $this->assertStringContainsString($category['name'].' description.', $html);

            foreach ($category['processes'] as $process) {
                $this->assertStringContainsString(e($process), $html);
            }
        }

        // The button label is split into one span per word, so look at the text only.
        $text = (string) preg_replace('/\s+/', ' ', strip_tags($html));

        $this->assertStringContainsString(__('pages.processes.view_all', ['count' => count($categories[0]['processes'])], 'en'), $text);
    }

    public function test_process_index_explains_the_four_levels_of_the_catalogue(): void
    {
        $html = (string) $this->get('/en/processes')->getContent();

        $this->assertStringContainsString('data-steps', $html);
        $this->assertSame(4, substr_count($html, 'data-step>') + substr_count($html, 'data-step '));

        foreach (['category', 'process', 'diagram', 'materials'] as $step) {
            $this->assertStringContainsString(__("pages.processes.organised.steps.{$step}.title", [], 'en'), $html);
            $this->assertStringContainsString(__("pages.processes.organised.steps.{$step}.text", [], 'en'), $html);
        }
    }

    public function test_process_index_texts_exist_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $response = $this->get("/{$code}/processes")->assertOk();

            foreach (['title', 'intro', 'count', 'organised.title', 'organised.intro', 'organised.steps.diagram.text'] as $key) {
                $text = __("pages.processes.{$key}", [], $code);

                $this->assertNotSame("pages.processes.{$key}", $text);
                $response->assertSee($text, false);
            }

            // These two carry a number, so check them filled in.
            $count = count($this->categories[0]['processes']);
            $response->assertSeeText(__('pages.processes.view_all', ['count' => $count], $code), false)
                ->assertSee(__('pages.processes.position', ['number' => '01', 'total' => count($this->categories)], $code), false);
        }
    }

    public function test_services_page_has_a_block_with_an_illustration_per_service_and_a_jump_link(): void
    {
        $html = (string) $this->get('/en/services')->getContent();

        foreach (['electroplating-service', 'chemical-supply', 'technical-consultation'] as $slug) {
            $this->assertStringContainsString('id="service-'.$slug.'"', $html);
            $this->assertStringContainsString('href="#service-'.$slug.'"', $html);
            // Each service links to its own page, once.
            $this->assertSame(1, substr_count($html, 'href="'.route('landing.services.show', ['locale' => 'en', 'service' => $slug]).'"'), $slug);
        }

        $this->assertSame(3, substr_count($html, 'data-svc-art '));
        // Each picture sits on its own plate, and each block lists what the service includes.
        $this->assertSame(3, substr_count($html, 'data-svc-plate'));
        $this->assertStringContainsString('Electroplating Service first item', $html);
        // The pictures are the ones the admin uploaded.
        $this->assertSame(3, substr_count($html, '/storage/services/'));
        $this->assertSame(4, substr_count($html, 'data-svc-step '));
        $this->assertStringNotContainsString('What we do', $html);

        foreach (['Electroplating Service', 'Chemical Supply', 'Technical Consultation'] as $title) {
            $this->assertStringContainsString($title, $html);
            $this->assertStringContainsString("{$title} description.", $html);
        }

        // The list has no "Talk to our team" button any more, only the closing call to action has it.
        $this->assertStringContainsString(__('landing.cta.button', [], 'en'), (string) preg_replace('/\s+/', ' ', strip_tags($html)));
    }

    public function test_every_service_has_a_detail_page(): void
    {
        foreach ([['electroplating-service', 'Electroplating Service'], ['chemical-supply', 'Chemical Supply'], ['technical-consultation', 'Technical Consultation']] as [$slug, $title]) {
            $this->get('/en/services/'.$slug)->assertOk()
                ->assertSee($title)
                ->assertSee("{$title} summary.")
                ->assertSee("{$title} description.")
                ->assertSee("{$title} fit.")
                ->assertSee("{$title} first item")
                ->assertSee("{$title} second item")
                ->assertSee('/storage/services/', false)
                ->assertSee('data-svc-step ', false)
                ->assertSee('href="'.route('landing.contact', ['locale' => 'en']).'"', false)
                ->assertSee('href="'.route('landing.services.index', ['locale' => 'en']).'"', false)
                ->assertDontSee('See process categories');
        }
    }

    public function test_service_detail_whatsapp_button_follows_the_admin_numbers(): void
    {
        $this->get('/en/services/chemical-supply')->assertOk()
            ->assertSee('https://wa.me/6281200000000?text=', false)
            ->assertSeeText(__('pages.services.detail.whatsapp', [], 'en'));

        WhatsappAgent::query()->delete();
        app(LandingContact::class)->flush();

        $this->get('/en/services/chemical-supply')->assertOk()
            ->assertDontSee('wa.me', false)
            ->assertSeeText(__('pages.services.detail.contact', [], 'en'));
    }

    public function test_service_detail_lists_the_other_two_services(): void
    {
        $html = (string) $this->get('/en/services/technical-consultation')->getContent();
        $others = substr($html, (int) strpos($html, __('pages.services.others', [], 'en')));

        $this->assertStringContainsString(route('landing.services.show', ['locale' => 'en', 'service' => 'electroplating-service']), $others);
        $this->assertStringContainsString(route('landing.services.show', ['locale' => 'en', 'service' => 'chemical-supply']), $others);
        $this->assertStringNotContainsString(route('landing.services.show', ['locale' => 'en', 'service' => 'technical-consultation']), $others);
        $this->assertStringContainsString('Chemical Supply summary.', $others);
    }

    public function test_unknown_service_is_not_found_and_the_detail_labels_exist_in_every_language(): void
    {
        $this->get('/en/services/unknown')->assertNotFound();
        $this->get('/en/services/consultation')->assertNotFound();

        foreach (config('locales.landing') as $code) {
            $response = $this->get("/{$code}/services/electroplating-service")->assertOk();

            foreach (['label', 'included', 'fit', 'talk', 'talk_text'] as $key) {
                $text = __("pages.services.detail.{$key}", [], $code);

                $this->assertNotSame("pages.services.detail.{$key}", $text, "{$code} {$key}");
                $response->assertSee(e($text), false);
            }

            // Button labels are split into one span per word, so look at the text only.
            $response->assertSeeText(__('pages.services.detail.contact', [], $code), false);

            // The services have no text of their own in these languages, so they show the English text.
            $response->assertSee('Electroplating Service description.');
        }

        $this->get('/ar/services/technical-consultation')->assertSee('dir="rtl"', false);
    }

    public function test_services_page_texts_exist_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $response = $this->get("/{$code}/services")->assertOk();

            foreach (['title', 'intro', 'jump', 'how.title', 'how.intro', 'how.steps.delivery.text'] as $key) {
                $text = __("pages.services.{$key}", [], $code);

                $this->assertNotSame("pages.services.{$key}", $text);
                $response->assertSee($text, false);
            }
        }
    }

    public function test_about_hides_certifications_and_shows_subsidiaries(): void
    {
        $this->get('/en/about')
            ->assertDontSee('ISO 9001')
            ->assertSee('PT Metindo Surface Medan')
            ->assertSee('rel="noopener noreferrer"', false);
    }
}
