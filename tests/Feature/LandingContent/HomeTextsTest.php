<?php

declare(strict_types=1);

namespace Tests\Feature\LandingContent;

use App\Livewire\LandingContent\Editor;
use App\Models\LandingText;
use App\Models\User;
use App\Services\Landing\LandingProfessorMessages;
use App\Services\Landing\LandingTexts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class HomeTextsTest extends TestCase
{
    use RefreshDatabase;

    private function set(string $key, string $locale, string $value): void
    {
        LandingText::query()->create(['key' => $key, 'locale' => $locale, 'value' => $value]);
    }

    public function test_only_admins_open_the_home_page_form(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/app/landing-content/home')->assertOk()->assertSeeText(__('landing_content.pages.home.title'))->assertSeeText(__('landing_content.sections.hero'));
        $this->actingAs(User::factory()->staff()->create())->get('/app/landing-content/home')->assertForbidden();
        $this->actingAs(User::factory()->customer()->create())->get('/app/landing-content/home')->assertForbidden();
    }

    public function test_the_form_starts_empty_and_shows_the_current_text_of_each_language_as_the_placeholder(): void
    {
        $component = Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['page' => 'home'])
            ->assertSet('form.values.home-hero-title.en', '')
            ->assertSet('form.values.home-hero-title.id', '');

        $component->assertSee('placeholder="'.e(__('home.hero.title', [], 'en')).'"', false)
            ->assertSee('placeholder="'.e(__('home.hero.title', [], 'ja')).'"', false);
    }

    public function test_admin_saves_texts_per_language_and_every_field_of_the_page_is_known(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'home'])
            ->set('form.values.home-hero-title.en', '  New hero title ')
            ->set('form.values.home-hero-title.id', 'Judul baru')
            ->set('form.values.home-about-lines-1.ar', 'ونحمي')
            ->set('form.values.landing-cta-text.zh', '联系我们')
            ->call('save')->assertHasNoErrors();

        $this->assertSame(['en' => 'New hero title', 'id' => 'Judul baru'], LandingText::query()->where('key', 'home.hero.title')->pluck('value', 'locale')->all());
        $this->assertSame(4, LandingText::query()->count());

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'home'])
            ->assertSet('form.values.home-hero-title.en', 'New hero title')
            ->assertSet('form.values.landing-cta-text.zh', '联系我们');
    }

    public function test_the_texts_have_a_length_limit(): void
    {
        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['page' => 'home'])
            ->set('form.values.home-hero-title.en', str_repeat('a', 61))
            ->set('form.values.home-hero-text.id', str_repeat('a', 301))
            ->call('save')->assertHasErrors(['form.values.home-hero-title.en', 'form.values.home-hero-text.id']);

        $this->assertSame(0, LandingText::query()->count());
    }

    public function test_every_default_text_fits_its_limit_and_exists_in_all_five_languages(): void
    {
        foreach (config()->array('landing_content.pages.home.fields') as $key => $field) {
            foreach (config()->array('locales.landing') as $locale) {
                $text = app(LandingTexts::class)->defaultFor($key, $locale);

                $this->assertNotSame('', $text, "{$key} has no text in {$locale}");
                $this->assertLessThanOrEqual($field['max'], mb_strlen($text), "{$key} is longer than its limit in {$locale}");
                $this->assertNotSame($key, $text);
            }
        }
    }

    public function test_a_language_the_admin_left_empty_shows_the_default_of_that_language_not_english(): void
    {
        $this->set('home.hero.title', 'en', 'Custom English title');
        app(LandingTexts::class)->flush();

        $this->get('/en')->assertOk()->assertSee('Custom English title');
        $this->get('/id')->assertOk()->assertSee(__('home.hero.title', [], 'id'))->assertDontSee('Custom English title');
        $this->get('/ja')->assertOk()->assertSee(__('home.hero.text', [], 'ja'));
    }

    public function test_the_home_page_and_the_call_to_action_show_the_admin_texts(): void
    {
        $this->set('home.hero.title', 'id', 'Judul hero admin');
        $this->set('home.video.title', 'id', 'Video admin');
        $this->set('intro.video_id', '*', 'dQw4w9WgXcQ');
        $this->set('home.catalog.title', 'id', 'Katalog admin');
        $this->set('home.gallery.slides.teamwork.caption', 'id', 'Kerja sama admin');
        $this->set('home.about.lines.0', 'id', 'Baris satu admin');
        $this->set('landing.cta.title', 'id', 'Ajakan admin');
        $this->set('home.ecommerce.title', 'id', 'Toko admin');

        $html = (string) $this->get('/id')->assertOk()->getContent();

        foreach (['Judul hero admin', 'Video admin', 'Katalog admin', 'Kerja sama admin', 'Baris satu admin', 'Ajakan admin', 'Toko admin'] as $text) {
            $this->assertStringContainsString($text, $html, $text);
        }

        $this->get('/id/about')->assertOk()->assertSee('Ajakan admin');
        $this->get('/en')->assertOk()->assertDontSee('Judul hero admin')->assertDontSee('Ajakan admin');
    }

    public function test_the_professor_says_the_admin_lines_then_the_defaults_and_skips_empty_ones(): void
    {
        $professor = app(LandingProfessorMessages::class);

        $this->assertSame(trans('home.hero.bubble', [], 'en'), $professor->all('en'));

        $this->set('home.hero.bubble.1', 'en', 'Custom line');
        $this->assertSame([__('home.hero.bubble.0', [], 'en'), 'Custom line', __('home.hero.bubble.2', [], 'en')], $professor->all('en'));
        $this->assertSame(trans('home.hero.bubble', [], 'id'), $professor->all('id'));
    }

    public function test_the_home_page_query_count_does_not_grow_with_the_texts(): void
    {
        $this->get('/id')->assertOk();

        $this->set('home.hero.title', 'id', 'Satu');
        DB::enableQueryLog();
        $this->get('/id')->assertOk();
        $few = count(DB::getQueryLog());

        foreach (['home.hero.text', 'home.video.title', 'home.catalog.title', 'home.about.text', 'landing.cta.text'] as $key) {
            $this->set($key, 'id', "Teks {$key}");
        }

        DB::flushQueryLog();
        $this->get('/id')->assertOk();

        $this->assertSame($few, count(DB::getQueryLog()));
    }
}
