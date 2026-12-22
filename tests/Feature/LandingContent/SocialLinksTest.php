<?php

declare(strict_types=1);

namespace Tests\Feature\LandingContent;

use App\Livewire\LandingSocialLinks\Editor;
use App\Livewire\LandingSocialLinks\Index;
use App\Models\LandingSocialLink;
use App\Models\User;
use App\Services\Landing\LandingSocialLinks;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\Concerns\SeedsLandingContent;
use Tests\TestCase;

class SocialLinksTest extends TestCase
{
    use RefreshDatabase;
    use SeedsLandingContent;

    private function link(string $platform = 'instagram', string $url = 'https://www.instagram.com/metindo.perkasa/', bool $active = true): LandingSocialLink
    {
        static $position = 0;

        return LandingSocialLink::query()->create(['platform' => $platform, 'url' => $url, 'position' => $position++, 'is_active' => $active]);
    }

    public function test_only_admins_open_the_pages(): void
    {
        $link = $this->link();

        foreach (['/app/landing-social-links', '/app/landing-social-links/create', "/app/landing-social-links/{$link->id}/edit"] as $url) {
            $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
            $this->actingAs(User::factory()->staff()->create())->get($url)->assertForbidden();
            $this->actingAs(User::factory()->customer()->create())->get($url)->assertForbidden();
        }

        auth()->logout();
        $this->get('/app/landing-social-links')->assertRedirect(route('app.login'));
        Livewire::actingAs(User::factory()->staff()->create())->test(Index::class)->assertForbidden();
        Livewire::actingAs(User::factory()->staff()->create())->test(Editor::class)->assertForbidden();
    }

    public function test_admin_adds_and_edits_an_account(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class)
            ->set('form.platform', 'linkedin')
            ->set('form.url', ' https://www.linkedin.com/company/metindo ')
            ->call('save')->assertHasNoErrors()->assertRedirect(route('app.landing-social-links.index'));

        $link = LandingSocialLink::query()->firstOrFail();
        $this->assertSame('linkedin', $link->platform);
        $this->assertSame('https://www.linkedin.com/company/metindo', $link->url);
        $this->assertTrue($link->is_active);

        Livewire::actingAs($admin)->test(Editor::class, ['link' => $link])
            ->assertSet('form.platform', 'linkedin')
            ->set('form.url', 'https://www.linkedin.com/company/metindo-perkasa')
            ->call('save')->assertHasNoErrors();

        $this->assertSame('https://www.linkedin.com/company/metindo-perkasa', $link->refresh()->url);
        $this->assertSame(1, LandingSocialLink::query()->count());
    }

    public function test_the_platform_must_be_known_and_the_link_must_be_https(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class)
            ->set('form.platform', 'myspace')->set('form.url', 'https://example.com')
            ->call('save')->assertHasErrors(['form.platform']);

        foreach (['', 'http://instagram.com/x', 'javascript:alert(1)', 'instagram.com/x', 'https://'.str_repeat('a', 2050).'.com'] as $url) {
            Livewire::actingAs($admin)->test(Editor::class)
                ->set('form.platform', 'instagram')->set('form.url', $url)
                ->call('save')->assertHasErrors(['form.url']);
        }

        $this->assertSame(0, LandingSocialLink::query()->count());
    }

    public function test_the_list_can_move_toggle_and_delete_and_runs_a_fixed_number_of_queries(): void
    {
        $admin = User::factory()->admin()->create();
        $a = $this->link('instagram');
        $b = $this->link('facebook', 'https://www.facebook.com/metindo');
        $c = $this->link('youtube', 'https://www.youtube.com/@metindo');

        $index = Livewire::actingAs($admin)->test(Index::class)->assertSeeText(['Instagram', 'Facebook', 'YouTube']);
        $index->call('move', $c->id, 'up');
        $this->assertSame([$a->id, $c->id, $b->id], $index->viewData('links')->pluck('id')->all());

        $index->call('toggle', $b->id);
        $this->assertFalse($b->refresh()->is_active);
        $this->assertSame(['Instagram', 'YouTube'], array_column(app(LandingSocialLinks::class)->all(), 'name'));

        $index->call('delete', $a->id)->assertSeeText(__('landing_lists.social_links.messages.deleted'));
        $this->assertSame(2, LandingSocialLink::query()->count());

        $count = function () use ($admin): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            Livewire::actingAs($admin)->test(Index::class);

            return count(DB::getQueryLog());
        };
        $few = $count();
        $this->link('tiktok', 'https://www.tiktok.com/@metindo');
        $this->link('x', 'https://x.com/metindo');
        $this->assertSame($few, $count());
    }

    public function test_the_reader_lists_only_active_https_accounts_of_known_platforms_in_order(): void
    {
        $this->link('instagram', 'https://www.instagram.com/metindo.perkasa/');
        $this->link('facebook', 'https://www.facebook.com/metindo', false);
        $this->link('youtube', 'http://www.youtube.com/insecure');
        $this->link('x', 'https://x.com');
        DB::table('landing_social_links')->insert(['platform' => 'myspace', 'url' => 'https://myspace.com/x', 'position' => 99, 'is_active' => true]);
        app(LandingSocialLinks::class)->flush();

        $this->assertSame([
            ['platform' => 'instagram', 'name' => 'Instagram', 'url' => 'https://www.instagram.com/metindo.perkasa/', 'handle' => 'metindo.perkasa'],
            ['platform' => 'x', 'name' => 'X', 'url' => 'https://x.com', 'handle' => 'x.com'],
        ], app(LandingSocialLinks::class)->all());
    }

    public function test_the_contact_page_shows_the_section_only_with_an_active_account_in_every_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $this->get("/{$code}/contact")->assertOk()->assertDontSee('data-social-links', false);
        }

        $this->link('instagram');
        $this->link('facebook', 'https://www.facebook.com/metindo');

        foreach (config('locales.landing') as $code) {
            $response = $this->get("/{$code}/contact")->assertOk()
                ->assertSee('data-social-links', false)
                ->assertSee(trans('pages.contact.social.title', [], $code))
                ->assertSee('href="https://www.facebook.com/metindo" target="_blank" rel="noopener noreferrer"', false);
            $this->assertSame(2, substr_count((string) $response->getContent(), 'rel="noopener noreferrer" class="block text-'));
        }

        LandingSocialLink::query()->update(['is_active' => false]);
        app(LandingSocialLinks::class)->flush();
        $this->get('/en/contact')->assertOk()->assertDontSee('data-social-links', false);
    }

    public function test_the_texts_of_the_section_are_set_for_every_landing_language(): void
    {
        foreach (config('locales.landing') as $code) {
            $this->assertNotSame('pages.contact.social.title', trans('pages.contact.social.title', [], $code));
            $this->assertNotSame('', trans('pages.contact.social.hint', [], $code));
        }
    }
}
