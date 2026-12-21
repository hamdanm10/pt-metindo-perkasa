<?php

declare(strict_types=1);

namespace App\Services\Landing;

use App\Models\LandingText;
use Illuminate\Support\Facades\Cache;

/**
 * The texts and photos of the landing the admin manages (`config/landing_content.php`). The landing shows exactly what is stored:
 * for a language, the value stored for it, and for a field of every language, its single value. There is no fallback to another
 * language or to a file, so a field with nothing stored is empty and the section that needs it stays hidden. All values are cached
 * together and the cache is cleared whenever one changes (see `LandingText`).
 */
class LandingTexts
{
    private const CACHE_KEY = 'landing.contents';

    public function get(string $key, ?string $locale = null): ?string
    {
        $values = $this->all()[$key] ?? [];

        $value = ($this->fieldOf($key)['translatable'] ?? false)
            ? ($values[$locale ?? app()->getLocale()] ?? '')
            : ($values[LandingText::ALL_LOCALES] ?? '');

        return $value === '' ? null : $value;
    }

    /**
     * The text for the page, or an empty string when nothing is stored.
     */
    public function text(string $key): string
    {
        return $this->get($key) ?? '';
    }

    /**
     * The company details the footer, the Contact page, and the call to action show, for the language of the page.
     * Only the ones that are stored.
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
     * The address of the photo the admin uploaded for an image field (`photo.<name>`), or null when there is none.
     */
    public function imageUrl(string $key): ?string
    {
        $path = $this->all()[$key][LandingText::ALL_LOCALES] ?? '';

        return $path === '' ? null : app(LandingPhotoStore::class)->url($path);
    }

    /**
     * Whether the field is one of the photos the admin manages, so the landing must not look for a file of its own.
     */
    public function isPhotoSlot(string $key): bool
    {
        return ($this->fieldOf($key)['type'] ?? null) === 'image';
    }

    /**
     * What is stored, as saved: key => locale => value.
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
     * @return array{type?: string, translatable?: bool}|null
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
