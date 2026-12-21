<?php

declare(strict_types=1);

namespace Tests\Feature\LandingContent;

use App\Livewire\LandingContent\Editor;
use App\Models\Article;
use App\Models\ArticleTranslation;
use App\Models\LandingText;
use App\Models\Service;
use App\Models\User;
use App\Models\WhatsappAgent;
use App\Services\Landing\LandingGallery;
use App\Services\Landing\LandingProfessorMessages;
use App\Services\Landing\LandingSeo;
use App\Services\Landing\LandingTexts;
use Database\Seeders\LandingContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Concerns\SeedsLandingContent;
use Tests\TestCase;

class ContentPagesTest extends TestCase
{
    use RefreshDatabase;
    use SeedsLandingContent;

    private const PAGES = ['home', 'about', 'contact', 'listings', 'footer'];

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    private function id(string $key): string
    {
        return str_replace('.', '-', $key);
    }

    public function test_only_admins_open_the_pages(): void
    {
        foreach (self::PAGES as $page) {
            $this->actingAs(User::factory()->admin()->create())->get("/app/landing-content/{$page}")->assertOk()->assertSeeText(__("landing_content.pages.{$page}.title"));
            $this->actingAs(User::factory()->staff()->create())->get("/app/landing-content/{$page}")->assertForbidden();
            $this->actingAs(User::factory()->customer()->create())->get("/app/landing-content/{$page}")->assertForbidden();
            $this->actingAs(User::factory()->distributor()->create())->get("/app/landing-content/{$page}")->assertForbidden();
        }

        $this->actingAs(User::factory()->admin()->create())->get('/app/landing-content/company')->assertNotFound();
        auth()->logout();
        $this->get('/app/landing-content/home')->assertRedirect(route('app.login'));
        Livewire::actingAs(User::factory()->staff()->create())->test(Editor::class, ['page' => 'home'])->assertForbidden();
    }

    public function test_every_field_of_every_page_has_a_value_in_every_language_that_fits_its_limit(): void
    {
        $stored = app(LandingTexts::class)->stored();

        foreach (config()->array('landing_content.pages') as $page => $definition) {
            foreach ($definition['fields'] as $key => $field) {
                $locales = $field['type'] === 'image' || ! $field['translatable'] ? ['*'] : config()->array('locales.landing');

                foreach ($locales as $locale) {
                    $value = $stored[$key][$locale] ?? '';

                    $this->assertNotSame('', $value, "{$page}: {$key} has no value for {$locale}");

                    if ($field['type'] !== 'image') {
                        $this->assertLessThanOrEqual($field['max'], mb_strlen($value), "{$key} is longer than its limit in {$locale}");
                    }
                }
            }
        }
    }

    public function test_the_seeder_only_adds_what_is_missing_and_never_changes_what_the_admin_saved(): void
    {
        $this->landing('home.hero.title', 'Changed by the admin', 'en');
        LandingText::query()->where('key', 'home.hero.title')->where('locale', 'id')->delete();
        $count = LandingText::query()->count();

        app(LandingContentSeeder::class)->seed(false);

        $this->assertSame($count + 1, LandingText::query()->count());
        $this->assertSame('Changed by the admin', LandingText::query()->where('key', 'home.hero.title')->where('locale', 'en')->value('value'));
        $this->assertSame(__('home.hero.title', [], 'id'), LandingText::query()->where('key', 'home.hero.title')->where('locale', 'id')->value('value'));
        $this->assertSame(22, DB::table('landing_clients')->count());
        $this->assertSame(6, DB::table('landing_offices')->count());
        $this->assertSame(3, DB::table('landing_marketplaces')->count());
        $this->assertSame(0, DB::table('landing_testimonials')->count());
    }

    public function test_the_forms_show_what_is_stored_and_every_field_is_required(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'home'])
            ->assertSet('form.values.'.$this->id('home.hero.title').'.en', __('home.hero.title', [], 'en'))
            ->assertSet('form.values.'.$this->id('home.hero.title').'.ja', __('home.hero.title', [], 'ja'))
            ->assertSet('form.values.'.$this->id('intro.video_id').'.all', 'dQw4w9WgXcQ')
            ->set('form.values.'.$this->id('home.hero.title').'.en', '')
            ->set('form.values.'.$this->id('home.hero.text').'.ar', '   ')
            ->set('form.values.'.$this->id('intro.video_id').'.all', '')
            ->call('save')
            ->assertHasErrors(['form.values.home-hero-title.en', 'form.values.home-hero-text.ar', 'form.values.intro-video_id.all']);

        $this->assertSame(__('home.hero.title', [], 'en'), LandingText::query()->where('key', 'home.hero.title')->where('locale', 'en')->value('value'));
    }

    public function test_every_page_saves_when_nothing_is_changed(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (self::PAGES as $page) {
            Livewire::actingAs($admin)->test(Editor::class, ['page' => $page])->call('save')->assertHasNoErrors();
        }
    }

    public function test_admin_saves_texts_per_language_and_the_landing_shows_them(): void
    {
        $admin = User::factory()->admin()->create();
        Service::factory()->create()->translations()->create(['locale' => 'id', 'title' => 'Layanan contoh']);
        WhatsappAgent::factory()->create();
        ArticleTranslation::factory()->published('id')->create(['article_id' => Article::factory()->create()->id, 'slug' => 'artikel-contoh', 'title' => 'Artikel contoh']);

        $change = [
            'home' => ['home.hero.title' => 'Judul hero admin', 'home.catalog.title' => 'Katalog admin', 'home.about.lines.0' => 'Baris satu admin'],
            'about' => ['pages.about.title' => 'Tentang admin', 'pages.about.principles.items.repeat.title' => 'Ulangi admin'],
            'contact' => ['pages.contact.title' => 'Kontak admin', 'pages.contact.steps.write.text' => 'Tulis admin', 'contact.address' => 'Alamat admin 1'],
            'listings' => ['pages.processes.title' => 'Proses admin', 'pages.services.how.steps.delivery.title' => 'Pengiriman admin', 'pages.articles.intro' => 'Artikel admin'],
            'footer' => ['landing.cta.title' => 'Ajakan admin', 'landing.footer.tagline' => 'Slogan admin'],
        ];

        foreach ($change as $page => $fields) {
            $component = Livewire::actingAs($admin)->test(Editor::class, ['page' => $page]);

            foreach ($fields as $key => $text) {
                $component->set('form.values.'.$this->id($key).'.id', $text);
            }

            $component->call('save')->assertHasNoErrors();
        }

        $this->assertSame('Judul hero admin', LandingText::query()->where('key', 'home.hero.title')->where('locale', 'id')->value('value'));
        $this->assertSame(__('home.hero.title', [], 'en'), LandingText::query()->where('key', 'home.hero.title')->where('locale', 'en')->value('value'));

        $this->get('/id')->assertOk()->assertSee('Judul hero admin')->assertSee('Katalog admin')->assertSee('Baris satu admin')->assertSee('Ajakan admin')->assertSee('Slogan admin');
        $this->get('/id/about')->assertOk()->assertSee('Tentang admin')->assertSee('Ulangi admin');
        $this->get('/id/contact')->assertOk()->assertSee('Kontak admin')->assertSee('Tulis admin')->assertSee('Alamat admin 1');
        $this->get('/id/processes')->assertOk()->assertSee('Proses admin');
        $this->get('/id/services')->assertOk()->assertSee('Pengiriman admin');
        $this->get('/id/articles')->assertOk()->assertSee('Artikel admin');
        $this->get('/en')->assertOk()->assertDontSee('Judul hero admin');
    }

    public function test_the_texts_have_a_length_limit_and_the_email_and_video_id_a_format(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'home'])
            ->set('form.values.home-hero-title.en', str_repeat('a', 61))
            ->set('form.values.home-hero-text.id', str_repeat('a', 301))
            ->set('form.values.intro-video_id.all', 'https://youtube.com/watch?v=x')
            ->call('save')->assertHasErrors(['form.values.home-hero-title.en', 'form.values.home-hero-text.id', 'form.values.intro-video_id.all']);

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'contact'])
            ->set('form.values.contact-email.all', 'not an email')
            ->set('form.values.contact-address.en', str_repeat('a', 301))
            ->call('save')->assertHasErrors(['form.values.contact-email.all', 'form.values.contact-address.en']);

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'footer'])
            ->set('form.values.seo-about-title.en', str_repeat('a', 71))
            ->set('form.values.seo-about-description.en', str_repeat('a', 161))
            ->call('save')->assertHasErrors(['form.values.seo-about-title.en', 'form.values.seo-about-description.en']);
    }

    public function test_the_landing_shows_nothing_for_a_text_that_is_not_stored(): void
    {
        $this->landing('home.hero.title', null, 'id');
        $this->landing('home.video.title', null, 'id');
        $this->landing('contact.email', null);

        $html = (string) $this->get('/id')->assertOk()->getContent();

        $this->assertStringNotContainsString(__('home.hero.title', [], 'id'), $html);
        $this->assertStringNotContainsString('mailto:', $html);
        $this->assertSame('', app(LandingTexts::class)->text('home.hero.title'));
        $this->assertNull(app(LandingTexts::class)->get('home.hero.title', 'id'));
        $this->assertNotNull(app(LandingTexts::class)->get('home.hero.title', 'en'));
    }

    public function test_the_company_details_and_the_video_follow_what_is_stored(): void
    {
        $this->landing('contact.email', 'hello@metindo.test');
        $this->landing('contact.address', 'English street 1', 'en');
        $this->landing('contact.address', 'Jalan Indonesia 1', 'id');
        $this->landing('intro.video_id', 'abcdefghijk');

        $this->get('/id/contact')->assertOk()->assertSee('Jalan Indonesia 1')->assertSee('hello@metindo.test');
        $this->get('/en/contact')->assertOk()->assertSee('English street 1');
        $this->get('/en')->assertOk()->assertSee('data-video="abcdefghijk"', false);

        $this->landing('intro.video_id', null);
        $this->get('/en')->assertOk()->assertDontSee('data-video=', false);
    }

    public function test_the_professor_says_the_stored_lines_and_skips_a_missing_one(): void
    {
        $this->landing('home.hero.bubble.1', null, 'en');

        $lines = app(LandingProfessorMessages::class)->all('en');

        $this->assertSame([__('home.hero.bubble.0', [], 'en'), __('home.hero.bubble.2', [], 'en')], $lines);
    }

    public function test_the_pages_show_the_lists_that_belong_to_them_as_links(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/app/landing-content/home')->assertOk()->assertSee(route('app.landing-clients.index'))->assertSee(route('app.landing-partners.index'))->assertSee(route('app.landing-testimonials.index'))->assertSee(route('app.landing-marketplaces.index'));
        $this->actingAs($admin)->get('/app/landing-content/about')->assertOk()->assertSee(route('app.landing-offices.index'));
        $this->actingAs($admin)->get('/app/landing-content/contact')->assertOk()->assertSee(route('app.landing-offices.index'))->assertSee(route('app.whatsapp.index'));
        $this->actingAs($admin)->get('/app/landing-content/footer')->assertOk()->assertDontSee(__('landing_content.lists_title'));
    }

    public function test_every_section_has_a_heading_and_every_field_a_label(): void
    {
        foreach (self::PAGES as $page) {
            $html = (string) $this->actingAs(User::factory()->admin()->create())->get("/app/landing-content/{$page}")->assertOk()->getContent();

            foreach (array_unique(array_filter(array_column(config()->array("landing_content.pages.{$page}.fields"), 'section'))) as $section) {
                $this->assertNotSame("landing_content.sections.{$section}", __("landing_content.sections.{$section}"), "{$section} has no heading");
                $this->assertStringContainsString(e(__("landing_content.sections.{$section}")), $html);
            }

            $this->assertStringNotContainsString('landing_content.', $html, $page);
        }
    }

    public function test_admin_uploads_a_photo_that_is_stored_as_webp_and_replaces_the_old_one(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'home'])
            ->assertSet('form.hasPhoto.photo-video-thumbnail', true)
            ->set('form.uploads.photo-video-thumbnail', UploadedFile::fake()->image('Cover Photo.png', 2400, 1350))
            ->call('save')->assertHasNoErrors();

        $path = (string) LandingText::query()->where('key', 'photo.video-thumbnail')->value('value');
        $this->assertMatchesRegularExpression('#^landing/photos/[A-Za-z0-9]{40}\.webp$#', $path);
        Storage::disk('public')->assertExists($path);

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'home'])
            ->set('form.uploads.photo-video-thumbnail', UploadedFile::fake()->image('new.jpg', 800, 450))
            ->call('save')->assertHasNoErrors();

        $new = (string) LandingText::query()->where('key', 'photo.video-thumbnail')->value('value');
        $this->assertNotSame($path, $new);
        Storage::disk('public')->assertMissing($path);
        Storage::disk('public')->assertExists($new);

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'home'])->call('save')->assertHasNoErrors();
        $this->assertSame($new, LandingText::query()->where('key', 'photo.video-thumbnail')->value('value'));
    }

    public function test_a_photo_is_required_when_none_is_stored_and_must_be_a_small_image(): void
    {
        $admin = User::factory()->admin()->create();
        $this->landing('photo.about-company', null);

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'about'])
            ->assertSet('form.hasPhoto.photo-about-company', false)
            ->call('save')->assertHasErrors(['form.uploads.photo-about-company' => 'required']);

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'about'])
            ->set('form.uploads.photo-about-company', UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf'))
            ->assertHasErrors(['form.uploads.photo-about-company']);

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'about'])
            ->set('form.uploads.photo-about-company', UploadedFile::fake()->image('big.png', 100, 100)->size(5000))
            ->call('save')->assertHasErrors(['form.uploads.photo-about-company']);

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'about'])
            ->set('form.uploads.photo-about-company', UploadedFile::fake()->image('ok.png', 600, 400))
            ->call('save')->assertHasNoErrors();
    }

    public function test_the_landing_shows_the_stored_photos_and_a_gallery_slide_without_a_photo_is_skipped(): void
    {
        $this->landing('photo.gallery-teamwork', 'landing/photos/team.webp');
        $this->landing('photo.about-company', 'landing/photos/company.webp');

        $this->get('/en')->assertOk()->assertSee('/storage/landing/photos/team.webp', false)->assertDontSee('images/landing/photos/', false);
        $this->get('/en/about')->assertOk()->assertSee('/storage/landing/photos/company.webp', false);
        $this->assertCount(3, app(LandingGallery::class)->slides());

        $this->landing('photo.gallery-celebration', null);
        $this->assertSame(['teamwork', 'togetherness'], array_column(app(LandingGallery::class)->slides(), 'key'));
        $this->get('/en/about')->assertOk()->assertSee('seed-service-electroplating', false);
        $this->landing('photo.about-facilities', null);
        $this->get('/en/about')->assertOk()->assertDontSee('seed-service-electroplating', false);
    }

    public function test_every_page_has_a_description_and_the_admin_title_replaces_the_page_title(): void
    {
        Service::factory()->create()->translations()->create(['locale' => 'en', 'title' => 'Service']);

        foreach (['/en', '/en/about', '/en/processes', '/en/services', '/en/contact'] as $path) {
            $html = (string) $this->get($path)->assertOk()->getContent();

            $this->assertMatchesRegularExpression('/<meta name="description" content="[^"]+">/', $html, $path);
            $this->assertStringContainsString('<meta property="og:description"', $html, $path);
        }

        $this->get('/en/about')->assertSee('<title>About Us | PT Metindo Perkasa</title>', false);

        $this->landing('seo.about.description', 'Deskripsi admin untuk About', 'id');
        $this->landing('seo.about.title', 'Judul SEO admin', 'id');

        $this->get('/id/about')->assertOk()->assertSee('<meta name="description" content="Deskripsi admin untuk About">', false)->assertSee('<title>Judul SEO admin</title>', false);
        $this->get('/en/about')->assertOk()->assertDontSee('Judul SEO admin');
    }

    public function test_the_seo_texts_are_escaped_and_a_page_without_them_has_none(): void
    {
        $this->landing('seo.home.title', 'A "quoted" <b>title</b>', 'en');
        $this->landing('seo.home.description', 'Say "hi" & <i>bye</i>', 'en');

        $html = (string) $this->get('/en')->assertOk()->getContent();

        $this->assertStringContainsString('<title>A &quot;quoted&quot; &lt;b&gt;title&lt;/b&gt;</title>', $html);
        $this->assertStringContainsString('content="Say &quot;hi&quot; &amp; &lt;i&gt;bye&lt;/i&gt;"', $html);

        $this->landing('seo.home.description', null, 'en');
        $this->get('/en')->assertOk()->assertDontSee('<meta name="description"', false);
        $this->assertSame(['title' => null, 'description' => null], app(LandingSeo::class)->forRoute('landing.articles.show'));
        $this->assertSame(['title' => null, 'description' => null], app(LandingSeo::class)->forRoute(null));
    }

    public function test_saving_clears_the_cache(): void
    {
        $texts = app(LandingTexts::class);
        $this->assertSame(__('home.hero.title', [], 'en'), $texts->get('home.hero.title', 'en'));

        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['page' => 'home'])
            ->set('form.values.home-hero-title.en', 'New title')
            ->call('save')->assertHasNoErrors();

        $this->assertSame('New title', $texts->get('home.hero.title', 'en'));
    }

    public function test_the_page_query_count_does_not_grow_with_the_texts(): void
    {
        $this->get('/id/about')->assertOk();
        $this->landing('pages.about.title', 'Satu', 'id');

        DB::enableQueryLog();
        $this->get('/id/about')->assertOk();
        $few = count(DB::getQueryLog());

        foreach (['pages.about.intro', 'pages.about.vision.text', 'pages.about.mission.text', 'landing.footer.tagline', 'seo.about.title'] as $key) {
            $this->landing($key, "Teks {$key}", 'id');
        }

        DB::flushQueryLog();
        $this->get('/id/about')->assertOk();

        $this->assertSame($few, count(DB::getQueryLog()));
    }
}
