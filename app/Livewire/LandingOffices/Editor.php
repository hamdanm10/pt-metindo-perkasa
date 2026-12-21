<?php

declare(strict_types=1);

namespace App\Livewire\LandingOffices;

use App\Actions\LandingContent\SaveLandingOffice;
use App\Livewire\Concerns\ClearsCorrectedErrors;
use App\Livewire\Forms\LandingOfficeForm;
use App\Models\LandingOffice;
use App\Models\LandingText;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Editor extends Component
{
    use ClearsCorrectedErrors;

    #[Locked]
    public ?LandingOffice $office = null;

    public LandingOfficeForm $form;

    /** The language tab that is open. All tabs stay in the page, so what was typed in a hidden one is kept. */
    public string $activeLocale = 'en';

    public function mount(?LandingOffice $office = null): void
    {
        $this->authorize('update', LandingText::class);

        if ($office?->exists) {
            $this->office = $office;
            $this->form->setOffice($office);
        } else {
            $this->form->fillDescriptions();
        }

        $this->activeLocale = config()->string('locales.default');
    }

    public function selectLocale(string $locale): void
    {
        if (in_array($locale, config()->array('locales.landing'), true)) {
            $this->activeLocale = $locale;
        }
    }

    public function save(SaveLandingOffice $saveLandingOffice): void
    {
        $this->authorize('update', LandingText::class);

        $this->form->normalize();
        $this->form->validate();

        $saveLandingOffice->execute($this->office, $this->form->city, $this->form->name, $this->form->descriptions, (float) $this->form->latitude, (float) $this->form->longitude, $this->form->timezone);

        session()->flash('status', __($this->office === null ? 'landing_lists.offices.messages.created' : 'landing_lists.offices.messages.updated'));

        $this->redirectRoute('app.landing-offices.index');
    }

    public function render(): View
    {
        return view('livewire.landing-offices.editor', ['languages' => config()->array('locales.landing'), 'timezones' => LandingOfficeForm::TIMEZONES])
            ->layout('components.dashboard.layout', ['title' => __($this->office === null ? 'landing_lists.offices.create_title' : 'landing_lists.offices.edit_title')]);
    }
}
