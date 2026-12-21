<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Models\LandingText;
use Illuminate\Support\Facades\Cache;

/**
 * The texts of the landing the admin can change (`config/landing_content.php`). A field with a default in `lang/` shows, for a
 * language, what the admin set for it, else the default of that language, else English (the admin's, then the default). Any other
 * translatable field shows what the admin set for the language, else for English, else its config default. Empty means
 * nothing is set, and the section that needs it stays hidden. All values are cached together and the cache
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

        $english = config()->string('locales.default');

        if (! ($field['translatable'] ?? false)) {
            $value = $values[LandingText::ALL_LOCALES] ?? '';
        } elseif ($field['lang'] ?? false) {
            $value = ($values[$locale] ?? '') ?: $this->langText($key, $locale) ?: ($values[$english] ?? '') ?: $this->langText($key, $english);
        } else {
            $value = ($values[$locale] ?? '') ?: ($values[$english] ?? '');
        }

        if ($value === '' && isset($field['default'])) {
            $default = config($field['default']);
            $value = is_string($default) ? $default : '';
        }

        return $value === '' ? null : $value;
    }

    /**
     * The text for the page, or an empty string when nothing is set.
     */
    public function text(string $key): string
    {
        return $this->get($key) ?? '';
    }

    /**
     * The address of the photo the admin uploaded for an image field (`photo.<name>`), or null when there is none.
     */
    public function imageUrl(string $key): ?string
    {
        $path = $this->all()[$key][LandingText::ALL_LOCALES] ?? '';

        return $path === '' ? null : app(LandingPhotoStore::class)->url($path);
    }

    /**
     * What the landing shows for a language when the admin has set nothing: the text in `lang/` (the config value for company data).
     */
    public function defaultFor(string $key, string $locale): string
    {
        $field = $this->fieldOf($key);

        if ($field === null) {
            return '';
        }

        if ($field['lang'] ?? false) {
            return $this->langText($key, $locale) ?: $this->langText($key, config()->string('locales.default'));
        }

        $default = isset($field['default']) ? config($field['default']) : null;

        return is_string($default) ? $default : '';
    }

    private function langText(string $key, string $locale): string
    {
        $text = trans($key, [], $locale);

        return $text !== $key && is_string($text) ? $text : '';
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
     * @return array{translatable?: bool, default?: string, lang?: bool}|null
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
