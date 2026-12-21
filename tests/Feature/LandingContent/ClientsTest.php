<?php

declare(strict_types=1);

namespace Tests\Feature\LandingContent;

use App\Livewire\LandingClients\Editor as ClientEditor;
use App\Livewire\LandingClients\Index as ClientIndex;
use App\Livewire\LandingTestimonials\Editor as TestimonialEditor;
use App\Livewire\LandingTestimonials\Index as TestimonialIndex;
use App\Models\LandingClient;
use App\Models\LandingTestimonial;
use App\Models\User;
use App\Services\Landing\LandingClients;
use App\Services\Landing\LandingTestimonials;
use Database\Seeders\LandingContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ClientsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function logo(string $name, string $kind = 'client', array $attributes = []): LandingClient
    {
        static $position = 0;

        Storage::disk('public')->put("landing/logos/{$name}.webp", 'x');

        return LandingClient::query()->create($attributes + ['kind' => $kind, 'name' => $name, 'logo_path' => "landing/logos/{$name}.webp", 'position' => $position++, 'is_active' => true]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function testimonial(string $name, string $kind = 'client', array $attributes = []): LandingTestimonial
    {
        static $position = 0;

        return LandingTestimonial::query()->create($attributes + [
            'kind' => $kind, 'name' => $name, 'quotes' => ['en' => "{$name} says hello", 'id' => "{$name} menyapa"], 'roles' => ['en' => 'Buyer'], 'position' => $position++, 'is_active' => true,
        ]);
    }

    private function clientsTestimonialName(): ?string
    {
        return app(LandingTestimonials::class)->all()['clients']['name'] ?? null;
    }

    /**
     * The texts of the landing only, so the logos and testimonials of a test are the only ones.
     */
    private function seedTexts(): void
    {
        config(['landing.contact' => ['email' => 'info@example.test', 'address' => 'Address', 'hours' => 'Hours'], 'landing.intro_video_id' => 'dQw4w9WgXcQ']);
        app(LandingContentSeeder::class)->seedTexts(false);
    }

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_only_admins_open_the_pages(): void
    {
        $client = $this->logo('acme');
        $testimonial = $this->testimonial('Dewi');

        foreach (['/app/landing-clients', '/app/landing-clients/create', "/app/landing-clients/{$client->id}/edit", '/app/landing-partners', '/app/landing-partners/create', '/app/landing-testimonials', '/app/landing-testimonials/create', "/app/landing-testimonials/{$testimonial->id}/edit"] as $url) {
            $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
            $this->actingAs(User::factory()->staff()->create())->get($url)->assertForbidden();
            $this->actingAs(User::factory()->customer()->create())->get($url)->assertForbidden();
        }

        auth()->logout();
        $this->get('/app/landing-clients')->assertRedirect(route('app.login'));
        Livewire::actingAs(User::factory()->staff()->create())->test(ClientIndex::class, ['kind' => 'client'])->assertForbidden();
        Livewire::actingAs(User::factory()->staff()->create())->test(TestimonialEditor::class)->assertForbidden();
    }

    public function test_a_client_of_the_other_kind_is_a_404(): void
    {
        $partner = $this->logo('pieco', 'partner');

        $this->actingAs(User::factory()->admin()->create())->get("/app/landing-clients/{$partner->id}/edit")->assertNotFound();
        $this->actingAs(User::factory()->admin()->create())->get("/app/landing-partners/{$partner->id}/edit")->assertOk();
    }

    public function test_admin_adds_a_client_with_a_logo_that_is_stored_as_webp_and_edits_it(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(ClientEditor::class, ['kind' => 'client'])
            ->set('form.name', ' Astemo ')
            ->set('form.logo', UploadedFile::fake()->image('Astemo Logo.png', 900, 400))
            ->call('save')->assertHasNoErrors()->assertRedirect(route('app.landing-clients.index'));

        $client = LandingClient::query()->firstOrFail();
        $this->assertSame('Astemo', $client->name);
        $this->assertSame('client', $client->kind);
        $this->assertMatchesRegularExpression('#^landing/logos/[A-Za-z0-9]{40}\.webp$#', $client->logo_path);
        Storage::disk('public')->assertExists($client->logo_path);
        $old = $client->logo_path;

        Livewire::actingAs($admin)->test(ClientEditor::class, ['kind' => 'client', 'client' => $client])
            ->assertSet('form.name', 'Astemo')
            ->set('form.name', 'Astemo Indonesia')
            ->call('save')->assertHasNoErrors();

        $this->assertSame($old, $client->refresh()->logo_path);

        Livewire::actingAs($admin)->test(ClientEditor::class, ['kind' => 'client', 'client' => $client])
            ->set('form.logo', UploadedFile::fake()->image('new.jpg', 300, 300))
            ->call('save')->assertHasNoErrors();

        $client->refresh();
        $this->assertNotSame($old, $client->logo_path);
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($client->logo_path);
        $this->assertSame(1, LandingClient::query()->count());
    }

    public function test_a_logo_is_required_for_a_new_client_and_must_be_a_small_image(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(ClientEditor::class, ['kind' => 'client'])
            ->set('form.name', 'Acme')
            ->call('save')->assertHasErrors(['form.logo' => 'required']);

        Livewire::actingAs($admin)->test(ClientEditor::class, ['kind' => 'client'])
            ->set('form.name', '')
            ->set('form.logo', UploadedFile::fake()->create('doc.pdf', 10, 'application/pdf'))
            ->call('save')->assertHasErrors(['form.name', 'form.logo']);

        Livewire::actingAs($admin)->test(ClientEditor::class, ['kind' => 'client'])
            ->set('form.name', 'Acme')
            ->set('form.logo', UploadedFile::fake()->image('big.png', 100, 100)->size(3000))
            ->call('save')->assertHasErrors(['form.logo']);

        $this->assertSame(0, LandingClient::query()->count());
    }

    public function test_deleting_a_client_deletes_its_logo_file_and_the_order_is_kept_within_a_kind(): void
    {
        $admin = User::factory()->admin()->create();
        $a = $this->logo('a-client');
        $partner = $this->logo('p-partner', 'partner');
        $b = $this->logo('b-client');

        $index = Livewire::actingAs($admin)->test(ClientIndex::class, ['kind' => 'client']);
        $this->assertSame(['a-client', 'b-client'], $index->viewData('clients')->pluck('name')->all());

        $index->call('move', $b->id, 'up');
        $this->assertSame(['b-client', 'a-client'], $index->viewData('clients')->pluck('name')->all());
        $this->assertSame(['p-partner'], Livewire::actingAs($admin)->test(ClientIndex::class, ['kind' => 'partner'])->viewData('clients')->pluck('name')->all());

        $index->call('toggle', $a->id);
        $this->assertFalse($a->refresh()->is_active);

        $path = $a->logo_path;
        $index->call('delete', $a->id)->assertSeeText(__('landing_lists.clients.messages.deleted'));
        Storage::disk('public')->assertMissing($path);
        Storage::disk('public')->assertExists($partner->logo_path);
        $this->assertSame(2, LandingClient::query()->count());
    }

    public function test_the_landing_shows_no_logos_until_the_admin_adds_one_of_that_kind(): void
    {
        $this->assertCount(0, app(LandingClients::class)->slides());

        $this->logo('only-client');

        $this->assertSame(['clients'], array_column(app(LandingClients::class)->slides(), 'key'));
        $this->assertSame(['only-client'], array_column(array_merge(...array_column(app(LandingClients::class)->slides(), 'items')), 'name'));
    }

    public function test_the_landing_shows_the_active_admin_logos_in_order_nine_to_a_slide(): void
    {
        foreach (range(1, 11) as $number) {
            $this->logo(sprintf('client-%02d', $number), 'client', ['is_active' => $number !== 3]);
        }

        $this->logo('partner-one', 'partner');

        $slides = app(LandingClients::class)->slides();

        $this->assertSame(['clients', 'clients', 'partners'], array_column($slides, 'key'));
        $this->assertCount(9, $slides[0]['items']);
        $this->assertSame(['client-11'], array_column($slides[1]['items'], 'name'));
        $this->assertNotContains('client-03', array_column($slides[0]['items'], 'name'));

        $this->get('/en')->assertOk()->assertSee('/storage/landing/logos/client-01.webp', false)->assertSee('alt="partner-one"', false)->assertDontSee('astemo.webp', false);
    }

    public function test_turning_every_logo_of_a_kind_off_hides_that_slide_without_the_folder_fallback(): void
    {
        $this->logo('c1', 'client', ['is_active' => false]);
        $this->logo('p1', 'partner', ['is_active' => false]);

        $this->assertSame([], app(LandingClients::class)->slides());
        $this->get('/en')->assertOk()->assertDontSee('data-clients-slide', false);
    }

    public function test_admin_adds_and_edits_a_testimonial(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(TestimonialEditor::class)
            ->set('form.kind', 'partner')
            ->set('form.name', ' Budi ')
            ->set('form.quotes.en', 'Great chemicals')
            ->set('form.quotes.ja', 'すばらしい')
            ->set('form.roles.en', 'Owner')
            ->call('save')->assertHasNoErrors()->assertRedirect(route('app.landing-testimonials.index'));

        $testimonial = LandingTestimonial::query()->firstOrFail();
        $this->assertSame('Budi', $testimonial->name);
        $this->assertSame('partner', $testimonial->kind);
        $this->assertSame(['en' => 'Great chemicals', 'ja' => 'すばらしい'], $testimonial->quotes);
        $this->assertSame(['en' => 'Owner'], $testimonial->roles);

        Livewire::actingAs($admin)->test(TestimonialEditor::class, ['testimonial' => $testimonial])
            ->assertSet('form.name', 'Budi')
            ->assertSet('form.quotes.ja', 'すばらしい')
            ->set('form.quotes.ja', '')
            ->call('save')->assertHasNoErrors();

        $this->assertSame(['en' => 'Great chemicals'], $testimonial->refresh()->quotes);
        $this->assertSame(1, LandingTestimonial::query()->count());
    }

    public function test_a_testimonial_needs_an_english_quote_a_known_kind_and_short_texts(): void
    {
        Livewire::actingAs(User::factory()->admin()->create())->test(TestimonialEditor::class)
            ->set('form.kind', 'other')
            ->set('form.name', '')
            ->set('form.quotes.id', str_repeat('a', 501))
            ->set('form.roles.id', str_repeat('a', 101))
            ->call('save')
            ->assertHasErrors(['form.kind', 'form.name', 'form.quotes.en', 'form.quotes.id', 'form.roles.id']);

        $this->assertSame(0, LandingTestimonial::query()->count());
    }

    public function test_the_testimonial_list_moves_within_the_kind_turns_off_and_deletes(): void
    {
        $admin = User::factory()->admin()->create();
        $a = $this->testimonial('Ann');
        $this->testimonial('Pat', 'partner');
        $b = $this->testimonial('Bo');

        $index = Livewire::actingAs($admin)->test(TestimonialIndex::class);
        $index->call('move', $b->id, 'up');

        $this->assertSame(['Bo', 'Ann'], LandingTestimonial::query()->where('kind', 'client')->orderBy('position')->pluck('name')->all());

        $index->call('toggle', $a->id)->call('delete', $b->id);
        $this->assertFalse($a->refresh()->is_active);
        $this->assertSame(2, LandingTestimonial::query()->count());
    }

    public function test_the_landing_shows_no_testimonial_until_the_admin_adds_one_of_that_kind(): void
    {
        $this->seedTexts();
        $this->logo('c1');
        $this->logo('p1', 'partner');
        $this->get('/en')->assertOk()->assertDontSee('data-clients-testimonial', false)->assertDontSee('Sample Customer');

        $this->testimonial('Dewi', 'client');

        $this->get('/en')->assertOk()->assertSee('Dewi says hello')->assertSee('Dewi')->assertDontSee('Sample Partner');
    }

    public function test_the_testimonial_follows_the_language_then_english_and_only_the_first_active_one_shows(): void
    {
        $this->seedTexts();
        $this->logo('c1');
        $this->logo('p1', 'partner');
        $this->testimonial('Off', 'client', ['is_active' => false]);
        $this->testimonial('Dewi', 'client');
        $this->testimonial('Second', 'client');

        $this->get('/id')->assertOk()->assertSee('Dewi menyapa')->assertDontSee('Second menyapa')->assertDontSee('Off menyapa');
        $this->get('/ja')->assertOk()->assertDontSee('Dewi says hello');
        app()->setLocale('en');
        $this->assertSame('Dewi', $this->clientsTestimonialName());
    }

    public function test_with_no_active_testimonial_the_logos_take_the_whole_width(): void
    {
        $this->testimonial('Off', 'client', ['is_active' => false]);
        $this->testimonial('Off too', 'partner', ['is_active' => false]);

        $this->assertNull(app(LandingTestimonials::class)->all()['clients']);

        $this->get('/en')->assertOk()->assertDontSee('data-clients-testimonial', false)->assertDontSee('Sample Customer');
    }

    public function test_one_group_without_a_testimonial_keeps_an_empty_place_so_the_slides_stay_in_step(): void
    {
        $this->testimonial('Dewi', 'client');
        $this->testimonial('Off', 'partner', ['is_active' => false]);

        $html = (string) $this->get('/en')->assertOk()->getContent();

        $this->assertSame(substr_count($html, 'data-clients-slide '), substr_count($html, 'data-clients-testimonial'));
    }

    public function test_changing_a_logo_or_a_testimonial_clears_the_cache(): void
    {
        $client = $this->logo('first');
        $this->assertSame(['first'], array_column(app(LandingClients::class)->slides()[0]['items'], 'name'));

        $client->update(['name' => 'renamed']);
        $this->assertSame(['renamed'], array_column(app(LandingClients::class)->slides()[0]['items'], 'name'));

        $testimonial = $this->testimonial('Dewi');
        $this->assertSame('Dewi', $this->clientsTestimonialName());

        $testimonial->update(['name' => 'Rani']);
        $this->assertSame('Rani', $this->clientsTestimonialName());
    }

    public function test_the_page_query_count_does_not_grow_with_the_rows(): void
    {
        $this->logo('c1');
        $this->logo('p1', 'partner');
        $this->testimonial('Dewi');
        $this->get('/en')->assertOk();

        $this->logo('c2');
        $this->testimonial('Rani', 'partner');
        DB::enableQueryLog();
        $this->get('/en')->assertOk();
        $few = count(DB::getQueryLog());

        foreach (range(3, 8) as $number) {
            $this->logo("c{$number}");
            $this->logo("p{$number}", 'partner');
            $this->testimonial("Person {$number}", 'partner');
        }

        DB::flushQueryLog();
        $this->get('/en')->assertOk();

        $this->assertSame($few, count(DB::getQueryLog()));
    }
}
