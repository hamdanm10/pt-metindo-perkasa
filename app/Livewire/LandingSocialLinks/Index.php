<?php

declare(strict_types=1);

namespace App\Livewire\LandingSocialLinks;

use App\Livewire\LandingContent\ListIndex;
use App\Models\LandingSocialLink;
use App\Models\LandingText;
use Illuminate\Contracts\View\View;

class Index extends ListIndex
{
    protected function model(): string
    {
        return LandingSocialLink::class;
    }

    protected function deletedMessage(): string
    {
        return __('landing_lists.social_links.messages.deleted');
    }

    public function render(): View
    {
        $this->authorize('update', LandingText::class);

        return view('livewire.landing-social-links.index', [
            'links' => LandingSocialLink::query()->orderBy('position')->orderBy('id')->get(),
        ])->layout('components.dashboard.layout', ['title' => __('landing_lists.social_links.title')]);
    }
}
