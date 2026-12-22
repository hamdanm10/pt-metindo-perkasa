<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use Livewire\Form;

class StepAnimationForm extends Form
{
    public const MAX = 200;

    public const MAX_TITLE = 100;

    /** The languages that carry a title: the ones of the dashboard, where the title is shown. */
    public const TITLE_LOCALES = ['en', 'id'];

    /**
     * The title per dashboard language. English is the fallback for Indonesian.
     *
     * @var array<string, string>
     */
    public array $titles = [];

    /**
     * The description per landing language. English is the fallback for the others.
     *
     * @var array<string, string>
     */
    public array $descriptions = [];

    /**
     * @param  array<string, string>  $descriptions
     * @param  array<string, string>  $titles
     */
    public function fillTexts(array $descriptions = [], array $titles = []): void
    {
        $this->descriptions = [];
        $this->titles = [];

        foreach (self::TITLE_LOCALES as $locale) {
            $this->titles[$locale] = $titles[$locale] ?? '';
        }

        foreach (config()->array('locales.landing') as $locale) {
            $this->descriptions[$locale] = $descriptions[$locale] ?? '';
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'titles.en' => ['required', 'string', 'max:'.self::MAX_TITLE],
            'titles.id' => ['nullable', 'string', 'max:'.self::MAX_TITLE],
            'descriptions.'.config()->string('locales.default') => ['required', 'string', 'max:'.self::MAX],
            'descriptions.*' => ['nullable', 'string', 'max:'.self::MAX],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        return [
            'titles.*' => __('process_animations.fields.title'),
            'descriptions.*' => __('process_animations.fields.description'),
            'descriptions.'.config()->string('locales.default') => __('process_animations.fields.description'),
        ];
    }

    public function normalize(): void
    {
        $locales = array_flip(config()->array('locales.landing'));

        $this->descriptions = array_map(trim(...), array_intersect_key($this->descriptions, $locales));
        $this->titles = array_map(trim(...), array_intersect_key($this->titles, array_flip(self::TITLE_LOCALES)));
    }

    /**
     * Only the languages that have a text.
     *
     * @return array<string, string>
     */
    public function filledTexts(): array
    {
        return array_filter($this->descriptions, fn (string $text): bool => $text !== '');
    }

    /**
     * Only the languages that have a title.
     *
     * @return array<string, string>
     */
    public function filledTitles(): array
    {
        return array_filter($this->titles, fn (string $title): bool => $title !== '');
    }
}
