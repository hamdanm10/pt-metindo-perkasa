<?php

declare(strict_types=1);

namespace App\Livewire\LandingMarketplaces;

use App\Livewire\LandingContent\ListIndex;
use App\Models\LandingMarketplace;
use App\Models\LandingText;
use Illuminate\Contracts\View\View;

class Index extends ListIndex
{
    protected function model(): string
    {
        return LandingMarketplace::class;
    }

    protected function deletedMessage(): string
    {
        return __('landing_lists.marketplaces.messages.deleted');
    }

    public function render(): View
    {
        $this->authorize('update', LandingText::class);

        return view('livewire.landing-marketplaces.index', [
            'stores' => LandingMarketplace::query()->orderBy('position')->orderBy('id')->get(),
        ])->layout('components.dashboard.layout', ['title' => __('landing_lists.marketplaces.title')]);
    }
}
