<?php

declare(strict_types=1);

namespace Tests\Feature\LandingContent;

use App\Actions\LandingContent\SaveLandingTexts;
use App\Livewire\LandingContent\Editor;
use App\Models\LandingText;
use App\Models\User;
use App\Services\Dashboard\DashboardMenu;
use App\Services\Landing\LandingTexts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class CompanyDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['landing.contact' => ['email' => 'default@example.test', 'address' => 'Default address', 'hours' => 'Default hours'], 'landing.intro_video_id' => null]);
    }

    private function set(string $key, string $locale, string $value): void
    {
        LandingText::query()->create(['key' => $key, 'locale' => $locale, 'value' => $value]);
    }

    public function test_only_admins_open_the_page(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/app/landing-content/company')->assertOk()->assertSeeText(__('landing_content.pages.company.title'));
        $this->actingAs(User::factory()->staff()->create())->get('/app/landing-content/company')->assertForbidden();
        $this->actingAs(User::factory()->customer()->create())->get('/app/landing-content/company')->assertForbidden();
        $this->actingAs(User::factory()->distributor()->create())->get('/app/landing-content/company')->assertForbidden();

        auth()->logout();
        $this->get('/app/landing-content/company')->assertRedirect(route('app.login'));
        $this->actingAs(User::factory()->admin()->create())->get('/app/landing-content/unknown')->assertNotFound();
    }

    public function test_staff_cannot_use_the_livewire_component(): void
    {
        Livewire::actingAs(User::factory()->staff()->create())->test(Editor::class, ['page' => 'company'])->assertForbidden();
    }

    public function test_the_menu_item_is_for_admins_only(): void
    {
        $menu = new DashboardMenu;

        $this->assertContains('app.landing-content.company', array_column($menu->forUser(User::factory()->admin()->create()), 'route'));
        $this->assertNotContains('app.landing-content.company', array_column($menu->forUser(User::factory()->staff()->create()), 'route'));
    }

    public function test_admin_saves_the_company_data_and_the_form_shows_it_again(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'company'])
            ->assertSet('form.values.contact-email.all', '')
            ->set('form.values.contact-email.all', '  hello@metindo.test ')
            ->set('form.values.contact-address.en', 'Jl. Example 1')
            ->set('form.values.contact-address.ar', 'عنوان')
            ->set('form.values.contact-hours.id', 'Senin sampai Jumat')
            ->set('form.values.intro-video_id.all', 'dQw4w9WgXcQ')
            ->call('save')->assertHasNoErrors()->assertRedirect(route('app.landing-content.company'));

        $this->assertSame('hello@metindo.test', LandingText::query()->where(['key' => 'contact.email', 'locale' => '*'])->value('value'));
        $this->assertSame('عنوان', LandingText::query()->where(['key' => 'contact.address', 'locale' => 'ar'])->value('value'));
        $this->assertSame(5, LandingText::query()->count());

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'company'])
            ->assertSet('form.values.contact-email.all', 'hello@metindo.test')
            ->assertSet('form.values.contact-address.en', 'Jl. Example 1')
            ->assertSet('form.values.contact-address.zh', '');
    }

    public function test_validation_rejects_a_bad_email_a_long_text_and_a_bad_video_id(): void
    {
        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['page' => 'company'])
            ->set('form.values.contact-email.all', 'not an email')
            ->set('form.values.contact-address.en', str_repeat('a', 301))
            ->set('form.values.contact-hours.ja', str_repeat('a', 151))
            ->set('form.values.intro-video_id.all', 'https://youtube.com/watch?v=x')
            ->call('save')
            ->assertHasErrors(['form.values.contact-email.all', 'form.values.contact-address.en', 'form.values.contact-hours.ja', 'form.values.intro-video_id.all']);

        $this->assertSame(0, LandingText::query()->count());
    }

    public function test_the_text_follows_the_language_then_english_then_the_default(): void
    {
        $texts = app(LandingTexts::class);

        $this->assertSame('Default address', $texts->get('contact.address', 'id'));

        $this->set('contact.address', 'en', 'English address');
        $this->assertSame('English address', $texts->get('contact.address', 'id'));

        $this->set('contact.address', 'id', 'Alamat Indonesia');
        $texts->flush();
        $this->assertSame('Alamat Indonesia', $texts->get('contact.address', 'id'));
        $this->assertSame('English address', $texts->get('contact.address', 'ja'));
        $this->assertSame('default@example.test', $texts->get('contact.email', 'id'));
    }

    public function test_emptying_a_field_deletes_it_and_brings_the_default_back(): void
    {
        $admin = User::factory()->admin()->create();
        $this->set('contact.hours', 'en', 'Custom hours');
        app(LandingTexts::class)->flush();
        $this->assertSame('Custom hours', app(LandingTexts::class)->get('contact.hours', 'en'));

        Livewire::actingAs($admin)->test(Editor::class, ['page' => 'company'])
            ->set('form.values.contact-hours.en', '   ')
            ->call('save')->assertHasNoErrors();

        $this->assertSame(0, LandingText::query()->count());
        $this->assertSame('Default hours', app(LandingTexts::class)->get('contact.hours', 'en'));
    }

    public function test_saving_clears_the_cache_and_keys_outside_the_page_are_ignored(): void
    {
        $texts = app(LandingTexts::class);
        $this->assertSame('Default hours', $texts->get('contact.hours', 'en'));
        $this->assertTrue(Cache::has('landing.contents'));

        app(SaveLandingTexts::class)->execute('company', [
            'contact.hours' => ['en' => 'New hours', 'xx' => 'Unknown language'],
            'home.hero.title' => ['en' => 'Not on this page'],
        ]);

        $this->assertSame('New hours', $texts->get('contact.hours', 'en'));
        $this->assertSame(['contact.hours'], LandingText::query()->pluck('key')->unique()->values()->all());
        $this->assertSame(['en'], LandingText::query()->pluck('locale')->all());
    }

    public function test_the_landing_shows_what_the_admin_set_in_each_language(): void
    {
        $this->set('contact.email', '*', 'hello@metindo.test');
        $this->set('contact.address', 'en', 'English street 1');
        $this->set('contact.address', 'id', 'Jalan Indonesia 1');
        $this->set('contact.hours', 'en', 'Mon-Fri');
        $this->set('intro.video_id', '*', 'dQw4w9WgXcQ');

        $this->get('/id/contact')->assertOk()->assertSee('Jalan Indonesia 1')->assertSee('hello@metindo.test')->assertDontSee('Default address');
        $this->get('/ja/contact')->assertOk()->assertSee('English street 1')->assertSee('Mon-Fri');

        $home = $this->get('/en')->assertOk();
        $home->assertSee('hello@metindo.test')->assertSee('data-video="dQw4w9WgXcQ"', false);
    }

    public function test_the_landing_falls_back_to_the_defaults_and_hides_what_is_empty(): void
    {
        $this->get('/en')->assertOk()->assertSee('default@example.test')->assertDontSee('data-video=', false);

        config(['landing.contact' => ['email' => null, 'address' => null, 'hours' => null]]);
        app(LandingTexts::class)->flush();

        $this->get('/en')->assertOk()->assertDontSee('mailto:', false);
    }

    public function test_the_landing_page_query_count_does_not_grow_with_the_texts(): void
    {
        $this->get('/en')->assertOk();

        $this->set('contact.address', 'en', 'Address en');
        DB::enableQueryLog();
        $this->get('/en')->assertOk();
        $few = count(DB::getQueryLog());

        foreach (['id', 'zh', 'ar', 'ja'] as $locale) {
            $this->set('contact.address', $locale, "Address {$locale}");
        }

        DB::flushQueryLog();
        $this->get('/en')->assertOk();

        $this->assertSame($few, count(DB::getQueryLog()));
    }
}
