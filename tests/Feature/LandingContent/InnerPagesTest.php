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
use App\Services\Landing\LandingTexts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class InnerPagesTest extends TestCase
{
    use RefreshDatabase;

    private function set(string $key, string $locale, string $value): void
    {
        LandingText::query()->create(['key' => $key, 'locale' => $locale, 'value' => $value]);
    }

    public function test_only_admins_open_the_inner_pages_form(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/app/landing-content/pages')->assertOk()->assertSeeText(__('landing_content.sections.about_principles'))->assertSeeText(__('landing_content.sections.contact_form'));
        $this->actingAs(User::factory()->staff()->create())->get('/app/landing-content/pages')->assertForbidden();
        $this->actingAs(User::factory()->distributor()->create())->get('/app/landing-content/pages')->assertForbidden();
    }

    public function test_every_default_text_fits_its_limit_and_exists_in_all_five_languages(): void
    {
        foreach (config()->array('landing_content.pages.pages.fields') as $key => $field) {
            foreach (config()->array('locales.landing') as $locale) {
                $text = app(LandingTexts::class)->defaultFor($key, $locale);

                $this->assertNotSame('', $text, "{$key} has no text in {$locale}");
                $this->assertNotSame($key, $text, "{$key} is missing in {$locale}");
                $this->assertLessThanOrEqual($field['max'], mb_strlen($text), "{$key} is longer than its limit in {$locale}");
            }
        }
    }

    public function test_every_section_has_a_heading_and_the_item_fields_name_their_item(): void
    {
        $html = (string) $this->actingAs(User::factory()->admin()->create())->get('/app/landing-content/pages')->assertOk()->getContent();

        foreach (array_unique(array_column(config()->array('landing_content.pages.pages.fields'), 'section')) as $section) {
            $this->assertNotSame("landing_content.sections.{$section}", __("landing_content.sections.{$section}"), "{$section} has no heading");
            $this->assertStringContainsString(e(__("landing_content.sections.{$section}")), $html);
        }

        $this->assertStringContainsString(e(__('landing_content.labels.title')).' · Document', $html);
        $this->assertStringContainsString(e(__('landing_content.labels.text')).' · Process Supply', $html);
        $this->assertStringNotContainsString('landing_content.', $html);
    }

    public function test_admin_saves_texts_of_several_pages_in_one_form(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'pages'])
            ->set('form.values.pages-about-title.id', 'Tentang kami')
            ->set('form.values.pages-contact-steps-reply-text.en', 'We answer fast')
            ->set('form.values.pages-services-intro.ja', 'すべてのサービス')
            ->call('save')->assertHasNoErrors();

        $this->assertSame(3, LandingText::query()->count());

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'pages'])
            ->assertSet('form.values.pages-about-title.id', 'Tentang kami')
            ->assertSet('form.values.pages-about-title.en', '');
    }

    public function test_the_texts_have_a_length_limit(): void
    {
        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['page' => 'pages'])
            ->set('form.values.pages-about-title.en', str_repeat('a', 81))
            ->set('form.values.pages-contact-title.id', str_repeat('a', 61))
            ->call('save')->assertHasErrors(['form.values.pages-about-title.en', 'form.values.pages-contact-title.id']);

        $this->assertSame(0, LandingText::query()->count());
    }

    public function test_the_pages_show_the_admin_texts_and_the_default_of_each_other_language(): void
    {
        WhatsappAgent::factory()->create();
        Service::factory()->create()->translations()->create(['locale' => 'id', 'title' => 'Layanan contoh']);
        ArticleTranslation::factory()->published('id')->create(['article_id' => Article::factory()->create()->id, 'slug' => 'artikel-contoh', 'title' => 'Artikel contoh']);
        $this->set('pages.about.title', 'id', 'Tentang admin');
        $this->set('pages.about.principles.items.repeat.title', 'id', 'Ulangi admin');
        $this->set('pages.processes.title', 'id', 'Proses admin');
        $this->set('pages.services.how.steps.delivery.title', 'id', 'Pengiriman admin');
        $this->set('pages.articles.intro', 'id', 'Artikel admin');
        $this->set('pages.contact.title', 'id', 'Kontak admin');
        $this->set('pages.contact.steps.write.text', 'id', 'Tulis admin');
        $this->set('pages.contact.form.title', 'en', 'English form title');

        foreach (['about', 'processes', 'services', 'articles', 'contact'] as $page) {
            $this->assertSame(200, $this->get("/id/{$page}")->status(), $page);
        }

        $this->get('/id/about')->assertOk()->assertSee('Tentang admin')->assertSee('Ulangi admin');
        $this->get('/id/processes')->assertOk()->assertSee('Proses admin');
        $this->get('/id/services')->assertOk()->assertSee('Pengiriman admin');
        $this->get('/id/articles')->assertOk()->assertSee('Artikel admin');
        $this->get('/id/contact')->assertOk()->assertSee('Kontak admin')->assertSee('Tulis admin');

        $this->get('/en/about')->assertOk()->assertDontSee('Tentang admin')->assertSee(__('pages.about.title', [], 'en'));
        $this->get('/ja/contact')->assertOk()->assertSee(__('pages.contact.title', [], 'ja'));
        $this->assertSame(__('pages.contact.form.title', [], 'id'), app(LandingTexts::class)->get('pages.contact.form.title', 'id'));
    }

    public function test_the_page_query_count_does_not_grow_with_the_texts(): void
    {
        $this->get('/id/about')->assertOk();

        $this->set('pages.about.title', 'id', 'Satu');
        DB::enableQueryLog();
        $this->get('/id/about')->assertOk();
        $few = count(DB::getQueryLog());

        foreach (['pages.about.intro', 'pages.about.vision.text', 'pages.about.mission.text', 'pages.about.principles.title', 'pages.about.subsidiaries.intro'] as $key) {
            $this->set($key, 'id', "Teks {$key}");
        }

        DB::flushQueryLog();
        $this->get('/id/about')->assertOk();

        $this->assertSame($few, count(DB::getQueryLog()));
    }
}
