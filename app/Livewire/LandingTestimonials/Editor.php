<?php

declare(strict_types=1);

namespace App\Livewire\LandingTestimonials;

use App\Actions\LandingContent\SaveLandingTestimonial;
use App\Livewire\Concerns\ClearsCorrectedErrors;
use App\Livewire\Forms\LandingTestimonialForm;
use App\Models\LandingClient;
use App\Models\LandingTestimonial;
use App\Models\LandingText;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Editor extends Component
{
    use ClearsCorrectedErrors;

    #[Locked]
    public ?LandingTestimonial $testimonial = null;

    public LandingTestimonialForm $form;

    /** The language tab that is open. All tabs stay in the page, so what was typed in a hidden one is kept. */
    public string $activeLocale = 'en';

    public function mount(?LandingTestimonial $testimonial = null): void
    {
        $this->authorize('update', LandingText::class);

        if ($testimonial?->exists) {
            $this->testimonial = $testimonial;
            $this->form->setTestimonial($testimonial);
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

    public function save(SaveLandingTestimonial $saveLandingTestimonial): void
    {
        $this->authorize('update', LandingText::class);

        $this->form->normalize();
        $this->form->validate();

        $saveLandingTestimonial->execute($this->testimonial, $this->form->kind, $this->form->name, $this->form->quotes, $this->form->roles);

        session()->flash('status', __($this->testimonial === null ? 'landing_lists.testimonials.messages.created' : 'landing_lists.testimonials.messages.updated'));

        $this->redirectRoute('app.landing-testimonials.index');
    }

    public function render(): View
    {
        return view('livewire.landing-testimonials.editor', ['languages' => config()->array('locales.landing'), 'kinds' => LandingClient::KINDS])
            ->layout('components.dashboard.layout', ['title' => __($this->testimonial === null ? 'landing_lists.testimonials.create_title' : 'landing_lists.testimonials.edit_title')]);
    }
}
