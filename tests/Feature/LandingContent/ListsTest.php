<?php

declare(strict_types=1);

namespace Tests\Feature\LandingContent;

use App\Livewire\LandingMarketplaces\Editor as MarketplaceEditor;
use App\Livewire\LandingMarketplaces\Index as MarketplaceIndex;
use App\Livewire\LandingOffices\Editor as OfficeEditor;
use App\Livewire\LandingOffices\Index as OfficeIndex;
use App\Models\LandingMarketplace;
use App\Models\LandingOffice;
use App\Models\User;
use App\Services\Landing\LandingMarketplaces;
use App\Services\Landing\LandingOffices;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class ListsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function office(string $city, array $attributes = []): LandingOffice
    {
        static $position = 0;

        return LandingOffice::query()->create($attributes + [
            'city' => $city, 'name' => "PT Metindo {$city}", 'descriptions' => ['en' => "{$city} office", 'id' => "Kantor {$city}"],
            'latitude' => -6.2, 'longitude' => 106.8, 'timezone' => 'Asia/Jakarta', 'position' => $position++, 'is_active' => true,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function store(string $name, array $attributes = []): LandingMarketplace
    {
        static $position = 0;

        return LandingMarketplace::query()->create($attributes + [
            'name' => $name, 'url' => 'https://'.strtolower($name).'.example.test/metindo', 'color' => '#112233', 'position' => $position++, 'is_active' => true,
        ]);
    }

    public function test_only_admins_open_the_pages(): void
    {
        $office = $this->office('Bogor');
        $store = $this->store('Blibli');

        foreach (['/app/landing-offices', '/app/landing-offices/create', "/app/landing-offices/{$office->id}/edit", '/app/landing-marketplaces', '/app/landing-marketplaces/create', "/app/landing-marketplaces/{$store->id}/edit"] as $url) {
            $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
            $this->actingAs(User::factory()->staff()->create())->get($url)->assertForbidden();
            $this->actingAs(User::factory()->customer()->create())->get($url)->assertForbidden();
        }

        auth()->logout();
        $this->get('/app/landing-offices')->assertRedirect(route('app.login'));
        Livewire::actingAs(User::factory()->staff()->create())->test(OfficeIndex::class)->assertForbidden();
        Livewire::actingAs(User::factory()->staff()->create())->test(MarketplaceEditor::class)->assertForbidden();
    }

    public function test_admin_adds_and_edits_an_office(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(OfficeEditor::class)
            ->set('form.city', ' Palembang ')
            ->set('form.name', 'PT Metindo Surface Palembang')
            ->set('form.latitude', '-2,9761')
            ->set('form.longitude', '104.7754')
            ->set('form.timezone', 'Asia/Jakarta')
            ->set('form.descriptions.en', 'Palembang · Plating')
            ->set('form.descriptions.zh', '')
            ->call('save')->assertHasNoErrors()->assertRedirect(route('app.landing-offices.index'));

        $office = LandingOffice::query()->firstOrFail();
        $this->assertSame('Palembang', $office->city);
        $this->assertSame(-2.9761, $office->latitude);
        $this->assertSame(['en' => 'Palembang · Plating'], $office->descriptions);
        $this->assertTrue($office->is_active);

        Livewire::actingAs($admin)->test(OfficeEditor::class, ['office' => $office])
            ->assertSet('form.city', 'Palembang')
            ->set('form.name', 'PT Renamed')
            ->call('save')->assertHasNoErrors();

        $this->assertSame(1, LandingOffice::query()->count());
        $this->assertSame('PT Renamed', $office->refresh()->name);
    }

    public function test_an_office_must_be_on_the_map_of_indonesia(): void
    {
        Livewire::actingAs(User::factory()->admin()->create())->test(OfficeEditor::class)
            ->set('form.city', '')
            ->set('form.name', str_repeat('a', 151))
            ->set('form.latitude', '48.85')
            ->set('form.longitude', '2.35')
            ->set('form.timezone', 'Europe/Paris')
            ->set('form.descriptions.en', str_repeat('a', 201))
            ->call('save')
            ->assertHasErrors(['form.city', 'form.name', 'form.latitude', 'form.longitude', 'form.timezone', 'form.descriptions.en']);

        $this->assertSame(0, LandingOffice::query()->count());
    }

    public function test_admin_adds_and_edits_a_store(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(MarketplaceEditor::class)
            ->set('form.name', 'Blibli')
            ->set('form.url', 'https://www.blibli.com/metindo')
            ->set('form.color', '#0095DA')
            ->call('save')->assertHasNoErrors()->assertRedirect(route('app.landing-marketplaces.index'));

        $store = LandingMarketplace::query()->firstOrFail();
        $this->assertSame('#0095da', $store->color);

        Livewire::actingAs($admin)->test(MarketplaceEditor::class, ['store' => $store])
            ->assertSet('form.name', 'Blibli')
            ->set('form.name', 'Blibli Metindo')
            ->call('save')->assertHasNoErrors();

        $this->assertSame('Blibli Metindo', $store->refresh()->name);
    }

    public function test_a_store_needs_an_https_link_and_a_color_code(): void
    {
        Livewire::actingAs(User::factory()->admin()->create())->test(MarketplaceEditor::class)
            ->set('form.name', '')
            ->set('form.url', 'http://shop.example.test')
            ->set('form.color', 'red')
            ->call('save')
            ->assertHasErrors(['form.name', 'form.url', 'form.color']);

        $this->assertSame(0, LandingMarketplace::query()->count());
    }

    public function test_the_list_pages_turn_on_and_off_move_and_delete(): void
    {
        $admin = User::factory()->admin()->create();
        $first = $this->office('Aceh');
        $second = $this->office('Bali');
        $third = $this->office('Cirebon');

        $component = Livewire::actingAs($admin)->test(OfficeIndex::class);
        $this->assertSame(['Aceh', 'Bali', 'Cirebon'], $component->viewData('offices')->pluck('city')->all());

        $component->call('move', $third->id, 'up');
        $this->assertSame(['Aceh', 'Cirebon', 'Bali'], $component->viewData('offices')->pluck('city')->all());

        $component->call('move', $first->id, 'up');
        $this->assertSame(['Aceh', 'Cirebon', 'Bali'], $component->viewData('offices')->pluck('city')->all());

        $component->call('toggle', $second->id);
        $this->assertFalse($second->refresh()->is_active);
        $component->call('toggle', $second->id);
        $this->assertTrue($second->refresh()->is_active);

        $component->call('delete', $first->id)->assertSeeText(__('landing_lists.offices.messages.deleted'));
        $this->assertSame(2, LandingOffice::query()->count());

        $a = $this->store('Alpha');
        $b = $this->store('Beta');

        $stores = Livewire::actingAs($admin)->test(MarketplaceIndex::class);
        $stores->call('move', $a->id, 'down');
        $this->assertSame(['Beta', 'Alpha'], $stores->viewData('stores')->pluck('name')->all());
        $stores->call('toggle', $b->id)->call('delete', $a->id);
        $this->assertSame(1, LandingMarketplace::query()->count());
        $this->assertFalse($b->refresh()->is_active);
    }

    public function test_the_landing_shows_the_configured_offices_and_stores_until_the_admin_adds_one(): void
    {
        $this->get('/en/contact')->assertOk()->assertSee('Medan')->assertSee('PT Metindo Surface Medan');
        $this->get('/en')->assertOk()->assertSee('data-ecommerce-store="shopee"', false);
    }

    public function test_the_landing_shows_the_admin_offices_in_order_with_the_line_of_the_page_language(): void
    {
        $this->office('Bogor');
        $this->office('Depok', ['descriptions' => ['en' => 'Depok office']]);
        $this->office('Medan', ['is_active' => false]);

        foreach (['/id/about', '/id/contact', '/id'] as $path) {
            $html = $this->get($path)->assertOk()->getContent();

            $this->assertStringContainsString('PT Metindo Bogor', (string) $html, $path);
            $this->assertStringNotContainsString('PT Metindo Surface Medan', (string) $html, $path);
        }

        $this->get('/id/about')->assertSee('Kantor Bogor')->assertSee('Depok office')->assertDontSee('Electroplating services');
        $this->get('/ja/about')->assertSee('Bogor office')->assertDontSee('Kantor Bogor');
        $this->assertSame(['Bogor', 'Depok'], array_column(app(LandingOffices::class)->all(), 'city'));
    }

    public function test_turning_every_office_and_store_off_hides_the_lists(): void
    {
        $this->office('Bogor', ['is_active' => false]);
        $this->store('Blibli', ['is_active' => false]);

        $this->get('/en/about')->assertOk()->assertDontSee('data-pin=', false)->assertDontSee('Medan');
        $this->get('/en')->assertOk()->assertDontSee('data-ecommerce-store', false);
        $this->assertSame([], app(LandingOffices::class)->all());
        $this->assertSame([], app(LandingMarketplaces::class)->all());
    }

    public function test_the_landing_shows_the_admin_stores_and_ignores_the_ones_that_are_not_https(): void
    {
        $this->store('Blibli');
        $this->store('Plain', ['url' => 'http://plain.example.test']);
        $this->store('Hidden', ['is_active' => false]);

        $stores = app(LandingMarketplaces::class)->all();

        $this->assertSame(['Blibli'], array_column($stores, 'name'));
        $this->assertSame('blibli.example.test', $stores[0]['host']);
        $this->get('/en')->assertOk()->assertSee('https://blibli.example.test/metindo')->assertDontSee('shopee.co.id');
    }

    public function test_changing_a_list_clears_the_cache(): void
    {
        $office = $this->office('Bogor');
        $this->assertSame(['Bogor'], array_column(app(LandingOffices::class)->all(), 'city'));

        $office->update(['city' => 'Bekasi']);
        $this->assertSame(['Bekasi'], array_column(app(LandingOffices::class)->all(), 'city'));

        $store = $this->store('Blibli');
        $this->assertSame(['Blibli'], array_column(app(LandingMarketplaces::class)->all(), 'name'));

        $store->delete();
        $this->assertSame(['Shopee', 'Lazada', 'Tokopedia'], array_column(app(LandingMarketplaces::class)->all(), 'name'));
    }

    public function test_the_page_query_count_does_not_grow_with_the_rows(): void
    {
        $this->office('Bogor');
        $this->store('Blibli');
        $this->get('/en/about')->assertOk();
        $this->get('/en')->assertOk();

        $this->office('Depok');
        $this->store('Bukalapak');
        DB::enableQueryLog();
        $this->get('/en/about')->assertOk();
        $this->get('/en')->assertOk();
        $few = count(DB::getQueryLog());

        foreach (['Bali', 'Cirebon', 'Solo', 'Tegal'] as $city) {
            $this->office($city);
            $this->store("{$city}Shop");
        }

        DB::flushQueryLog();
        $this->get('/en/about')->assertOk();
        $this->get('/en')->assertOk();

        $this->assertSame($few, count(DB::getQueryLog()));
    }
}
