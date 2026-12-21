<?php

declare(strict_types=1);

namespace App\Livewire\LandingContent;

use App\Actions\LandingContent\SaveLandingTexts;
use App\Livewire\Concerns\ClearsCorrectedErrors;
use App\Livewire\Forms\LandingContentForm;
use App\Models\LandingText;
use App\Services\Landing\LandingTexts;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

/**
 * One form for all the texts of an admin page of `config/landing_content.php`, taken from the route.
 */
class Editor extends Component
{
    use ClearsCorrectedErrors;
    use WithFileUploads;

    #[Locked]
    public string $page = '';

    public LandingContentForm $form;

    /** The language tab that is open. All tabs stay in the page, so what was typed in a hidden one is kept. */
    public string $activeLocale = 'en';

    public function mount(string $page, LandingTexts $texts): void
    {
        $this->authorize('update', LandingText::class);
        abort_unless(is_array(config("landing_content.pages.{$page}")), 404);

        $this->page = $page;
        $this->form->setPage($page, $texts);
        $this->activeLocale = config()->string('locales.default');
    }

    /**
     * A chosen photo is checked as soon as it is picked, so the admin sees a wrong type or size before saving.
     */
    public function updatedForm(mixed $value, string $key): void
    {
        if (str_starts_with($key, 'uploads.')) {
            $this->form->validateOnly($key);
        }
    }

    public function selectLocale(string $locale): void
    {
        if (in_array($locale, config()->array('locales.landing'), true)) {
            $this->activeLocale = $locale;
        }
    }

    public function save(SaveLandingTexts $saveLandingTexts): void
    {
        $this->authorize('update', LandingText::class);

        $this->form->normalize();
        $this->form->validate();

        $saveLandingTexts->execute($this->page, $this->form->payload(), $this->form->uploadsPayload());

        session()->flash('status', __('landing_content.messages.saved'));

        $this->redirectRoute("app.landing-content.{$this->page}");
    }

    public function render(): View
    {
        return view('livewire.landing-content.editor', [
            'fields' => $this->form->textFields(),
            'images' => $this->form->imageFields(),
            'lists' => config()->array("landing_content.pages.{$this->page}.lists", []),
            'languages' => config()->array('locales.landing'),
        ])->layout('components.dashboard.layout', ['title' => __("landing_content.pages.{$this->page}.title")]);
    }
}
