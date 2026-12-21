<?php

declare(strict_types=1);

namespace App\Livewire\LandingOffices;

use App\Livewire\LandingContent\ListIndex;
use App\Models\LandingOffice;
use App\Models\LandingText;
use Illuminate\Contracts\View\View;

class Index extends ListIndex
{
    protected function model(): string
    {
        return LandingOffice::class;
    }

    protected function deletedMessage(): string
    {
        return __('landing_lists.offices.messages.deleted');
    }

    public function render(): View
    {
        $this->authorize('update', LandingText::class);

        return view('livewire.landing-offices.index', [
            'offices' => LandingOffice::query()->orderBy('position')->orderBy('id')->get(),
        ])->layout('components.dashboard.layout', ['title' => __('landing_lists.offices.title')]);
    }
}
