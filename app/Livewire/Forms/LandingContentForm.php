<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\LandingText;
use App\Services\Landing\LandingTexts;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;

/**
 * The texts of one admin page (`config/landing_content.php`). `values` is keyed by `fieldId()` (the key with its dots
 * turned into dashes, since a dot would read as a nested path) and then by language, or `all` for a field of every language
 * (saved as `*`).
 */
class LandingContentForm extends Form
{
    public string $page = '';

    /** @var array<string, array<string, string>> */
    public array $values = [];

    /** @var array<string, TemporaryUploadedFile|null> a new photo for each image field, keyed by `fieldId()` */
    public array $uploads = [];

    /** @var array<string, bool> the image fields whose photo is taken away, keyed by `fieldId()` */
    public array $removals = [];

    public const ALL = 'all';

    /** The largest photo upload, in kilobytes (4 MB). */
    public const MAX_IMAGE_KB = 4096;

    public static function fieldId(string $key): string
    {
        return str_replace('.', '-', $key);
    }

    /**
     * @return array<string, array{type: string, translatable: bool, max: int, default?: string, lang?: bool, label?: string, section?: string, item?: bool}>
     */
    public function fields(): array
    {
        /** @var array<string, array{type: string, translatable: bool, max: int, default?: string, lang?: bool, label?: string, section?: string, item?: bool}> $fields */
        $fields = config()->array("landing_content.pages.{$this->page}.fields");

        return $fields;
    }

    /**
     * The fields that are text, not photos.
     *
     * @return array<string, array{type: string, translatable: bool, max: int, default?: string, lang?: bool, label?: string, section?: string, item?: bool}>
     */
    public function textFields(): array
    {
        return array_filter($this->fields(), fn (array $field): bool => $field['type'] !== 'image');
    }

    /**
     * @return array<string, array{type: string, translatable: bool, max: int, default?: string, lang?: bool, label?: string, section?: string, item?: bool}>
     */
    public function imageFields(): array
    {
        return array_filter($this->fields(), fn (array $field): bool => $field['type'] === 'image');
    }

    /**
     * The new photos to store, keyed by the real key.
     *
     * @return array<string, TemporaryUploadedFile>
     */
    public function uploadsPayload(): array
    {
        $uploads = [];

        foreach ($this->imageFields() as $key => $field) {
            $file = $this->uploads[self::fieldId($key)] ?? null;

            if ($file !== null) {
                $uploads[$key] = $file;
            }
        }

        return $uploads;
    }

    /**
     * The image fields whose photo is taken away, by real key.
     *
     * @return list<string>
     */
    public function removalsPayload(): array
    {
        return array_values(array_filter(array_keys($this->imageFields()), fn (string $key): bool => (bool) ($this->removals[self::fieldId($key)] ?? false)));
    }

    /**
     * The label of a field: its own `label` key, else the label of its kind (the last part of the key: title, text, intro...),
     * followed by the name of the item for one of several repeated items.
     */
    public function labelOf(string $key): string
    {
        $field = $this->fields()[$key] ?? [];

        if (isset($field['label'])) {
            return __($field['label']);
        }

        if (Lang::has('landing_content.fields.'.str_replace('.', '_', $key))) {
            return __('landing_content.fields.'.str_replace('.', '_', $key));
        }

        $segments = explode('.', $key);
        $last = (string) array_pop($segments);
        $label = Lang::has("landing_content.labels.{$last}") ? __("landing_content.labels.{$last}") : Str::headline($last);

        return ($field['item'] ?? false) ? $label.' · '.Str::headline((string) end($segments)) : $label;
    }

    public function setPage(string $page, LandingTexts $texts): void
    {
        $this->page = $page;
        $this->values = [];
        $this->uploads = [];
        $this->removals = [];
        $stored = $texts->stored();

        foreach ($this->imageFields() as $key => $field) {
            $this->uploads[self::fieldId($key)] = null;
            $this->removals[self::fieldId($key)] = false;
        }

        foreach ($this->textFields() as $key => $field) {
            foreach ($this->localesOf($field) as $locale) {
                $this->values[self::fieldId($key)][$locale] = $stored[$key][$this->storedLocale($locale)] ?? '';
            }
        }
    }

    /**
     * What to save, keyed by the real key.
     *
     * @return array<string, array<string, string>>
     */
    public function payload(): array
    {
        $payload = [];

        foreach ($this->textFields() as $key => $field) {
            foreach ($this->localesOf($field) as $locale) {
                $payload[$key][$this->storedLocale($locale)] = $this->values[self::fieldId($key)][$locale] ?? '';
            }
        }

        return $payload;
    }

    public function normalize(): void
    {
        $this->values = array_map(fn (array $locales): array => array_map(trim(...), $locales), $this->values);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [];

        foreach ($this->imageFields() as $key => $field) {
            $rules['uploads.'.self::fieldId($key)] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::MAX_IMAGE_KB];
            $rules['removals.'.self::fieldId($key)] = ['boolean'];
        }

        foreach ($this->textFields() as $key => $field) {
            foreach ($this->localesOf($field) as $locale) {
                $rules['values.'.self::fieldId($key).'.'.$locale] = ['nullable', 'string', 'max:'.$field['max'], ...$this->typeRules($key, $field['type'])];
            }
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        $attributes = [];

        foreach ($this->imageFields() as $key => $field) {
            $attributes['uploads.'.self::fieldId($key)] = $this->labelOf($key);
        }

        foreach ($this->textFields() as $key => $field) {
            foreach ($this->localesOf($field) as $locale) {
                $label = $this->labelOf($key);

                $attributes['values.'.self::fieldId($key).'.'.$locale] = $locale === self::ALL ? $label : $label.' ('.config()->string("locales.locales.{$locale}.name").')';
            }
        }

        return $attributes;
    }

    private function storedLocale(string $locale): string
    {
        return $locale === self::ALL ? LandingText::ALL_LOCALES : $locale;
    }

    /**
     * @param  array{translatable: bool}  $field
     * @return list<string>
     */
    private function localesOf(array $field): array
    {
        return $field['translatable'] ? array_values(array_map(strval(...), config()->array('locales.landing'))) : [self::ALL];
    }

    /**
     * @return list<mixed>
     */
    private function typeRules(string $key, string $type): array
    {
        return match (true) {
            $type === 'email' => ['email:rfc'],
            $type === 'url' => ['url:https'],
            $key === 'intro.video_id' => ['regex:/^[A-Za-z0-9_-]{6,40}$/'],
            default => [],
        };
    }
}
