<?php

declare(strict_types=1);

namespace Tests\Concerns;

use App\Models\LandingText;
use App\Services\Landing\LandingTexts;
use Database\Seeders\LandingContentSeeder;

/**
 * Fills the landing with its first content before each test, as the seeder does on a new database, but without reading or writing
 * any photo or logo file (they get made-up paths). The landing shows only what the database holds, so a test that renders a landing
 * page needs this. Laravel runs `setUpSeedsLandingContent` after the database is ready.
 */
trait SeedsLandingContent
{
    protected function setUpSeedsLandingContent(): void
    {
        // The company details come from the first data in the config; give the tests their own so the landing has them.
        config([
            'landing.contact' => ['email' => 'info@example.test', 'address' => 'Test address 1', 'hours' => 'Mon-Fri, 08:00-17:00'],
            'landing.intro_video_id' => 'dQw4w9WgXcQ',
        ]);

        app(LandingContentSeeder::class)->seed(false);
    }

    /**
     * Sets a stored text of the landing for a language (`*` for a field of every language), or takes it away when `$value` is null.
     */
    protected function landing(string $key, ?string $value, string $locale = '*'): void
    {
        $row = LandingText::query()->where('key', $key)->where('locale', $locale);

        if ($value === null) {
            $row->delete();
        } else {
            LandingText::query()->updateOrCreate(['key' => $key, 'locale' => $locale], ['value' => $value]);
        }

        app(LandingTexts::class)->flush();
    }
}
