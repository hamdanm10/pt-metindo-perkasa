<?php

declare(strict_types=1);

namespace App\Actions\ProcessAnimations;

use App\Enums\StepAnimation;
use App\Models\StepAnimationDescription;
use App\Services\Landing\LandingProcesses;
use Illuminate\Support\Facades\DB;

/**
 * Saves the title and the description of one animation station. A language with neither is removed, and the
 * landing's cached processes are cleared because their steps use these texts when a step has none of its own.
 */
class SaveStepAnimationDescription
{
    public function __construct(private readonly LandingProcesses $landing) {}

    /**
     * @param  array<string, string>  $descriptions  keyed by locale, only the languages with a text
     * @param  array<string, string>  $titles  keyed by locale, only the languages with a title
     */
    public function execute(StepAnimation $animation, array $descriptions, array $titles = []): void
    {
        DB::transaction(function () use ($animation, $descriptions, $titles): void {
            $locales = array_keys($descriptions + $titles);

            StepAnimationDescription::query()->where('animation', $animation->value)->whereNotIn('locale', $locales)->delete();

            foreach ($locales as $locale) {
                StepAnimationDescription::query()->updateOrCreate(
                    ['animation' => $animation->value, 'locale' => $locale],
                    ['title' => $titles[$locale] ?? null, 'description' => $descriptions[$locale] ?? null],
                );
            }
        });

        $this->landing->flush();
    }
}
