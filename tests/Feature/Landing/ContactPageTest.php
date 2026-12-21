<?php

declare(strict_types=1);

namespace Tests\Feature\Landing;

use App\Models\WhatsappAgent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\SeedsLandingContent;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;
    use SeedsLandingContent;

    protected function setUp(): void
    {
        parent::setUp();

        $this->landing('contact.email', 'hello@example.test');
        foreach (config('locales.landing') as $code) {
            $this->landing('contact.address', 'Test address 1', $code);
            $this->landing('contact.hours', 'Mon-Fri', $code);
        }
        WhatsappAgent::factory()->create(['name' => 'Sales', 'slug' => 'sales', 'number' => '6281200000001', 'position' => 0]);
        WhatsappAgent::factory()->create(['name' => 'Support', 'slug' => 'support', 'number' => '6281200000002', 'position' => 1]);
    }

    private function page(string $path = '/en/contact/sales'): string
    {
        $content = $this->get($path)->assertOk()->getContent();

        return is_string($content) ? $content : '';
    }

    public function test_the_contact_page_lists_a_choice_per_contact_in_the_admins_order(): void
    {
        $html = $this->page('/en/contact');

        $this->assertSame(2, substr_count($html, 'data-contact-choice'));
        $this->assertStringContainsString(__('pages.contact.choose'), $html);
        $this->assertStringContainsString('href="'.route('landing.contact.show', ['locale' => 'en', 'slug' => 'sales']).'"', $html);
        $this->assertStringContainsString('href="'.route('landing.contact.show', ['locale' => 'en', 'slug' => 'support']).'"', $html);
        $this->assertLessThan(strpos($html, '>Support<'), strpos($html, '>Sales<'));
        $this->assertStringNotContainsString('+6281200000001', substr($html, (int) strpos($html, 'data-contact-choice'), (int) strpos($html, '</ul>', (int) strpos($html, 'data-contact-choice')) - (int) strpos($html, 'data-contact-choice')));
        $this->assertStringContainsString('before:absolute before:inset-0 before:z-10', $html);
        $this->assertSame(3, substr_count($html, 'data-contact-step'));
        $this->assertStringContainsString(__('pages.contact.direct'), $html);
        $this->assertStringNotContainsString('data-contact-form', $html);
        $this->assertStringNotContainsString('data-contact-tablist', $html);
    }

    public function test_the_list_grows_and_shrinks_with_the_admins_contacts(): void
    {
        WhatsappAgent::factory()->create(['name' => 'Distributor', 'slug' => 'distributor', 'number' => '6281200000003', 'position' => 2]);
        WhatsappAgent::factory()->inactive()->create(['name' => 'Hidden', 'slug' => 'hidden', 'number' => '6281200000004', 'position' => 3]);

        $html = $this->page('/en/contact');

        $this->assertSame(3, substr_count($html, 'data-contact-choice'));
        $this->assertStringContainsString('/en/contact/distributor"', $html);
        $this->assertStringNotContainsString('/en/contact/hidden', $html);

        WhatsappAgent::query()->where('slug', 'sales')->firstOrFail()->delete();

        $this->assertSame(2, substr_count($this->page('/en/contact'), 'data-contact-choice'));
        $this->get('/en/contact/sales')->assertNotFound();
    }

    public function test_the_list_without_contacts_shows_the_shared_details_or_a_notice(): void
    {
        WhatsappAgent::query()->get()->each->delete();

        $html = $this->page('/en/contact');

        $this->assertStringNotContainsString('data-contact-choice', $html);
        $this->assertStringContainsString('data-contact-tiles', $html);

        $this->landing('contact.email', null);
        $this->landing('contact.address', null, 'en');
        $this->landing('contact.hours', null, 'en');

        $this->assertStringContainsString(__('pages.contact.empty'), $this->page('/en/contact'));
    }

    public function test_the_list_keeps_the_map_of_the_group(): void
    {
        $html = $this->page('/en/contact');

        $this->assertStringContainsString(__('pages.contact.find'), $html);
        $this->assertSame(6, substr_count($html, 'data-pin="'));
    }

    public function test_the_nav_marks_contact_on_the_list_and_on_a_contact_page(): void
    {
        foreach (['/en/contact', '/en/contact/sales'] as $path) {
            $this->assertMatchesRegularExpression('/href="[^"]*\/en\/contact"[^>]*aria-current="page"/', $this->page($path));
        }
    }

    public function test_a_contact_page_shows_only_its_own_contact(): void
    {
        $html = $this->page();

        $this->assertStringContainsString('<title>Sales | '.__('landing.nav.contact'), $html);
        $this->assertSame(1, substr_count($html, 'data-contact-view'));
        $this->assertStringContainsString('href="tel:+6281200000001"', $html);
        $this->assertStringNotContainsString('data-wa="6281200000002"', $html);
        $this->assertStringNotContainsString('data-contact-tablist', $html);
        $this->assertStringContainsString('href="'.route('landing.contact', ['locale' => 'en']).'"', $html);
        $this->assertStringContainsString(__('pages.contact.all'), $html);
    }

    public function test_the_form_of_a_contact_page_goes_to_that_contact(): void
    {
        $html = $this->page('/en/contact/support');

        $this->assertStringContainsString('data-wa="6281200000002"', $html);
        $this->assertStringNotContainsString('data-wa="6281200000001"', $html);
        $this->assertStringContainsString('data-mail="hello@example.test"', $html);
    }

    public function test_an_unknown_or_switched_off_contact_is_a_404(): void
    {
        WhatsappAgent::factory()->inactive()->create(['name' => 'Hidden', 'slug' => 'hidden', 'number' => '6281200000009', 'position' => 5]);

        $this->get('/en/contact/nobody')->assertNotFound();
        $this->get('/en/contact/hidden')->assertNotFound();
    }

    public function test_every_language_has_its_own_address_for_a_contact(): void
    {
        foreach (config('locales.landing') as $code) {
            $this->get("/{$code}/contact/sales")->assertOk();
            $this->assertStringContainsString("/{$code}/contact/sales", $this->page("/{$code}/contact"));
        }
    }

    public function test_the_list_and_a_contact_page_use_a_fixed_number_of_queries(): void
    {
        $count = function (string $path): int {
            Cache::flush();
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->get($path)->assertOk();

            return count(DB::getQueryLog());
        };

        $listBefore = $count('/en/contact');
        $showBefore = $count('/en/contact/sales');

        foreach (range(3, 6) as $i) {
            WhatsappAgent::factory()->create(['name' => "Extra {$i}", 'slug' => "extra-{$i}", 'number' => '628120000010'.$i, 'position' => $i]);
        }

        $this->assertSame($listBefore, $count('/en/contact'));
        $this->assertSame($showBefore, $count('/en/contact/sales'));
    }

    public function test_the_details_are_tiles_with_links_and_copy_buttons(): void
    {
        $html = $this->page();

        $this->assertStringContainsString('data-contact-tiles', $html);
        $this->assertStringContainsString('href="tel:+6281200000001"', $html);
        $this->assertStringContainsString('href="mailto:hello@example.test"', $html);
        $this->assertStringContainsString('google.com/maps/search/?api=1&query=Test%20address%201', $html);
        $this->assertStringContainsString('Mon-Fri', $html);
        $this->assertSame(2, substr_count($html, 'data-copy-link='));
        $this->assertStringContainsString('data-copy-link="+6281200000001"', $html);
        $this->assertStringContainsString('data-copy-link="hello@example.test"', $html);
    }

    public function test_the_required_contact_fields_have_a_red_asterisk(): void
    {
        $this->assertSame(3, substr_count($this->page(), 'text-brand-600" aria-hidden="true"> *</span>'));
    }

    public function test_the_form_writes_the_message_for_whatsapp_or_email_and_stores_nothing(): void
    {
        $html = $this->page();

        $this->assertStringContainsString('data-contact-form', $html);
        $this->assertStringContainsString('novalidate', $html);

        foreach (['name', 'email', 'message'] as $field) {
            $this->assertStringContainsString('name="'.$field.'"', $html);
            $this->assertStringContainsString('id="contact-'.$field.'-error"', $html);
        }

        $this->assertStringContainsString('data-send="whatsapp"', $html);
        $this->assertStringContainsString('data-wa="6281200000001"', $html);
        $this->assertStringContainsString('data-send="mail"', $html);
        $this->assertStringContainsString('data-mail="hello@example.test"', $html);
        $this->assertStringContainsString('data-greeting="'.__('pages.contact.compose.greeting').'"', $html);
        $this->assertStringContainsString(__('pages.contact.form.intro'), $html);

        // There is nothing for the server to receive.
        $this->assertStringNotContainsString('<form data-contact-form novalidate class="mt-[2vw] space-y-[1.6vw] max-lg:mt-6 max-lg:space-y-6" method', $html);
        $this->post('/en/contact/sales')->assertStatus(405);
    }

    public function test_without_shared_details_there_are_no_empty_tiles(): void
    {
        $this->landing('contact.email', null);
        $this->landing('contact.address', null, 'en');
        $this->landing('contact.hours', null, 'en');

        $html = $this->page();

        $this->assertStringNotContainsString('data-contact-tiles', $html);
        $this->assertSame(1, substr_count($html, 'data-contact-view'));
    }

    public function test_the_page_texts_exist_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $html = $this->page("/{$code}/contact/sales");

            foreach (['title', 'intro', 'call', 'copy', 'copied', 'open_map', 'find', 'form.title', 'form.intro', 'choose', 'choose_hint', 'direct', 'steps.title', 'steps.choose.title', 'steps.write.text', 'steps.reply.text', 'all', 'form.name', 'form.whatsapp', 'form.mail', 'form.required', 'form.invalid_email', 'form.done', 'compose.greeting', 'compose.subject'] as $key) {
                $this->assertNotSame("pages.contact.{$key}", __("pages.contact.{$key}", [], $code));
            }

            $this->assertStringContainsString(__('pages.contact.form.title', [], $code), $html);
        }
    }

    public function test_a_contact_page_shows_the_description_in_its_language_with_english_as_the_fallback(): void
    {
        WhatsappAgent::query()->where('slug', 'sales')->firstOrFail()->update(['descriptions' => ['en' => 'To register, contact us on WhatsApp below.', 'id' => 'Untuk mendaftar, hubungi WhatsApp di bawah ini.']]);

        $this->assertStringContainsString('To register, contact us on WhatsApp below.', $this->page('/en/contact/sales'));
        $this->assertStringContainsString('Untuk mendaftar, hubungi WhatsApp di bawah ini.', $this->page('/id/contact/sales'));
        $this->assertStringNotContainsString('To register', $this->page('/id/contact/sales'));
        // A language without its own text shows the English one.
        $this->assertStringContainsString('To register, contact us on WhatsApp below.', $this->page('/ja/contact/sales'));
    }

    public function test_a_contact_without_a_description_shows_no_empty_paragraph(): void
    {
        $this->assertStringNotContainsString('data-contact-description', $this->page('/en/contact/sales'));
    }

    public function test_the_description_is_not_on_the_list_of_contacts_and_changes_clear_the_cache(): void
    {
        $agent = WhatsappAgent::query()->where('slug', 'sales')->firstOrFail();
        $agent->update(['descriptions' => ['en' => 'First text']]);

        $this->assertStringContainsString('First text', $this->page('/en/contact/sales'));
        $this->assertStringNotContainsString('First text', $this->page('/en/contact'));

        $agent->update(['descriptions' => ['en' => 'Second text']]);

        $this->assertStringContainsString('Second text', $this->page('/en/contact/sales'));
    }
}
