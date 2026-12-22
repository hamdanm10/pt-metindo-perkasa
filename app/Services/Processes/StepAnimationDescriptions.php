<?php

declare(strict_types=1);

namespace App\Services\Processes;

use App\Enums\StepAnimation;
use App\Models\StepAnimationDescription;

/**
 * Reads the descriptions and the titles of the step animations. A language without its own text for a station shows the English one.
 */
class StepAnimationDescriptions
{
    /**
     * The description of every station that has one, in the language (else English), keyed by the animation value.
     *
     * @return array<string, string>
     */
    public function forLocale(string $locale): array
    {
        $default = config()->string('locales.default');
        $descriptions = [];

        $rows = StepAnimationDescription::query()->whereIn('locale', array_unique([$locale, $default]))->get(['animation', 'locale', 'description']);

        foreach ($rows->sortBy(fn (StepAnimationDescription $row): int => $row->locale === $default ? 0 : 1) as $row) {
            $text = trim((string) $row->description);

            if ($text !== '') {
                $descriptions[$row->animation] = $text;
            }
        }

        return $descriptions;
    }

    /**
     * The title of every station in the language (else English, else the name in the language files), keyed by the animation value.
     * Meant for the dashboard, where the titles are the two dashboard languages.
     *
     * @return array<string, string>
     */
    public function titles(string $locale): array
    {
        $default = config()->string('locales.default');
        $stored = [];

        foreach (StepAnimationDescription::query()->whereIn('locale', array_unique([$locale, $default]))->whereNotNull('title')->get(['animation', 'locale', 'title']) as $row) {
            if (trim((string) $row->title) !== '') {
                $stored[$row->locale][$row->animation] = $row->title;
            }
        }

        $titles = [];

        foreach (StepAnimation::cases() as $animation) {
            $titles[$animation->value] = $stored[$locale][$animation->value] ?? $stored[$default][$animation->value] ?? __('processes.animations.'.$animation->value);
        }

        return $titles;
    }
}
