<?php

declare(strict_types=1);

namespace App\Livewire\LandingSocialLinks;

use App\Actions\LandingContent\SaveLandingSocialLink;
use App\Livewire\Concerns\ClearsCorrectedErrors;
use App\Livewire\Forms\LandingSocialLinkForm;
use App\Models\LandingSocialLink;
use App\Models\LandingText;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Editor extends Component
{
    use ClearsCorrectedErrors;

    #[Locked]
    public ?LandingSocialLink $link = null;

    public LandingSocialLinkForm $form;

    public function mount(?LandingSocialLink $link = null): void
    {
        $this->authorize('update', LandingText::class);

        if ($link?->exists) {
            $this->link = $link;
            $this->form->setLink($link);
        }
    }

    public function save(SaveLandingSocialLink $saveLandingSocialLink): void
    {
        $this->authorize('update', LandingText::class);

        $this->form->normalize();
        $this->form->validate();

        $saveLandingSocialLink->execute($this->link, $this->form->platform, $this->form->url);

        session()->flash('status', __($this->link === null ? 'landing_lists.social_links.messages.created' : 'landing_lists.social_links.messages.updated'));

        $this->redirectRoute('app.landing-social-links.index');
    }

    public function render(): View
    {
        return view('livewire.landing-social-links.editor', ['platforms' => LandingSocialLink::PLATFORMS])
            ->layout('components.dashboard.layout', ['title' => __($this->link === null ? 'landing_lists.social_links.create_title' : 'landing_lists.social_links.edit_title')]);
    }
}
