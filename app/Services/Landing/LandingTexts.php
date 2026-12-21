<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Models\LandingText;
use Illuminate\Support\Facades\Cache;

/**
 * The texts of the landing the admin can change (`config/landing_content.php`). For a language the value is the one the
 * admin set for it, else the one set for English, else the default of the field (the config value the site had before).
 * Empty means nothing is set, and the section that needs it stays hidden. All values are cached together and the cache
 * is cleared whenever one changes (see `LandingText`).
 */
class LandingTexts
{
    private const CACHE_KEY = 'landing.contents';

    public function get(string $key, ?string $locale = null): ?string
    {
        $field = $this->fieldOf($key);
        $values = $this->all()[$key] ?? [];
        $locale ??= app()->getLocale();

        $value = ($field['translatable'] ?? false)
            ? ($values[$locale] ?? '') ?: ($values[config()->string('locales.default')] ?? '')
            : ($values[LandingText::ALL_LOCALES] ?? '');

        if ($value === '' && isset($field['default'])) {
            $default = config($field['default']);
            $value = is_string($default) ? $default : '';
        }

        return $value === '' ? null : $value;
    }

    /**
     * The company details the footer, the Contact page, and the call to action show, for the language of the page.
     * Only the ones that are set.
     *
     * @return array{email?: string, address?: string, hours?: string}
     */
    public function contact(): array
    {
        $contact = [];

        foreach (['email', 'address', 'hours'] as $field) {
            $value = $this->get("contact.{$field}");

            if ($value !== null) {
                $contact[$field] = $value;
            }
        }

        return $contact;
    }

    /**
     * What the admin has set, as stored: key => locale => value. Defaults are not in it.
     *
     * @return array<string, array<string, string>>
     */
    public function stored(): array
    {
        return $this->all();
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function all(): array
    {
        /** @var array<string, array<string, string>> $texts */
        $texts = Cache::rememberForever(self::CACHE_KEY, function (): array {
            $rows = [];

            foreach (LandingText::query()->get(['key', 'locale', 'value']) as $row) {
                $rows[$row->key][$row->locale] = (string) $row->value;
            }

            return $rows;
        });

        return $texts;
    }

    /**
     * The definition of a field, looked up by its whole key (the keys have dots, so `config()` cannot reach them).
     *
     * @return array{translatable?: bool, default?: string}|null
     */
    private function fieldOf(string $key): ?array
    {
        foreach (config()->array('landing_content.pages') as $definition) {
            if (isset($definition['fields'][$key])) {
                return $definition['fields'][$key];
            }
        }

        return null;
    }
}
