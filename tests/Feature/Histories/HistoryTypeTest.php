<?php

declare(strict_types=1);

namespace Tests\Feature\Histories;

use App\Livewire\HistoryTypes\Editor;
use App\Livewire\HistoryTypes\Index;
use App\Livewire\Lookup;
use App\Models\History;
use App\Models\HistoryType;
use App\Models\User;
use App\Services\Dashboard\DashboardMenu;
use App\Services\Lookup\LookupSearch;
use Database\Seeders\HistoryTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class HistoryTypeTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    public function test_only_the_admin_reaches_the_pages(): void
    {
        $type = HistoryType::factory()->create();
        $urls = ['/app/history-types', '/app/history-types/create', "/app/history-types/{$type->id}/edit"];

        foreach ($urls as $url) {
            $this->get($url)->assertRedirect(route('app.login'));
        }

        foreach ($urls as $url) {
            $this->actingAs(User::factory()->staff()->create())->get($url)->assertForbidden();
            $this->actingAs(User::factory()->customer()->create())->get($url)->assertForbidden();
            $this->actingAs(User::factory()->distributor()->create())->get($url)->assertForbidden();
            $this->actingAs($this->admin())->get($url)->assertOk();
        }
    }

    public function test_staff_cannot_use_the_components(): void
    {
        $staff = User::factory()->staff()->create();
        $type = HistoryType::factory()->create();

        Livewire::actingAs($staff)->test(Index::class)->assertForbidden();
        Livewire::actingAs($staff)->test(Editor::class)->assertForbidden();
        Livewire::actingAs($staff)->test(Editor::class, ['type' => $type])->assertForbidden();
    }

    public function test_a_type_is_added_last_with_a_key_from_the_english_name(): void
    {
        HistoryType::factory()->create(['position' => 4]);

        Livewire::actingAs($this->admin())->test(Editor::class)
            ->set('form.nameEn', '  Customer complaint ')
            ->set('form.nameId', ' Keluhan customer ')
            ->call('save')
            ->assertHasNoErrors()
            ->assertRedirect(route('app.history-types.index'));

        $type = HistoryType::query()->where('key', 'customer_complaint')->firstOrFail();

        $this->assertSame(['en' => 'Customer complaint', 'id' => 'Keluhan customer'], $type->names);
        $this->assertSame(5, $type->position);
    }

    public function test_the_indonesian_name_is_optional_and_a_key_that_is_taken_gets_a_suffix(): void
    {
        $admin = $this->admin();

        foreach (['Other', 'Other'] as $name) {
            Livewire::actingAs($admin)->test(Editor::class)->set('form.nameEn', $name)->call('save')->assertHasNoErrors();
        }

        $this->assertSame(['other', 'other_2'], HistoryType::query()->orderBy('id')->pluck('key')->all());
        $this->assertSame(['en' => 'Other'], HistoryType::query()->firstOrFail()->names);
        $this->assertSame('Other', HistoryType::query()->firstOrFail()->label());
    }

    public function test_a_name_without_latin_letters_gets_the_default_key(): void
    {
        Livewire::actingAs($this->admin())->test(Editor::class)->set('form.nameEn', '访问')->call('save')->assertHasNoErrors();

        $this->assertSame('type', HistoryType::query()->firstOrFail()->key);
    }

    public function test_the_english_name_is_required_and_the_names_have_a_length_limit(): void
    {
        $component = Livewire::actingAs($this->admin())->test(Editor::class);

        $component->set('form.nameEn', '')->call('save')->assertHasErrors(['form.nameEn']);
        $component->set('form.nameEn', str_repeat('a', 101))->call('save')->assertHasErrors(['form.nameEn']);
        $component->set('form.nameEn', 'Fine')->set('form.nameId', str_repeat('a', 101))->call('save')->assertHasErrors(['form.nameId']);

        $this->assertSame(0, HistoryType::query()->count());
    }

    public function test_editing_changes_the_names_but_keeps_the_key_and_the_records(): void
    {
        $type = HistoryType::factory()->create(['key' => 'visit', 'names' => ['en' => 'Visit', 'id' => 'Kunjungan']]);
        $history = History::factory()->create(['history_type_id' => $type->id]);

        Livewire::actingAs($this->admin())->test(Editor::class, ['type' => $type])
            ->assertSet('form.nameEn', 'Visit')
            ->assertSet('form.nameId', 'Kunjungan')
            ->set('form.nameEn', 'Site visit')
            ->set('form.nameId', '')
            ->call('save')->assertHasNoErrors();

        $type->refresh();
        $this->assertSame('visit', $type->key);
        $this->assertSame(['en' => 'Site visit'], $type->names);
        $this->assertSame($type->id, $history->refresh()->history_type_id);
    }

    public function test_types_move_up_and_down(): void
    {
        $admin = $this->admin();
        $a = HistoryType::factory()->create(['position' => 1]);
        $b = HistoryType::factory()->create(['position' => 1]);
        $c = HistoryType::factory()->create(['position' => 7]);

        $order = fn (): array => HistoryType::query()->orderBy('position')->orderBy('id')->pluck('id')->all();

        $this->assertSame([$a->id, $b->id, $c->id], $order());

        Livewire::actingAs($admin)->test(Index::class)->call('move', $c->id, 'up');
        $this->assertSame([$a->id, $c->id, $b->id], $order());

        Livewire::actingAs($admin)->test(Index::class)->call('move', $a->id, 'down')->call('move', $a->id, 'down');
        $this->assertSame([$c->id, $b->id, $a->id], $order());

        // The first one cannot go higher.
        $before = $order();
        Livewire::actingAs($admin)->test(Index::class)->call('move', $c->id, 'up');
        $this->assertSame($before, $order());
    }

    public function test_an_unused_type_is_deleted_and_a_used_one_is_kept(): void
    {
        $admin = $this->admin();
        $unused = HistoryType::factory()->create();
        $used = HistoryType::factory()->create();
        History::factory()->create(['history_type_id' => $used->id]);

        Livewire::actingAs($admin)->test(Index::class)->call('delete', $used->id)
            ->assertHasErrors(['active'])
            ->assertSeeText(__('history_types.messages.in_use'));
        $this->assertModelExists($used);

        Livewire::actingAs($admin)->test(Index::class)->call('delete', $unused->id)->assertHasNoErrors();
        $this->assertModelMissing($unused);
    }

    public function test_the_list_shows_both_names_and_how_many_records_use_each_type_with_a_fixed_query_count(): void
    {
        $admin = $this->admin();
        $type = HistoryType::factory()->create(['names' => ['en' => 'Visit', 'id' => 'Kunjungan']]);
        History::factory()->count(3)->create(['history_type_id' => $type->id]);

        Livewire::actingAs($admin)->test(Index::class)->assertSeeText('Visit')->assertSeeText('Kunjungan')->assertSeeText('3');

        HistoryType::factory()->count(2)->create();
        DB::enableQueryLog();
        Livewire::actingAs($admin)->test(Index::class);
        $few = count(DB::getQueryLog());

        HistoryType::factory()->count(8)->create();
        DB::flushQueryLog();
        Livewire::actingAs($admin)->test(Index::class);

        $this->assertSame($few, count(DB::getQueryLog()));
    }

    public function test_a_type_the_admin_adds_is_offered_by_the_search_dropdown_in_its_order(): void
    {
        $this->seed(HistoryTypeSeeder::class);
        $admin = $this->admin();

        Livewire::actingAs($admin)->test(Editor::class)->set('form.nameEn', 'Complaint')->set('form.nameId', 'Keluhan')->call('save')->assertHasNoErrors();

        $labels = array_column(app(LookupSearch::class)->search('history_type', '')['items'], 'label');
        $this->assertSame(['Visit', 'Product shortcoming', 'Other', 'Complaint'], $labels);

        Livewire::actingAs($admin)->test(Lookup::class, ['source' => 'history_type'])->call('openPanel')
            ->assertSeeInOrder(['Visit', 'Product shortcoming', 'Other', 'Complaint']);
    }

    public function test_the_dropdown_searches_both_names_and_shows_the_name_of_the_language(): void
    {
        $this->seed(HistoryTypeSeeder::class);
        $lookup = app(LookupSearch::class);

        $this->assertSame(['Product shortcoming'], array_column($lookup->search('history_type', 'short')['items'], 'label'));
        $this->assertSame(['Product shortcoming'], array_column($lookup->search('history_type', 'kekurangan')['items'], 'label'));
        $this->assertSame([], $lookup->search('history_type', 'zzz')['items']);

        app()->setLocale('id');
        $this->assertSame(['Kunjungan', 'Kekurangan produk', 'Lainnya'], array_column($lookup->search('history_type', '')['items'], 'label'));

        $visit = HistoryType::query()->where('key', 'visit')->firstOrFail();
        $this->assertSame('Kunjungan', $lookup->label('history_type', $visit->id));
        $this->assertNull($lookup->label('history_type', 999999));
    }

    public function test_every_signed_in_role_can_use_the_type_dropdown(): void
    {
        $this->seed(HistoryTypeSeeder::class);

        foreach (['admin', 'staff', 'customer', 'distributor'] as $role) {
            Livewire::actingAs(User::factory()->{$role}()->create())->test(Lookup::class, ['source' => 'history_type'])->assertOk();
        }
    }

    public function test_the_menu_shows_the_page_to_the_admin_only_and_the_texts_exist_in_both_languages(): void
    {
        $menu = new DashboardMenu;

        $this->assertContains('app.history-types.index', array_column($menu->forUser($this->admin()), 'route'));

        foreach (['staff', 'customer', 'distributor'] as $role) {
            $this->assertNotContains('app.history-types.index', array_column($menu->forUser(User::factory()->{$role}()->create()), 'route'));
        }

        $en = require lang_path('en/history_types.php');
        $id = require lang_path('id/history_types.php');

        $this->assertSame(array_keys($en), array_keys($id));

        foreach (['fields', 'hints', 'messages'] as $group) {
            $this->assertSame(array_keys($en[$group]), array_keys($id[$group]));
        }

        $this->assertArrayHasKey('history_types', (require lang_path('en/dashboard.php'))['nav']);
        $this->assertArrayHasKey('history_types', (require lang_path('id/dashboard.php'))['nav']);
    }
}
