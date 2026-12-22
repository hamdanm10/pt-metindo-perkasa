<?php

declare(strict_types=1);

namespace App\Livewire\ProcessAnimations;

use App\Enums\StepAnimation;
use App\Models\Process;
use App\Models\StepAnimationDescription;
use App\Services\Processes\StepAnimationDescriptions;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Index extends Component
{
    public function mount(): void
    {
        $this->authorize('viewAny', Process::class);
    }

    public function render(StepAnimationDescriptions $texts): View
    {
        $this->authorize('viewAny', Process::class);

        // One query for every station: the languages each one has a text in, and its English text for the list.
        $languages = StepAnimationDescription::query()->whereNotNull('description')->get(['animation', 'locale', 'description'])->groupBy('animation');

        return view('livewire.process-animations.index', [
            'animations' => StepAnimation::cases(),
            'titles' => $texts->titles(app()->getLocale()),
            'languages' => $languages->map(fn ($rows): array => $rows->pluck('locale')->all())->all(),
            'english' => $languages->map(fn ($rows): string => (string) $rows->firstWhere('locale', config()->string('locales.default'))?->description)->all(),
            'locales' => config()->array('locales.landing'),
        ])->layout('components.dashboard.layout', ['title' => __('process_animations.title')]);
    }
}
