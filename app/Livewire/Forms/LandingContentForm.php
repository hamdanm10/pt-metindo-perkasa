<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\LandingText;
use App\Services\Landing\LandingTexts;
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

    public const ALL = 'all';

    public static function fieldId(string $key): string
    {
        return str_replace('.', '-', $key);
    }

    /**
     * @return array<string, array{type: string, translatable: bool, max: int, default?: string, lang?: bool, label?: string, section?: string}>
     */
    public function fields(): array
    {
        /** @var array<string, array{type: string, translatable: bool, max: int, default?: string, lang?: bool, label?: string, section?: string}> $fields */
        $fields = config()->array("landing_content.pages.{$this->page}.fields");

        return $fields;
    }

    public function labelOf(string $key): string
    {
        return __($this->fields()[$key]['label'] ?? 'landing_content.fields.'.str_replace('.', '_', $key));
    }

    public function setPage(string $page, LandingTexts $texts): void
    {
        $this->page = $page;
        $this->values = [];
        $stored = $texts->stored();

        foreach ($this->fields() as $key => $field) {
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

        foreach ($this->fields() as $key => $field) {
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

        foreach ($this->fields() as $key => $field) {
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

        foreach ($this->fields() as $key => $field) {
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
