<?php

declare(strict_types=1);

namespace Tests\Feature\Processes;

use App\Livewire\Processes\Editor;
use App\Models\Process;
use App\Models\ProcessCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Component;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class ProcessFormSectionsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return Testable<Component>
     */
    private function editor(?Process $process = null): Testable
    {
        return Livewire::actingAs(User::factory()->admin()->create())->test(Editor::class, ['process' => $process]);
    }

    public function test_next_checks_only_the_section_being_left(): void
    {
        $category = ProcessCategory::factory()->create();

        $this->editor()
            ->assertSet('section', 1)
            ->call('nextSection')
            ->assertSet('section', 1)
            ->assertHasErrors(['form.name', 'form.processCategoryId'])
            ->assertHasNoErrors(['form.descriptions'])
            ->set('form.name', 'Nickel')
            ->set('form.processCategoryId', (string) $category->id)
            ->call('nextSection')
            ->assertSet('section', 2)
            ->assertHasNoErrors();
    }

    public function test_a_corrected_field_loses_its_message(): void
    {
        $this->editor()
            ->call('nextSection')
            ->assertHasErrors(['form.name'])
            ->set('form.name', 'Nickel')
            ->assertHasNoErrors(['form.name']);
    }

    public function test_back_and_jumping_stay_within_the_sections(): void
    {
        $this->editor()
            ->call('previousSection')->assertSet('section', 1)
            ->call('goToSection', 99)->assertSet('section', 5)
            ->call('goToSection', 3)->assertSet('section', 3)
            ->assertDispatched('form-section-changed');
    }

    public function test_a_new_step_is_unfolded_and_stays_so_when_moved(): void
    {
        $this->editor()
            ->call('addStep')->assertSet('openStep', 0)
            ->call('addStep')->assertSet('openStep', 1)
            ->call('moveStep', 1, true)->assertSet('openStep', 0)
            ->call('toggleStep', 0)->assertSet('openStep', null)
            ->call('toggleStep', 1)->assertSet('openStep', 1)
            ->call('removeStep', 1)->assertSet('openStep', null);
    }

    public function test_a_refused_save_opens_the_first_mistake(): void
    {
        $category = ProcessCategory::factory()->create();

        $this->editor()
            ->set('form.name', 'Nickel')
            ->set('form.processCategoryId', (string) $category->id)
            ->call('addStep')
            ->call('toggleStep', 0)
            ->call('goToSection', 5)
            ->call('save')
            ->assertSet('section', 2)
            ->assertSet('openStep', 0)
            ->assertHasErrors(['form.steps.0.name', 'form.descriptions']);
    }

    public function test_a_mistake_in_the_list_leads_to_its_field(): void
    {
        $this->editor()
            ->call('goToError', 'form.descriptions.id')
            ->assertSet('section', 3)
            ->assertSet('activeLocale', 'id')
            ->call('goToError', 'form.videoUrl')
            ->assertSet('section', 4);
    }

    public function test_the_section_texts_exist_in_both_dashboard_languages(): void
    {
        foreach (['en', 'id'] as $locale) {
            foreach (['sections', 'section_titles', 'section_help'] as $key) {
                $texts = trans("processes.{$key}", [], $locale);

                $this->assertIsArray($texts);
                $this->assertCount(5, $texts);
            }

            $this->assertSame(array_keys((array) trans('forms', [], 'en')), array_keys((array) trans('forms', [], $locale)));
        }
    }
}
