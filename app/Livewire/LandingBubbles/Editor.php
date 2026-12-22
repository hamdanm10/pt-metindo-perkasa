<?php

declare(strict_types=1);

namespace App\Livewire\LandingBubbles;

use App\Actions\LandingContent\SaveLandingBubble;
use App\Livewire\Concerns\ClearsCorrectedErrors;
use App\Livewire\Forms\LandingBubbleForm;
use App\Models\LandingBubble;
use App\Models\LandingText;
use App\Services\Landing\LandingBubbleImageStore;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class Editor extends Component
{
    use ClearsCorrectedErrors;
    use WithFileUploads;

    #[Locked]
    public ?LandingBubble $bubble = null;

    public LandingBubbleForm $form;

    /** The language tab that is open. All tabs stay in the page, so what was typed in a hidden one is kept. */
    public string $activeLocale = 'en';

    public function mount(?LandingBubble $bubble = null): void
    {
        $this->authorize('update', LandingText::class);

        if ($bubble?->exists) {
            $this->bubble = $bubble;
            $this->form->setBubble($bubble);
        } else {
            $this->form->fillTexts();
        }

        $this->activeLocale = config()->string('locales.default');
    }

    public function selectLocale(string $locale): void
    {
        if (in_array($locale, config()->array('locales.landing'), true)) {
            $this->activeLocale = $locale;
        }
    }

    /**
     * A chosen picture is checked as soon as it is picked, so the admin sees a wrong type or size before saving.
     */
    public function updatedForm(mixed $value, string $key): void
    {
        if ($key === 'image') {
            $this->form->validateOnly('image');
        }
    }

    public function save(SaveLandingBubble $saveLandingBubble): void
    {
        $this->authorize('update', LandingText::class);

        $this->form->normalize();
        $this->form->validate();

        if ($this->bubble === null && LandingBubble::query()->count() >= LandingBubble::MAX) {
            $this->addError('form.texts.'.config()->string('locales.default'), __('landing_lists.bubbles.errors.max', ['max' => LandingBubble::MAX]));

            return;
        }

        $saveLandingBubble->execute($this->bubble, $this->form->filledTexts(), $this->form->image, $this->form->removeImage);

        session()->flash('status', __($this->bubble === null ? 'landing_lists.bubbles.messages.created' : 'landing_lists.bubbles.messages.updated'));

        $this->redirectRoute('app.landing-bubbles.index');
    }

    public function render(LandingBubbleImageStore $images): View
    {
        return view('livewire.landing-bubbles.editor', [
            'languages' => config()->array('locales.landing'),
            'currentImage' => $this->bubble?->image_path === null ? null : $images->url($this->bubble->image_path),
        ])->layout('components.dashboard.layout', ['title' => __($this->bubble === null ? 'landing_lists.bubbles.create_title' : 'landing_lists.bubbles.edit_title')]);
    }
}
