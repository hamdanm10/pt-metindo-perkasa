<?php

declare(strict_types=1);

namespace Tests\Feature\Landing;

use App\Models\ArticleTranslation;
use App\Models\WhatsappAgent;
use App\Services\Articles\LandingArticles;
use App\Services\Landing\LandingContact;
use App\Services\Landing\LandingGallery;
use App\Services\Landing\LandingProfessorMessages;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Tests\Concerns\CreatesCatalog;
use Tests\Concerns\CreatesServices;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use CreatesCatalog;
    use CreatesServices;
    use RefreshDatabase;

    /** @var list<array{slug: string, name: string, processes: list<string>}> */
    private array $categories = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        config([
            'landing.intro_video_id' => 'abc123',
            'landing.contact.email' => 'hello@example.test',
        ]);

        $this->createServices();
        $this->categories = $this->createCatalog();
        WhatsappAgent::factory()->create(['name' => 'Sales', 'number' => '6281200000000', 'position' => 0]);
        WhatsappAgent::factory()->create(['name' => 'Support', 'number' => '6281200000009', 'position' => 1]);
    }

    public function test_home_shows_the_hero_heading_in_every_locale(): void
    {
        foreach (config('locales.landing') as $code) {
            $this->get("/{$code}")
                ->assertOk()
                ->assertSee(__('home.hero.text', [], $code));
        }
    }

    public function test_home_features_four_categories_and_links_to_all_processes(): void
    {
        $response = $this->get('/en')->assertOk();
        $categories = $this->categories;

        $this->assertCount(5, $categories);

        foreach (array_slice($categories, 0, 4) as $category) {
            $response->assertSee($category['name'])
                ->assertSee('href="'.url('/en/processes/'.$category['slug']).'"', false);
        }

        $response->assertDontSee($categories[4]['name']);
        // Four cards in the catalog deck, and one card per team photo in the About deck.
        $this->assertSame(4 + count(app(LandingGallery::class)->slides()), substr_count((string) $response->getContent(), 'data-deck-card'));
        $this->assertSame(4, substr_count((string) $response->getContent(), 'data-catalog-tile '));
        $response->assertSee('data-catalog-stage', false)
            ->assertSee('data-catalog-panel', false)
            ->assertSee('id="catalog"', false)
            ->assertSee('href="'.url('/en/processes').'"', false)
            ->assertSeeText(__('home.catalog.all', [], 'en'));
    }

    private function catalogHtml(): string
    {
        $html = (string) $this->get('/en')->assertOk()->getContent();
        $start = (int) strpos($html, 'id="catalog"');

        return substr($html, $start, (int) strpos($html, '</section>', $start) - $start);
    }

    public function test_catalog_cards_use_the_existing_landscape_photos_until_a_category_has_its_own(): void
    {
        $catalog = $this->catalogHtml();

        $this->assertSame(8, substr_count($catalog, '<img '));
        $this->assertSame(8, substr_count($catalog, 'images/landing/photos/service-electroplating.webp') + substr_count($catalog, 'images/landing/photos/service-chemical-supply.webp'));

        // Landscape (4:3) everywhere, never the old portrait ratio.
        $this->assertStringNotContainsString('aspect-[365/620]', $catalog);
        $this->assertSame(4, substr_count($catalog, 'data-catalog-tile class="'));
        $this->assertSame(4, substr_count($catalog, 'data-deck-card class="absolute aspect-[4/3]'));
        $this->assertSame(4, substr_count($catalog, 'relative z-10 aspect-[4/3]'));
    }

    public function test_a_category_photo_replaces_its_stand_in_once_it_exists(): void
    {
        $path = public_path('images/landing/photos/product-zinc-plating.webp');
        copy(public_path('images/landing/photos/service-consultation.webp'), $path);

        try {
            $catalog = $this->catalogHtml();

            // The zinc card (row and cascade) now uses its own file; the other three keep their stand-ins.
            $this->assertSame(2, substr_count($catalog, 'images/landing/photos/product-zinc-plating.webp'));
            $this->assertSame(6, substr_count($catalog, 'service-electroplating.webp') + substr_count($catalog, 'service-chemical-supply.webp'));
        } finally {
            unlink($path);
        }
    }

    public function test_each_catalog_card_carries_the_data_of_its_process_category(): void
    {
        $catalog = $this->catalogHtml();

        foreach (array_slice($this->categories, 0, 4) as $index => $category) {
            $processes = $category['processes'];

            $this->assertStringContainsString(e($category['name']), $catalog);
            $this->assertStringContainsString('>'.sprintf('%02d', $index + 1).'</span>', $catalog);
            $this->assertStringContainsString('>'.count($processes).'</span>', $catalog);

            foreach (array_slice($processes, 0, 3) as $process) {
                $this->assertStringContainsString('>'.e($process).'</li>', $catalog);
            }

            $more = count($processes) - 3;
            $more > 0
                ? $this->assertStringContainsString('>+'.$more.'</li>', $catalog)
                : $this->assertStringNotContainsString('>+0</li>', $catalog);

            // Only the first three processes are listed; the rest are counted.
            if (isset($processes[3])) {
                $this->assertStringNotContainsString('>'.e($processes[3]).'</li>', $catalog);
            }
        }

        $this->assertSame(4, substr_count($catalog, __('home.catalog.view', [], 'en')));
        $this->assertSame(4, substr_count($catalog, '>'.__('landing.nav.processes', [], 'en').'</span>'));
    }

    public function test_the_catalog_card_links_are_not_positioned_so_the_cascade_lands_on_the_right_spot(): void
    {
        // catalog.js sends each cascade card to its row photo using offsetLeft/offsetTop, which count from the nearest
        // positioned ancestor. A positioned link would become that ancestor and send every card to the top left corner.
        $catalog = $this->catalogHtml();

        preg_match_all('/<a href="[^"]*\/processes\/[^"]*" class="([^"]*)"/', $catalog, $links);
        $this->assertCount(4, $links[1]);

        foreach ($links[1] as $class) {
            $this->assertDoesNotMatchRegularExpression('/(^|\s)(relative|absolute|fixed|sticky)(\s|$)/', $class);
        }

        // The stage that the script measures from stays the positioned ancestor of the photos.
        $this->assertStringContainsString('data-catalog-stage class="container-site relative', $catalog);
    }

    public function test_the_catalog_card_labels_exist_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $this->assertNotSame('home.catalog.view', __('home.catalog.view', [], $code), $code);

            $this->get("/{$code}")
                ->assertSeeText(__('home.catalog.view', [], $code))
                ->assertSeeText(__('landing.nav.processes', [], $code));
        }

        $this->assertNotSame(__('home.catalog.view', [], 'en'), __('home.catalog.view', [], 'id'));
    }

    public function test_the_photo_component_falls_back_to_another_photo(): void
    {
        $withFallback = Blade::render('<x-landing.photo name="product-does-not-exist" fallback="service-electroplating" />');
        $this->assertStringContainsString('images/landing/photos/service-electroplating.webp', $withFallback);

        $own = Blade::render('<x-landing.photo name="service-consultation" fallback="service-electroplating" />');
        $this->assertStringContainsString('service-consultation.webp', $own);
        $this->assertStringNotContainsString('service-electroplating', $own);

        $neither = Blade::render('<x-landing.photo name="product-does-not-exist" fallback="also-missing" />');
        $this->assertSame('', trim($neither));

        $plain = Blade::render('<x-landing.photo name="product-does-not-exist" />');
        $this->assertSame('', trim($plain));
    }

    public function test_catalog_description_and_button_exist_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $this->get("/{$code}")
                ->assertSee(__('home.catalog.text', [], $code))
                ->assertSeeText(__('home.catalog.all', [], $code))
                ->assertSee('href="'.url("/{$code}/processes").'"', false);
        }
    }

    public function test_video_section_loads_nothing_from_youtube_before_a_click(): void
    {
        $this->get('/en')
            ->assertSee('data-video="abc123"', false)
            ->assertSee('data-video-play', false)
            ->assertDontSee('youtube', false)
            ->assertDontSee('<iframe', false);
    }

    public function test_video_thumbnail_uses_the_fallback_photo_until_its_own_file_exists_and_never_comes_from_youtube(): void
    {
        $this->get('/en')
            ->assertSee('photos/service-consultation.webp', false)
            ->assertSee(__('home.video.play'))
            ->assertDontSee('ytimg', false);

        $path = public_path('images/landing/photos/video-thumbnail.webp');
        @mkdir(dirname($path), 0777, true);
        file_put_contents($path, 'x');

        try {
            $this->get('/en')->assertSee('photos/video-thumbnail.webp', false);
        } finally {
            unlink($path);
        }
    }

    public function test_video_section_has_the_animation_hooks(): void
    {
        $this->get('/en')
            ->assertSee('data-video-parallax', false)
            ->assertSee('data-video-circle', false)
            ->assertSee('data-video-label', false);
    }

    public function test_video_section_shows_a_visible_play_label_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $this->get("/{$code}")->assertSee(__('home.video.play', [], $code));
        }
    }

    public function test_video_section_is_absent_without_a_video_id(): void
    {
        config(['landing.intro_video_id' => null]);

        $this->get('/en')->assertDontSee('data-video', false);
    }

    public function test_contact_links_use_the_configured_email_and_every_admin_number(): void
    {
        $this->get('/en')
            ->assertSee('href="mailto:hello@example.test"', false)
            ->assertSee('href="tel:+6281200000000"', false)
            ->assertSee('href="tel:+6281200000009"', false);
    }

    private function hero(string $html): string
    {
        $start = (int) strpos($html, '<section data-hero');

        return substr($html, $start, (int) strpos($html, '</section>', $start) - $start);
    }

    public function test_hero_has_an_ecommerce_button_instead_of_contact_us(): void
    {
        $hero = $this->hero((string) $this->get('/en')->assertOk()->getContent());

        $this->assertStringContainsString('data-ecommerce-open="ecommerce-dialog"', $hero);
        $this->assertStringContainsString(__('home.hero.ecommerce'), $hero);
        $this->assertStringNotContainsString('href="'.route('landing.contact', ['locale' => 'en']).'"', $hero);
        $this->assertStringNotContainsString('mailto:', $hero);
    }

    public function test_ecommerce_dialog_lists_shopee_lazada_and_tokopedia_in_new_tabs(): void
    {
        $html = (string) $this->get('/en')->assertOk()->getContent();

        $this->assertStringContainsString('<dialog id="ecommerce-dialog" data-ecommerce-dialog', $html);
        $this->assertSame(3, substr_count($html, 'data-ecommerce-store='));

        foreach (config('landing.marketplaces') as $store) {
            $this->assertStringContainsString('href="'.$store['url'].'" target="_blank" rel="noopener noreferrer" data-ecommerce-store="'.$store['key'].'"', $html);
            $this->assertStringContainsString($store['name'], $html);
        }
    }

    public function test_ecommerce_dialog_texts_follow_the_locale(): void
    {
        foreach (config('locales.landing') as $code) {
            $html = (string) $this->get("/{$code}")->assertOk()->getContent();
            $label = __('home.hero.ecommerce', [], $code);

            // The button puts each word of its label in its own span.
            $this->assertIsString($label);
            $this->assertNotSame('home.hero.ecommerce', $label);
            foreach (explode(' ', $label) as $word) {
                $this->assertStringContainsString('<span data-btn-word class="inline-block">'.e($word).'</span>', $this->hero($html), "button in {$code}");
            }

            foreach (['home.ecommerce.title', 'home.ecommerce.hint', 'home.ecommerce.visit', 'home.ecommerce.close'] as $key) {
                $text = __($key, [], $code);

                $this->assertIsString($text);
                $this->assertNotSame($key, $text);
                $this->assertStringContainsString(e($text), $html, "{$key} in {$code}");
            }
        }
    }

    public function test_hero_hides_the_ecommerce_button_without_stores(): void
    {
        config(['landing.marketplaces' => []]);

        $html = (string) $this->get('/en')->assertOk()->getContent();

        $this->assertStringNotContainsString('data-ecommerce-open', $html);
        $this->assertStringNotContainsString('data-ecommerce-dialog', $html);
    }

    public function test_cta_is_a_card_with_buttons_contact_line_and_three_graphics(): void
    {
        $response = $this->get('/en')->assertOk();

        $response->assertSee('data-cta-card', false)
            ->assertSee(__('landing.cta.title'))
            ->assertSee(__('landing.cta.text'))
            ->assertSee('href="'.route('landing.contact', ['locale' => 'en']).'"', false)
            ->assertSee('href="mailto:hello@example.test"', false)
            ->assertSee('href="tel:+6281200000000"', false)
            ->assertSee('href="tel:+6281200000009"', false)
            ->assertSee('data-cta-art', false)
            // The headline width follows its own font size, so no word breaks in the middle on wide screens.
            ->assertSee('max-w-[11em]', false);

        // The three CTA graphics and the three of the About headline have different clip ids.
        preg_match_all('/<clipPath id="(art-[a-z]+-[0-9a-f]{6})"/', (string) $response->getContent(), $found);
        $this->assertSame(count($found[1]), count(array_unique($found[1])));
        $this->assertCount(4, $found[1]);
    }

    public function test_cta_is_absent_without_an_email(): void
    {
        config(['landing.contact.email' => null]);

        $this->get('/en')->assertOk()->assertDontSee('data-cta-card', false);
    }

    public function test_contact_links_are_absent_without_configuration(): void
    {
        config(['landing.contact.email' => null]);
        WhatsappAgent::query()->delete();
        app(LandingContact::class)->flush();

        $this->get('/en')
            ->assertDontSee('mailto:', false)
            ->assertDontSee('tel:', false);
    }

    public function test_intro_dialog_is_present_with_a_labelled_close_button(): void
    {
        $this->get('/id')
            ->assertSee('id="intro" role="dialog" aria-modal="true"', false)
            ->assertSee('data-intro-close', false)
            ->assertSee('data-intro-item', false)
            ->assertSeeText(__('home.intro.begin', [], 'id'));
    }

    public function test_intro_shows_the_chat_professor_without_a_background_beside_the_headline(): void
    {
        $this->get('/en')->assertSeeInOrder([
            'data-intro-word',
            'images/landing/professor-head.svg',
            'data-intro-close',
        ], false);

        $svg = (string) file_get_contents(public_path('images/landing/professor-head.svg'));
        $this->assertStringNotContainsString('fill="#A9C2F5"', $svg);
    }

    public function test_intro_shows_the_hero_headline_word_by_word_and_a_plain_language_list(): void
    {
        $html = (string) $this->get('/en')->getContent();
        $start = (int) strpos($html, 'id="intro"');
        $intro = substr($html, $start, (int) strpos($html, '</nav>', $start) + 3000 - $start);

        $this->assertSame(count(explode(' ', __('home.hero.title'))), substr_count($intro, 'data-intro-word'));

        foreach (config('locales.landing') as $code) {
            $this->assertStringContainsString('hreflang="'.config("locales.locales.{$code}.html_lang").'"', $intro);
            $this->assertStringContainsString('href="'.route('landing.home', ['locale' => $code]).'"', $intro);
            $this->assertNotSame('home.intro.begin', __('home.intro.begin', [], $code));
        }

        // Plain text codes in a flat list: no chips, no glow, no ring.
        $this->assertStringNotContainsString('data-intro-light', $intro);
        $this->assertStringNotContainsString('data-intro-ring', $intro);
        $this->assertStringContainsString('aria-current="true"', $intro);
    }

    public function test_home_marks_the_elements_that_animate(): void
    {
        $this->get('/en')
            ->assertSee('data-anim="hero-title"', false)
            ->assertSee('data-anim="hero-item"', false)
            ->assertSee('data-hero-panel', false)
            ->assertSee('min-h-svh', false)
            ->assertSee('data-anim="grow"', false)
            ->assertSee("classList.add('anim-hide')", false)
            ->assertSee('__introReady', false);
    }

    public function test_photo_component_follows_files(): void
    {
        $this->assertSame('', trim((string) $this->blade('<x-landing.photo name="missing" />')));

        $name = 'test-photo-'.uniqid();
        $path = public_path("images/landing/photos/{$name}.webp");

        @mkdir(dirname($path), 0777, true);
        file_put_contents($path, 'x');

        try {
            $html = (string) $this->blade('<x-landing.photo name="'.$name.'" alt="Factory" />');

            $this->assertStringContainsString("photos/{$name}.webp", $html);
            $this->assertStringContainsString('alt="Factory"', $html);
        } finally {
            unlink($path);
        }
    }

    public function test_hero_shows_the_electroplating_professor_scene_without_a_background(): void
    {
        $html = (string) $this->get('/en')->assertOk()->getContent();
        $start = (int) strpos($html, '<section data-hero');
        $hero = substr($html, $start, (int) strpos($html, '</section>', $start) - $start);

        $this->assertStringContainsString('data-professor-scene', $hero);
        $this->assertStringContainsString('aria-hidden="true"', $hero);
        $this->assertStringNotContainsString('bg-lavender', $hero);
        $this->assertStringNotContainsString('images/brand/logo.svg', $hero);

        // The canvas plays the dotLottie file; there is no poster image behind it (the canvas is transparent).
        $this->assertStringNotContainsString('<img', substr($hero, (int) strpos($hero, 'data-professor-scene'), (int) strpos($hero, '</canvas>') - (int) strpos($hero, 'data-professor-scene')));
        $this->assertStringContainsString('data-professor-canvas', $hero);
        $this->assertStringContainsString('animations/professor.lottie', $hero);
        $this->assertFileExists(public_path('animations/professor.lottie'));

        // A dotLottie file is a zip archive, and it is not too heavy for the hero.
        $this->assertSame('PK', substr((string) file_get_contents(public_path('animations/professor.lottie'), false, null, 0, 2), 0, 2));
        $this->assertLessThan(150 * 1024, filesize(public_path('animations/professor.lottie')));
    }

    public function test_the_home_page_has_no_scrolling_type_bands(): void
    {
        foreach (['en', 'id', 'zh', 'ar', 'ja'] as $locale) {
            $html = (string) $this->get('/'.$locale)->assertOk()->getContent();

            $this->assertStringNotContainsString('data-marquee', $html, $locale);
            $this->assertStringNotContainsString('marquee-track', $html, $locale);
        }
    }

    public function test_the_plating_scene_is_only_in_the_video_section_and_is_hidden_from_assistive_technology(): void
    {
        $html = (string) $this->get('/en')->getContent();

        preg_match_all('/<svg[^>]*data-plating-scene[^>]*>/', $html, $scenes);
        $this->assertCount(1, $scenes[0]);
        $this->assertStringContainsString('aria-hidden="true"', $scenes[0][0]);
        $this->assertStringContainsString('focusable="false"', $scenes[0][0]);

        // It sits between the hero and the catalog (the video section), nowhere else.
        $heroEnd = (int) strpos($html, '</section>', (int) strpos($html, '<section data-hero'));
        $catalog = (int) strpos($html, 'id="catalog"');
        $this->assertSame(1, substr_count(substr($html, $heroEnd, $catalog - $heroEnd), 'data-plating-scene'));
        $this->assertSame(0, substr_count(substr($html, 0, $heroEnd), 'data-plating-scene'));
        $this->assertSame(0, substr_count(substr($html, $catalog), 'data-plating-scene'));
    }

    public function test_the_plating_scene_has_no_text_and_no_box_behind_it(): void
    {
        $svg = Blade::render('<x-landing.plating-scene />');

        $this->assertStringContainsString('var(--color-plating-gold)', $svg);
        $this->assertStringContainsString('var(--color-plating-copper)', $svg);
        $this->assertStringNotContainsString('<text', $svg);
        $this->assertStringNotContainsString('<image', $svg);
        $this->assertStringNotContainsString('viewBox="0 0 560 230" fill="#', $svg);
    }

    public function test_the_about_graphics_are_plating_scenes_that_keep_their_motion_hooks(): void
    {
        $hooks = ['bar' => 'data-art-bar', 'chart' => 'data-art-chart', 'hexagons' => 'data-art-hex'];

        foreach ($hooks as $kind => $hook) {
            foreach ([false, true] as $onBrand) {
                $svg = Blade::render('<x-landing.about-art :kind="$kind" :on-brand="$onBrand" />', ['kind' => $kind, 'onBrand' => $onBrand]);

                $this->assertStringContainsString('data-about-art', $svg, $kind);
                $this->assertStringContainsString($hook, $svg, $kind);
                $this->assertStringContainsString('var(--color-plating-gold)', $svg, $kind);
                $this->assertStringContainsString('aria-hidden="true"', $svg, $kind);
                $this->assertStringNotContainsString('<text', $svg, $kind);
                $this->assertStringNotContainsString('<polygon', $svg, $kind);
            }
        }

        // The gears are the children the hover turns: eight of them, each with a real hole (even-odd).
        $svg = Blade::render('<x-landing.about-art kind="hexagons" />');
        $this->assertSame(8, substr_count($svg, 'fill-rule="evenodd"'));
    }

    public function test_ornament_motion_is_transform_only_and_stops_with_reduced_motion(): void
    {
        $css = (string) file_get_contents(resource_path('css/landing.css'));
        $part = substr($css, (int) strpos($css, '/* Ornaments on the home page'));
        $part = substr($part, 0, (int) strpos($part, '/* A modal dialog'));

        $this->assertStringStartsWith('/* Ornaments on the home page', $part);
        $this->assertStringContainsString('@media (prefers-reduced-motion: no-preference)', $part);

        foreach (['.plating-dip', '.plating-wave', '.plating-bubble', '.plating-spark'] as $selector) {
            $this->assertStringContainsString($selector.' {', $part, $selector);
        }

        $this->assertDoesNotMatchRegularExpression('/\b(top|left|width|height|margin)\s*:/', $part);
    }

    public function test_brand_assets_are_the_new_monogram(): void
    {
        foreach (['images/brand/logo.svg', 'images/brand/logo-white.svg', 'favicon.svg', 'favicon.ico', 'apple-touch-icon.png'] as $file) {
            $this->assertFileExists(public_path($file));
        }

        $this->assertStringContainsString('#D6283A', (string) file_get_contents(public_path('images/brand/logo.svg')));
        $this->assertStringContainsString('#FFFFFF', (string) file_get_contents(public_path('images/brand/logo-white.svg')));

        $this->get('/en')
            ->assertSee('images/brand/logo-white.svg', false)
            ->assertSee('rel="icon" href="'.asset('favicon.svg').'"', false)
            ->assertSee('rel="apple-touch-icon" href="'.asset('apple-touch-icon.png').'"', false);
    }

    public function test_header_links_the_contact_page_as_the_call_to_action(): void
    {
        foreach (config('locales.landing') as $code) {
            $this->get("/{$code}")->assertSeeText(__('landing.talk', [], $code))->assertSee('href="'.url("/{$code}/contact").'"', false);
        }
    }

    public function test_header_links_the_portal_login_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $response = $this->get("/{$code}")->assertSeeText(__('landing.login', [], $code));
            $html = (string) $response->getContent();

            $this->assertSame(2, substr_count($html, 'href="'.route('portal.login').'"'));
            $this->assertStringNotContainsString(route('app.login'), $html);
        }
    }

    public function test_hero_has_no_sector_ticker(): void
    {
        $this->get('/en')->assertDontSee('marquee', false);
    }

    public function test_services_list_is_complete_and_open_without_javascript(): void
    {
        WhatsappAgent::query()->get()->each->delete();
        $response = $this->get('/en')
            ->assertSee('data-services-track', false)
            ->assertSee('data-services-pin', false)
            ->assertSee(__('home.services.intro'));

        $this->assertSame(3, substr_count((string) $response->getContent(), 'data-acc-item'));

        foreach (['Electroplating Service', 'Chemical Supply', 'Technical Consultation'] as $title) {
            $response->assertSee($title)->assertSee("{$title} description.");
        }

        // The only aria-expanded are the mobile menu button and its language row: the chat and WhatsApp buttons are there only once the admin adds a question or a number. The services need none.
        $this->assertSame(2, substr_count((string) $response->getContent(), 'aria-expanded'));
        $response->assertSee('/storage/services/', false);
    }

    public function test_services_learn_more_exists_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $this->get("/{$code}")
                ->assertSeeText(__('home.services.more', [], $code))
                ->assertSee(__('home.services.intro', [], $code));
        }
    }

    public function test_clients_section_shows_the_client_and_partner_logos(): void
    {
        $response = $this->get('/en')->assertOk();

        $this->assertSame(2, substr_count((string) $response->getContent(), 'data-clients-slide '));

        $response->assertSee('data-chip', false)
            ->assertSee('data-clients-prev', false)
            ->assertSee('data-clients-next', false)
            ->assertSee('data-label="Clients"', false)
            ->assertSee('data-label="Partners"', false)
            ->assertSee('images/landing/clients/client-1.png', false)
            ->assertSee('alt="Client 1"', false)
            ->assertSee('images/landing/partners/partner-1.png', false)
            ->assertDontSee('[LOGO]')
            ->assertDontSee('Furniture &amp; Hardware', false)
            ->assertDontSee('Oil &amp; Gas', false);
    }

    public function test_the_clients_section_shows_a_client_and_a_partner_testimonial_with_a_logo(): void
    {
        $response = $this->get('/en')->assertOk();

        $this->assertSame(2, substr_count((string) $response->getContent(), 'data-clients-testimonial'));
        $response->assertSee('Sample Customer')
            ->assertSee('Sample Partner')
            ->assertSee('images/landing/clients/client-3.png', false);
    }

    public function test_clients_section_falls_back_to_partner_names_and_leaves_out_an_empty_clients_slide(): void
    {
        $empty = sys_get_temp_dir().'/landing-logos-'.uniqid();
        mkdir($empty);
        config(['landing.logo_directory' => $empty, 'landing.partners' => ['Alpha', 'Beta']]);

        try {
            $response = $this->get('/en')->assertOk();

            $this->assertSame(1, substr_count((string) $response->getContent(), 'data-clients-slide '));
            $response->assertSee('Alpha')->assertDontSee('[LOGO]')->assertDontSee('data-clients-next', false);
        } finally {
            rmdir($empty);
        }
    }

    public function test_client_logos_are_read_from_the_logo_folder(): void
    {
        $directory = sys_get_temp_dir().'/landing-logos-'.uniqid();
        mkdir($directory.'/clients', 0777, true);
        file_put_contents($directory.'/clients/acme-motors.svg', '<svg xmlns="http://www.w3.org/2000/svg"/>');
        config(['landing.logo_directory' => $directory, 'landing.partners' => ['Alpha']]);

        try {
            $this->get('/en')->assertOk()
                ->assertSee('images/landing/clients/acme-motors.svg', false)
                ->assertSee('alt="Acme Motors"', false)
                ->assertDontSee('[LOGO]');
        } finally {
            unlink($directory.'/clients/acme-motors.svg');
            rmdir($directory.'/clients');
            rmdir($directory);
        }
    }

    public function test_the_clients_labels_exist_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $this->get("/{$code}")
                ->assertSee('data-label="'.__('home.clients.clients', [], $code).'"', false)
                ->assertSee('data-label="'.__('home.clients.partners', [], $code).'"', false);
        }
    }

    public function test_clients_section_texts_exist_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $this->get("/{$code}")
                ->assertSee(__('home.clients.eyebrow', [], $code))
                ->assertSee(__('home.clients.next', [], $code));
        }
    }

    public function test_gallery_shows_the_team_photos_with_a_caption_for_each(): void
    {
        $response = $this->get('/en')->assertOk();

        $this->assertSame(3, substr_count((string) $response->getContent(), 'data-gallery-slide '));

        foreach (['celebration', 'teamwork', 'togetherness'] as $key) {
            $response->assertSee('images/landing/photos/gallery-'.$key.'.webp', false)
                ->assertSee('data-label="'.__("home.gallery.slides.{$key}.label").'"', false)
                ->assertSee('data-caption="'.__("home.gallery.slides.{$key}.caption").'"', false);
        }

        $response->assertSee('data-gallery-count', false)
            ->assertSee('01 / 03')
            ->assertSee(__('home.gallery.label'));
    }

    public function test_gallery_captions_exist_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $response = $this->get("/{$code}")->assertOk();

            foreach (['celebration', 'teamwork', 'togetherness'] as $key) {
                $caption = __("home.gallery.slides.{$key}.caption", [], $code);

                $this->assertNotSame("home.gallery.slides.{$key}.caption", $caption);
                $response->assertSee($caption, false);
            }
        }
    }

    public function test_about_section_shows_the_headline_lines_graphics_text_button_and_photo_deck(): void
    {
        $response = $this->get('/en')->assertOk();

        foreach (__('home.about.lines') as $line) {
            $response->assertSee($line);
        }

        // Three graphics in the About headline and three in the call-to-action card.
        $this->assertSame(6, substr_count((string) $response->getContent(), 'data-about-art'));

        // Hooks the hover animation moves: the chart, the bands, and the hexagons.
        $response->assertSee('data-about-headline', false)
            ->assertSee('data-art-chart', false)
            ->assertSee('data-art-bar', false)
            ->assertSee('data-art-hex', false);

        $response->assertSee(__('home.about.label'))
            ->assertSee(__('home.about.text'))
            ->assertSee('data-about-deck-panel', false)
            ->assertSee('href="'.route('landing.about', ['locale' => 'en']).'"', false);
    }

    public function test_about_texts_exist_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $response = $this->get("/{$code}")->assertOk();

            foreach ([...__('home.about.lines', [], $code), __('home.about.label', [], $code), __('home.about.text', [], $code)] as $text) {
                $this->assertIsString($text);
                $this->assertNotSame('', $text);
                $response->assertSee($text, false);
            }

            if ($code !== 'en') {
                $this->assertNotSame(__('home.about.text', [], 'en'), __('home.about.text', [], $code));
            }
        }
    }

    public function test_home_shows_linked_article_cards_of_the_published_articles(): void
    {
        $items = ArticleTranslation::factory()->published('en')->count(3)->create();
        app(LandingArticles::class)->flush();

        $response = $this->get('/en')->assertOk();

        foreach ($items as $item) {
            $response->assertSee($item->title)
                ->assertSee('href="'.route('landing.articles.show', ['locale' => 'en', 'article' => $item->slug]).'"', false);
        }

        $response->assertSee(__('home.articles.title'))
            ->assertSee('class="title-hover"', false)
            ->assertSee('data-btn', false)
            ->assertSeeText(__('home.articles.all'))
            ->assertSee('href="'.url('/en/articles').'"', false);
    }

    public function test_home_marks_only_articles_published_within_two_weeks_as_new(): void
    {
        ArticleTranslation::factory()->published('en')->create(['published_at' => now()->subDays(3)]);
        ArticleTranslation::factory()->published('en')->create(['published_at' => now()->subDays(40)]);
        app(LandingArticles::class)->flush();

        $html = (string) $this->get('/en')->assertOk()->getContent();

        // The menu has its own badge (twice, with the phone menu); the cards have one, for the recent article only.
        $this->assertSame(1, substr_count($html, 'data-new-badge class="inline-flex h-'));
        $this->assertStringContainsString('>'.__('articles.new', [], 'en').'<', $html);
    }

    public function test_home_has_no_articles_section_while_nothing_is_published(): void
    {
        $this->get('/en')->assertOk()->assertDontSee(__('home.articles.title'));
    }

    public function test_the_professor_says_each_line_in_turn_starting_with_the_first_in_every_locale(): void
    {
        foreach (config('locales.landing') as $code) {
            $html = (string) $this->get("/{$code}")->assertOk()->getContent();
            $start = (int) strpos($html, '<div data-professor-bubble');
            $bubble = substr($html, $start, (int) strpos($html, '</p>', $start) - $start);
            $lines = trans('home.hero.bubble', [], $code);

            $this->assertIsArray($lines);
            $this->assertCount(3, $lines);
            $this->assertSame(3, substr_count($bubble, 'data-bubble-message'));

            // Without the script only the first line shows, and the bubble fits it; the others wait, hidden.
            foreach (array_values($lines) as $index => $line) {
                $this->assertIsString($line);
                $class = $index === 0 ? 'block' : 'block hidden';
                $this->assertStringContainsString('<span data-bubble-message class="'.$class.'">'.e($line).'</span>', $bubble);
            }
        }
    }

    public function test_the_professor_has_no_bubble_without_lines(): void
    {
        $this->mock(LandingProfessorMessages::class)->shouldReceive('all')->andReturn([]);

        $this->get('/en')->assertOk()->assertDontSee('data-professor-bubble', false);
    }
}
