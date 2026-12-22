<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\LandingBubble;
use App\Services\Landing\LandingBubbleImageStore;
use Closure;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;

class LandingBubbleForm extends Form
{
    /** The largest picture upload, in kilobytes. The picture is shown at about 40 px, so a small file is enough. */
    public const MAX_IMAGE_KB = 300;

    public const MAX_TEXT = 90;

    /**
     * The text per landing language. English is the fallback for the others.
     *
     * @var array<string, string>
     */
    public array $texts = [];

    public ?TemporaryUploadedFile $image = null;

    public bool $removeImage = false;

    public function setBubble(LandingBubble $bubble): void
    {
        $this->fillTexts($bubble->texts);
    }

    /**
     * @param  array<string, string>  $texts
     */
    public function fillTexts(array $texts = []): void
    {
        $this->texts = [];

        foreach (config()->array('locales.landing') as $locale) {
            $this->texts[$locale] = $texts[$locale] ?? '';
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'texts.'.config()->string('locales.default') => ['required', 'string', 'max:'.self::MAX_TEXT],
            'texts.*' => ['nullable', 'string', 'max:'.self::MAX_TEXT],
            'image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:'.self::MAX_IMAGE_KB, $this->safeSvg()],
            'removeImage' => ['boolean'],
        ];
    }

    /**
     * An SVG must be a plain drawing: one that cannot be cleaned (not XML, scripts only, entities) is refused.
     */
    private function safeSvg(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            if ($value instanceof TemporaryUploadedFile && ! app(LandingBubbleImageStore::class)->accepts($value)) {
                $fail(__('landing_lists.bubbles.errors.svg'));
            }
        };
    }

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        return [
            'texts.*' => __('landing_lists.bubbles.fields.text'),
            'texts.'.config()->string('locales.default') => __('landing_lists.bubbles.fields.text'),
            'image' => __('landing_lists.bubbles.fields.image'),
        ];
    }

    public function normalize(): void
    {
        $locales = array_flip(config()->array('locales.landing'));

        $this->texts = array_map(trim(...), array_intersect_key($this->texts, $locales));
    }

    /**
     * Only the languages that have a text.
     *
     * @return array<string, string>
     */
    public function filledTexts(): array
    {
        return array_filter($this->texts, fn (string $text): bool => $text !== '');
    }
}
