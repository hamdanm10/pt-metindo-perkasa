<?php

declare(strict_types=1);

namespace App\Actions\LandingContent;

use App\Models\LandingText;
use App\Services\Landing\LandingPhotoStore;
use App\Services\Landing\LandingTexts;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/**
 * Saves the texts and the photos of one admin page (`config/landing_content.php`). Every field is required, so the form never sends an
 * empty one; an empty value that still arrives deletes the row. A key or a language outside the page is ignored. A new photo for
 * an image field replaces the old one, which is deleted from the disk once the change is saved.
 */
class SaveLandingTexts
{
    public function __construct(private readonly LandingTexts $texts, private readonly LandingPhotoStore $photos) {}

    /**
     * @param  array<string, array<string, string>>  $values  key => locale => text; the locale is `*` for a field of every language
     * @param  array<string, UploadedFile>  $uploads  key of an image field => its new photo
     */
    public function execute(string $page, array $values, array $uploads = []): void
    {
        $fields = config()->array("landing_content.pages.{$page}.fields");
        $landing = config()->array('locales.landing');
        $replaced = [];

        DB::transaction(function () use ($fields, $landing, $values, $uploads, &$replaced): void {
            foreach ($fields as $key => $field) {
                if ($field['type'] === 'image') {
                    $old = LandingText::query()->where('key', $key)->where('locale', LandingText::ALL_LOCALES)->value('value');

                    if (isset($uploads[$key])) {
                        LandingText::query()->updateOrCreate(['key' => $key, 'locale' => LandingText::ALL_LOCALES], ['value' => $this->photos->store($uploads[$key])]);
                        $replaced[] = $old;
                    }

                    continue;
                }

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

        foreach ($replaced as $path) {
            $this->photos->delete(is_string($path) ? $path : null);
        }
    }
}
