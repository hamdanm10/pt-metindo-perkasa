<?php

declare(strict_types=1);

namespace Tests\Feature\ProcessAnimations;

use App\Enums\StepAnimation;
use App\Livewire\ProcessAnimations\Editor;
use App\Livewire\ProcessAnimations\Index;
use App\Models\Process;
use App\Models\ProcessCategory;
use App\Models\StepAnimationDescription;
use App\Models\User;
use App\Services\Landing\LandingProcesses;
use App\Services\Processes\StepAnimationDescriptions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class DescriptionsTest extends TestCase
{
    use RefreshDatabase;

    private function descriptionOf(StepAnimation $animation, string $locale): ?string
    {
        return StepAnimationDescription::query()->where('animation', $animation->value)->where('locale', $locale)->value('description');
    }

    private function textOf(StepAnimation $animation, string $locale): string
    {
        return (string) $this->descriptionOf($animation, $locale);
    }

    /**
     * An active process with one step using the animation, and the step's own description when given.
     */
    private function processWithStep(?StepAnimation $animation, ?string $own = null): string
    {
        $category = ProcessCategory::factory()->create(['slug' => 'cat', 'is_active' => true]);
        $process = Process::factory()->create(['process_category_id' => $category->id, 'slug' => 'flow', 'is_active' => true]);
        $step = $process->steps()->create(['name' => 'Step', 'animation' => $animation?->value, 'position' => 0]);

        if ($own !== null) {
            $step->translations()->create(['locale' => 'en', 'description' => $own]);
        }

        app(LandingProcesses::class)->flush();

        return 'flow';
    }

    public function test_every_station_starts_with_a_description_in_all_five_landing_languages(): void
    {
        foreach (StepAnimation::cases() as $animation) {
            foreach (config('locales.landing') as $locale) {
                $this->assertNotEmpty($this->descriptionOf($animation, $locale), "{$animation->value} has no {$locale} text.");
            }
        }

        $this->assertSame(32 * 5, StepAnimationDescription::query()->count());
    }

    public function test_every_station_starts_with_its_title_in_the_two_dashboard_languages(): void
    {
        foreach (StepAnimation::cases() as $animation) {
            foreach (['en', 'id'] as $locale) {
                $this->assertSame(__('processes.animations.'.$animation->value, [], $locale), StepAnimationDescription::query()->where('animation', $animation->value)->where('locale', $locale)->value('title'));
            }
        }
    }

    public function test_admin_edits_the_title_and_the_list_the_form_and_the_dropdown_use_it(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['animation' => 'drying'])
            ->assertSet('form.titles.en', 'Drying')
            ->set('form.titles.en', '  Oven drying  ')
            ->set('form.titles.id', '')
            ->call('save')->assertHasNoErrors();

        $titles = app(StepAnimationDescriptions::class);
        $this->assertSame('Oven drying', $titles->titles('en')['drying']);
        $this->assertSame('Oven drying', $titles->titles('id')['drying'], 'Indonesian falls back to the English title.');
        $this->assertSame('Spin dryer', $titles->titles('en')['spin_dry']);

        Livewire::actingAs($admin)->test(Index::class)->assertSeeText('Oven drying');
        Livewire::actingAs($admin)->test(Editor::class, ['animation' => 'drying'])->assertSet('form.titles.en', 'Oven drying')->assertSee('Oven drying');

        $slug = $this->processWithStep(StepAnimation::Drying);
        $process = Process::query()->where('slug', $slug)->firstOrFail();
        $this->actingAs($admin)->get("/app/processes/{$process->id}/edit")->assertOk()->assertSee('Oven drying');
    }

    public function test_the_english_title_is_required_and_titles_are_limited(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['animation' => 'drying'])
            ->set('form.titles.en', '')
            ->call('save')->assertHasErrors(['form.titles.en' => 'required']);

        Livewire::actingAs($admin)->test(Editor::class, ['animation' => 'drying'])
            ->set('form.titles.id', str_repeat('a', 101))
            ->call('save')->assertHasErrors(['form.titles.id' => 'max']);

        $this->assertSame('Drying', app(StepAnimationDescriptions::class)->titles('en')['drying']);
    }

    public function test_a_language_with_a_title_but_no_description_keeps_its_row_and_shows_the_english_description(): void
    {
        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['animation' => 'drying'])
            ->set('form.descriptions.id', '')
            ->call('save')->assertHasNoErrors();

        $row = StepAnimationDescription::query()->where('animation', 'drying')->where('locale', 'id')->firstOrFail();
        $this->assertSame('Pengeringan', $row->title);
        $this->assertNull($row->description);
        $this->assertSame($this->textOf(StepAnimation::Drying, 'en'), app(StepAnimationDescriptions::class)->forLocale('id')['drying']);
    }

    public function test_only_admins_open_the_pages(): void
    {
        foreach (['/app/process-animations', '/app/process-animations/loading/edit'] as $url) {
            $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
            $this->actingAs(User::factory()->staff()->create())->get($url)->assertForbidden();
            $this->actingAs(User::factory()->customer()->create())->get($url)->assertForbidden();
        }

        auth()->logout();
        $this->get('/app/process-animations')->assertRedirect(route('app.login'));
        Livewire::actingAs(User::factory()->staff()->create())->test(Index::class)->assertForbidden();
        Livewire::actingAs(User::factory()->staff()->create())->test(Editor::class, ['animation' => 'loading'])->assertForbidden();
    }

    public function test_an_unknown_animation_is_a_404(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get('/app/process-animations/nope/edit')->assertNotFound();
    }

    public function test_the_list_shows_every_station_with_its_languages_and_a_fixed_number_of_queries(): void
    {
        $admin = User::factory()->admin()->create();
        $count = function () use ($admin): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            Livewire::actingAs($admin)->test(Index::class);

            return count(DB::getQueryLog());
        };

        $component = Livewire::actingAs($admin)->test(Index::class);
        $this->assertCount(32, $component->viewData('animations'));
        $component->assertSeeText($this->textOf(StepAnimation::SoakClean, 'en'));

        $before = $count();
        StepAnimationDescription::query()->where('locale', 'ja')->delete();
        $this->assertSame($before, $count());
    }

    public function test_admin_edits_a_description_and_cleared_languages_are_removed(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['animation' => 'soak_clean'])
            ->assertSet('form.descriptions.en', $this->descriptionOf(StepAnimation::SoakClean, 'en'))
            ->set('form.descriptions.en', '  A new English line  ')
            ->set('form.descriptions.id', 'Kalimat baru')
            ->set('form.descriptions.zh', '')
            ->call('save')->assertHasNoErrors()->assertRedirect(route('app.process-animations.index'));

        $this->assertSame('A new English line', $this->descriptionOf(StepAnimation::SoakClean, 'en'));
        $this->assertSame('Kalimat baru', $this->descriptionOf(StepAnimation::SoakClean, 'id'));
        $this->assertNull($this->descriptionOf(StepAnimation::SoakClean, 'zh'));
        $this->assertNotNull($this->descriptionOf(StepAnimation::SoakClean, 'ar'));
        $this->assertNotNull($this->descriptionOf(StepAnimation::Drying, 'en'));
    }

    public function test_the_english_description_is_required_and_every_text_is_limited(): void
    {
        $admin = User::factory()->admin()->create();

        Livewire::actingAs($admin)->test(Editor::class, ['animation' => 'drying'])
            ->set('form.descriptions.en', '')
            ->call('save')->assertHasErrors(['form.descriptions.en' => 'required']);

        Livewire::actingAs($admin)->test(Editor::class, ['animation' => 'drying'])
            ->set('form.descriptions.id', str_repeat('a', 201))
            ->call('save')->assertHasErrors(['form.descriptions.id' => 'max']);

        $this->assertNotEmpty($this->descriptionOf(StepAnimation::Drying, 'en'));
    }

    public function test_the_reader_falls_back_to_english_for_a_language_without_a_text(): void
    {
        StepAnimationDescription::query()->where('animation', 'drying')->where('locale', 'ja')->delete();

        $this->assertSame($this->descriptionOf(StepAnimation::Drying, 'en'), app(StepAnimationDescriptions::class)->forLocale('ja')['drying']);
        $this->assertSame($this->descriptionOf(StepAnimation::Drying, 'id'), app(StepAnimationDescriptions::class)->forLocale('id')['drying']);
    }

    public function test_a_step_without_its_own_description_shows_the_one_of_its_animation(): void
    {
        $slug = $this->processWithStep(StepAnimation::Drying);

        $this->get("/en/process/{$slug}")->assertOk()->assertSee($this->textOf(StepAnimation::Drying, 'en'));
        $this->get("/id/process/{$slug}")->assertOk()->assertSee($this->textOf(StepAnimation::Drying, 'id'));
    }

    public function test_the_own_description_of_a_step_wins_over_the_one_of_its_animation(): void
    {
        $slug = $this->processWithStep(StepAnimation::Drying, 'Our own words');

        $this->get("/en/process/{$slug}")->assertOk()->assertSee('Our own words')->assertDontSee($this->textOf(StepAnimation::Drying, 'en'));
    }

    public function test_a_step_without_an_animation_shows_no_description(): void
    {
        $slug = $this->processWithStep(null);

        $html = (string) $this->get("/en/process/{$slug}")->assertOk()->getContent();

        foreach (StepAnimationDescription::query()->where('locale', 'en')->pluck('description') as $text) {
            $this->assertStringNotContainsString(e($text), $html);
        }
    }

    public function test_saving_clears_the_cached_processes_so_the_landing_shows_the_new_text(): void
    {
        $slug = $this->processWithStep(StepAnimation::Drying);
        $this->get("/en/process/{$slug}")->assertOk();

        Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['animation' => 'drying'])
            ->set('form.descriptions.en', 'Fresh sentence from the admin')
            ->call('save')->assertHasNoErrors();

        $this->get("/en/process/{$slug}")->assertOk()->assertSee('Fresh sentence from the admin');
    }

    public function test_the_process_form_shows_the_description_of_the_chosen_animation(): void
    {
        $slug = $this->processWithStep(StepAnimation::Drying);
        $process = Process::query()->where('slug', $slug)->firstOrFail();

        $this->actingAs(User::factory()->admin()->create())->get("/app/processes/{$process->id}/edit")->assertOk()
            ->assertSee($this->textOf(StepAnimation::Drying, 'en'));
    }

    public function test_the_dashboard_menu_lists_the_page_for_admins_only(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get(route('app.dashboard'))->assertOk()->assertSee(route('app.process-animations.index'), false);
        $this->actingAs(User::factory()->staff()->create())->get(route('app.dashboard'))->assertOk()->assertDontSee(route('app.process-animations.index'), false);
    }
}
