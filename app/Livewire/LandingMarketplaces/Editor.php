<?php

declare(strict_types=1);

namespace App\Livewire\LandingMarketplaces;

use App\Actions\LandingContent\SaveLandingMarketplace;
use App\Livewire\Concerns\ClearsCorrectedErrors;
use App\Livewire\Forms\LandingMarketplaceForm;
use App\Models\LandingMarketplace;
use App\Models\LandingText;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class Editor extends Component
{
    use ClearsCorrectedErrors;

    #[Locked]
    public ?LandingMarketplace $store = null;

    public LandingMarketplaceForm $form;

    public function mount(?LandingMarketplace $store = null): void
    {
        $this->authorize('update', LandingText::class);

        if ($store?->exists) {
            $this->store = $store;
            $this->form->setStore($store);
        }
    }

    public function save(SaveLandingMarketplace $saveLandingMarketplace): void
    {
        $this->authorize('update', LandingText::class);

        $this->form->normalize();
        $this->form->validate();

        $saveLandingMarketplace->execute($this->store, $this->form->name, $this->form->url, $this->form->color);

        session()->flash('status', __($this->store === null ? 'landing_lists.marketplaces.messages.created' : 'landing_lists.marketplaces.messages.updated'));

        $this->redirectRoute('app.landing-marketplaces.index');
    }

    public function render(): View
    {
        return view('livewire.landing-marketplaces.editor')
            ->layout('components.dashboard.layout', ['title' => __($this->store === null ? 'landing_lists.marketplaces.create_title' : 'landing_lists.marketplaces.edit_title')]);
    }
}
