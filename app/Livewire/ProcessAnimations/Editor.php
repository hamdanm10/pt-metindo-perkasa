<?php

declare(strict_types=1);

namespace App\Livewire\ProcessAnimations;

use App\Actions\ProcessAnimations\SaveStepAnimationDescription;
use App\Enums\StepAnimation;
use App\Livewire\Concerns\ClearsCorrectedErrors;
use App\Livewire\Forms\StepAnimationForm;
use App\Models\Process;
use App\Models\StepAnimationDescription;
use App\Services\Processes\StepAnimationDescriptions;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Editor extends Component
{
    use ClearsCorrectedErrors;

    #[Locked]
    public string $animation = '';

    public StepAnimationForm $form;

    /** The language tab that is open. All tabs stay in the page, so what was typed in a hidden one is kept. */
    public string $activeLocale = 'en';

    public function mount(string $animation): void
    {
        $this->authorize('update', Process::class);
        abort_if(StepAnimation::tryFrom($animation) === null, 404);

        $this->animation = $animation;
        $rows = StepAnimationDescription::query()->where('animation', $animation)->get(['locale', 'title', 'description']);
        $this->form->fillTexts($rows->pluck('description', 'locale')->filter()->all(), $rows->pluck('title', 'locale')->filter()->all());
        $this->activeLocale = config()->string('locales.default');
    }

    public function selectLocale(string $locale): void
    {
        if (in_array($locale, config()->array('locales.landing'), true)) {
            $this->activeLocale = $locale;
        }
    }

    public function save(SaveStepAnimationDescription $save): void
    {
        $this->authorize('update', Process::class);

        $this->form->normalize();
        $this->form->validate();

        $save->execute(StepAnimation::from($this->animation), $this->form->filledTexts(), $this->form->filledTitles());

        session()->flash('status', __('process_animations.messages.updated'));

        $this->redirectRoute('app.process-animations.index');
    }

    public function render(StepAnimationDescriptions $texts): View
    {
        return view('livewire.process-animations.editor', [
            'heading' => $texts->titles(app()->getLocale())[$this->animation],
            'languages' => config()->array('locales.landing'),
        ])->layout('components.dashboard.layout', ['title' => __('process_animations.edit_title')]);
    }
}
