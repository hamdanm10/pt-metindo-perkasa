<?php

declare(strict_types=1);

namespace App\Actions\LandingContent;

use App\Models\LandingText;
use App\Services\Landing\LandingTexts;
use Illuminate\Support\Facades\DB;

/**
 * Saves the texts of one admin page (`config/landing_content.php`). A field of the page that is missing from `$values`, or
 * empty, is deleted so that the landing goes back to the default. A key or a language outside the page is ignored.
 */
class SaveLandingTexts
{
    public function __construct(private readonly LandingTexts $texts) {}

    /**
     * @param  array<string, array<string, string>>  $values  key => locale => text; the locale is `*` for a field of every language
     */
    public function execute(string $page, array $values): void
    {
        $fields = config()->array("landing_content.pages.{$page}.fields");
        $landing = config()->array('locales.landing');

        DB::transaction(function () use ($fields, $landing, $values): void {
            foreach ($fields as $key => $field) {
                $locales = $field['translatable'] ? $landing : [LandingText::ALL_LOCALES];

                foreach ($locales as $locale) {
                    $value = trim($values[$key][$locale] ?? '');

                    if ($value === '') {
                        LandingText::query()->where('key', $key)->where('locale', $locale)->delete();

                        continue;
                    }

                    LandingText::query()->updateOrCreate(['key' => $key, 'locale' => $locale], ['value' => $value]);
                }
            }
        });

        $this->texts->flush();
    }
}
