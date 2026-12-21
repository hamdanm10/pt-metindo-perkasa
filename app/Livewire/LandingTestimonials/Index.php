<?php

declare(strict_types=1);

namespace App\Livewire\LandingTestimonials;

use App\Livewire\LandingContent\ListIndex;
use App\Models\LandingTestimonial;
use App\Models\LandingText;
use Illuminate\Contracts\View\View;

class Index extends ListIndex
{
    protected function model(): string
    {
        return LandingTestimonial::class;
    }

    protected function deletedMessage(): string
    {
        return __('landing_lists.testimonials.messages.deleted');
    }

    public function render(): View
    {
        $this->authorize('update', LandingText::class);

        return view('livewire.landing-testimonials.index', [
            'testimonials' => LandingTestimonial::query()->orderBy('kind')->orderBy('position')->orderBy('id')->get(),
        ])->layout('components.dashboard.layout', ['title' => __('landing_lists.testimonials.title')]);
    }
}
