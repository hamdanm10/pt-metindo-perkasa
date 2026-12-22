<?php

declare(strict_types=1);

namespace App\Livewire\LandingBubbles;

use App\Livewire\LandingContent\ListIndex;
use App\Models\LandingBubble;
use App\Models\LandingText;
use App\Services\Landing\LandingBubbleImageStore;
use Illuminate\Contracts\View\View;

class Index extends ListIndex
{
    protected function model(): string
    {
        return LandingBubble::class;
    }

    protected function deletedMessage(): string
    {
        return __('landing_lists.bubbles.messages.deleted');
    }

    public function render(LandingBubbleImageStore $images): View
    {
        $this->authorize('update', LandingText::class);

        $bubbles = LandingBubble::query()->orderBy('position')->orderBy('id')->get();

        return view('livewire.landing-bubbles.index', [
            'bubbles' => $bubbles,
            'images' => $images,
            'canAdd' => $bubbles->count() < LandingBubble::MAX,
        ])->layout('components.dashboard.layout', ['title' => __('landing_lists.bubbles.title')]);
    }
}
